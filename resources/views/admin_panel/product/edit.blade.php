@extends('admin_panel.layout.app')



@section('content')

    {{-- External Resources --}}

    <link href="{{ asset('assets/vendors/bootstrap5/css/bootstrap.min.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/vendors/select2/css/select2.min.css') }}" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/fonts/poppins/poppins.css') }}">



    <style>

        :root {

            --primary: #4f46e5;

            --primary-hover: #4338ca;

            --primary-light: #eef2ff;

            --bg-body: #f8fafc;

            --bg-card: #ffffff;

            --bg-section-header: #f8fafc;

            --bg-section-body: #ffffff;

            --text-main: #0f172a;

            --text-muted: #64748b;

            --border-strong: #cbd5e1;

            --border-light: #e2e8f0;

            --radius-sm: 4px;

            --radius-md: 6px;

            --radius-lg: 8px;

        }



        body {

            font-family: 'Poppins', "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;

            background-color: var(--bg-body);

            color: var(--text-main);

            font-size: 15px;

        }



        .page-container {

            width: 100% !important;

            max-width: 100% !important;

            margin: 0 auto !important;

            padding: 12px 18px 60px 18px !important;

            box-sizing: border-box !important;

        }



        /* QuickBooks POS Desktop Style Context Menu */

        .qb-custom-context-menu {

            position: fixed !important;

            margin: 0 !important;

            padding: 6px !important;

            background: #ffffff !important;

            border: 1px solid #cbd5e1 !important;

            border-radius: 8px !important;

            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.22), 0 4px 6px -2px rgba(0, 0, 0, 0.1) !important;

            z-index: 2147483647 !important;

            min-width: 210px !important;

            font-family: inherit !important;

            font-size: 13px !important;

            display: none;

            transform: none !important;

            pointer-events: auto !important;

            user-select: none !important;

        }



        .qb-custom-context-menu .qb-ctx-header {

            font-size: 11px !important;

            font-weight: 700 !important;

            text-transform: uppercase !important;

            letter-spacing: 0.5px !important;

            color: #64748b !important;

            padding: 4px 8px 6px 8px !important;

            display: flex !important;

            align-items: center !important;

            gap: 6px !important;

            border-bottom: 1px solid #f1f5f9 !important;

            margin-bottom: 4px !important;

        }



        .qb-custom-context-menu .qb-ctx-item {

            display: flex !important;

            align-items: center !important;

            gap: 9px !important;

            width: 100% !important;

            padding: 7px 10px !important;

            border: none !important;

            background: transparent !important;

            color: #1e293b !important;

            font-size: 12.5px !important;

            font-weight: 500 !important;

            text-align: left !important;

            border-radius: 6px !important;

            cursor: pointer !important;

            transition: background-color 0.15s ease, color 0.15s ease !important;

            text-decoration: none !important;

            line-height: 1.4 !important;

        }



        .qb-custom-context-menu .qb-ctx-item:hover {

            background-color: #f1f5f9 !important;

            color: #0f172a !important;

        }



        .qb-custom-context-menu .qb-ctx-item.text-primary:hover {

            background-color: #eef2ff !important;

            color: #4338ca !important;

        }



        .qb-custom-context-menu .qb-ctx-item i {

            font-size: 13px !important;

            width: 16px !important;

            text-align: center !important;

            flex-shrink: 0 !important;

        }



        .qb-custom-context-menu .qb-ctx-divider {

            height: 1px !important;

            background-color: #e2e8f0 !important;

            margin: 4px 0 !important;

        }



        #variantsTable thead th {

            cursor: pointer;

        }



        #variantsTable tbody tr {

            cursor: default;

        }



        /* Customize Columns Modal Card Styles (Clean Modern ERP UI) */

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



        .col-toggle-card.is-active .col-toggle-label,

        .col-toggle-card:has(input.var-col-chk:checked) .col-toggle-label {

            color: #312e81 !important;

        }



        /* Top Bar */

        .page-header-bar {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 14px;

            gap: 12px;

            flex-wrap: wrap;

        }



        .back-btn {

            width: 34px;

            height: 34px;

            border-radius: 50%;

            background: #fff;

            border: 1px solid var(--border-strong);

            display: inline-flex;

            align-items: center;

            justify-content: center;

            color: var(--text-muted);

            transition: all 0.15s;

            text-decoration: none;

            font-size: 12px;

        }



        .back-btn:hover {

            color: var(--primary);

            border-color: var(--primary);

            background: var(--primary-light);

        }



        /* Top Product Identity Section */

        .product-identity-card {

            background: #ffffff;

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-lg);

            padding: 14px 18px;

            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);

            margin-bottom: 14px;

        }



        .title-row {

            display: flex;

            align-items: center;

            gap: 10px;

            margin-bottom: 10px;

        }



        .star-fav-btn {

            background: transparent;

            border: 1px solid var(--border-strong);

            width: 36px;

            height: 36px;

            border-radius: var(--radius-md);

            display: inline-flex;

            align-items: center;

            justify-content: center;

            font-size: 1.25rem;

            color: #cbd5e1;

            cursor: pointer;

            line-height: 1;

            transition: all 0.15s ease;

            flex-shrink: 0;

        }



        .star-fav-btn:hover {

            color: #f59e0b;

            border-color: #f59e0b;

            background: #fffbeb;

        }



        .star-fav-btn.active {

            color: #f59e0b;

            background: #fffbeb;

            border-color: #f59e0b;

        }



        .product-name-input {

            font-size: 1.35rem;

            font-weight: 700;

            color: var(--text-main);

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-md);

            outline: none;

            width: 100%;

            height: 38px;

            background: #ffffff;

            padding: 4px 12px;

            line-height: 1.2;

            transition: all 0.15s ease-in-out;

        }



        .product-name-input::placeholder {

            color: #94a3b8;

            font-weight: 400;

            font-size: 1.2rem;

        }



        .product-name-input:focus {

            border-color: var(--primary);

            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.12);

        }



        /* Operational Checkboxes */

        .flags-row {

            display: flex;

            align-items: center;

            gap: 16px;

            flex-wrap: wrap;

        }



        .odoo-check-label {

            display: inline-flex;

            align-items: center;

            gap: 7px !important;

            font-size: 14.5px !important;

            font-weight: 600;

            color: #334155;

            cursor: pointer;

            user-select: none;

            margin: 0;

        }



        .odoo-check-label input[type="checkbox"] {

            width: 17px !important;

            height: 17px !important;

            border-radius: 3px;

            cursor: pointer;

            accent-color: #0d9488;

        }



        .tooltip-icon {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            font-size: 11px;

            font-weight: 700;

            color: #94a3b8;

            cursor: help;

            margin-left: 2px;

        }



        .tooltip-icon:hover {

            color: var(--primary);

        }



        /* Product Image Upload Box */

        .image-box-container {

            position: relative;

            width: 95px;

            height: 85px;

            flex-shrink: 0;

        }



        .product-avatar-box {

            width: 100%;

            height: 100%;

            border: 1.5px dashed #94a3b8;

            border-radius: var(--radius-md);

            background: #f8fafc;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            position: relative;

            cursor: pointer;

            overflow: hidden;

            user-select: none;

            transition: all 0.15s ease;

        }



        .product-avatar-box:hover {

            border-color: var(--primary);

            background: var(--primary-light);

        }



        .product-avatar-box .cam-icon-wrap {

            position: relative;

            display: inline-block;

        }



        .product-avatar-box .cam-icon {

            font-size: 1.8rem;

            color: #64748b;

        }



        .product-avatar-box .cam-plus {

            position: absolute;

            bottom: -2px;

            right: -5px;

            background: var(--primary);

            color: #fff;

            font-size: 10px;

            width: 15px;

            height: 15px;

            border-radius: 50%;

            display: grid;

            place-items: center;

            border: 1.5px solid #fff;

            font-weight: bold;

        }



        .product-avatar-box img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            background: #fff;

            display: block;

            pointer-events: none;

            -webkit-user-drag: none;

            user-select: none;

        }



        .product-avatar-overlay {

            position: absolute;

            inset: 0;

            background: rgba(15, 23, 42, 0.55);

            color: #ffffff;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            gap: 2px;

            font-size: 11px;

            font-weight: 600;

            opacity: 0;

            pointer-events: none;

            transition: opacity 0.2s ease;

            z-index: 4;

        }



        .product-avatar-box:hover .product-avatar-overlay {

            opacity: 1;

        }



        #preview.d-none ~ .product-avatar-overlay {

            display: none !important;

        }



        .clear-img-btn {

            position: absolute;

            top: -6px;

            right: -6px;

            background: #ef4444;

            color: #ffffff;

            border: 2px solid #ffffff;

            width: 24px;

            height: 24px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 14px;

            font-weight: bold;

            line-height: 1;

            cursor: pointer;

            z-index: 20;

            box-shadow: 0 2px 5px rgba(0,0,0,0.25);

            transition: transform 0.15s ease, background-color 0.15s ease;

        }



        .clear-img-btn:hover {

            transform: scale(1.15);

            background: #dc2626;

        }



        
        /* Comprehensive Form Typography & Sizing Enhancements */
        #uomSummaryBadge {
            font-size: 12.5px !important;
            line-height: 1.4 !important;
        }
        #uomSummaryBadge .badge {
            font-size: 12px !important;
            padding: 4px 8px !important;
        }
        #uomSummaryText {
            font-size: 12.5px !important;
            color: #475569 !important;
        }
        .odoo-tabs-content-wrap .form-label,
        .erp-section-body .form-label,
        .modal-body .form-label {
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            margin-bottom: 5px !important;
        }
        .odoo-tabs-content-wrap .form-control,
        .odoo-tabs-content-wrap .form-select,
        .erp-section-body .form-control,
        .erp-section-body .form-select,
        .modal-body .form-control,
        .modal-body .form-select {
            font-size: 14px !important;
            min-height: 38px !important;
        }
        .odoo-tabs-content-wrap .input-group-text,
        .erp-section-body .input-group-text {
            font-size: 13.5px !important;
        }
        .odoo-tabs-content-wrap .form-check-label,
        .erp-section-body .form-check-label {
            font-size: 14px !important;
        }
        .odoo-tabs-content-wrap small.text-muted,
        .erp-section-body small.text-muted,
        .form-row-item small.text-muted {
            font-size: 12.5px !important;
        }
        #btnOpenUomModal {
            height: 38px !important;
            font-size: 13px !important;
        }
        .field-label {
            line-height: 1.3 !important;
        }
    
        /* Tabs Nav - Clean Odoo Style */

        .odoo-tabs-container {

            margin-bottom: 16px;

        }



        .odoo-tabs-nav {

            display: flex;

            align-items: center;

            gap: 2px;

            background: #edf2f7;

            border: 1px solid var(--border-strong);

            border-bottom: 1.5px solid var(--border-strong);

            border-radius: var(--radius-lg) var(--radius-lg) 0 0;

            padding: 6px 8px 0 8px;

            overflow-x: auto;

            scrollbar-width: none;

            margin: 0;

            list-style: none;

        }



        .odoo-tabs-nav::-webkit-scrollbar {

            display: none;

        }



        .odoo-tab-item {

            white-space: nowrap;

        }



        .odoo-tab-link {

            display: block;

            padding: 9px 18px !important;

            font-size: 14.5px !important;

            font-weight: 600;

            color: #475569;

            text-decoration: none;

            border: 1px solid transparent;

            border-bottom: none;

            border-radius: 6px 6px 0 0;

            transition: all 0.12s ease;

            cursor: pointer;

            background: transparent;

        }



        .odoo-tab-link:hover {

            color: var(--primary);

            background: rgba(255,255,255,0.7);

        }



        .odoo-tab-link.active {

            color: var(--primary);

            background: #ffffff;

            font-weight: 700;

            border-color: var(--border-strong);

            border-top: 2.5px solid var(--primary);

        }



        .odoo-tabs-content-wrap {

            border: 1px solid var(--border-strong);

            border-top: none;

            border-radius: 0 0 var(--radius-lg) var(--radius-lg);

            background: #ffffff;

            padding: 16px 18px;

            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);

        }



        .odoo-tab-pane {

            display: none;

        }



        .odoo-tab-pane.active {

            display: block;

            animation: fadeIn 0.15s ease-in-out;

        }



        @keyframes fadeIn {

            from { opacity: 0; transform: translateY(2px); }

            to { opacity: 1; transform: translateY(0); }

        }



        /* Sleek ERP Section Card */

        .erp-section-card {

            background: #ffffff;

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-md);

            margin-bottom: 12px;

            overflow: hidden;

        }



        .erp-section-header {

            background: var(--bg-section-header);

            padding: 9px 14px !important;

            border-bottom: 1px solid var(--border-light);

            display: flex;

            align-items: center;

            justify-content: space-between;

        }



        .erp-section-title i { font-size: 15px !important; }
        .erp-section-title {

            font-size: 13.5px !important;

            font-weight: 700;

            text-transform: uppercase;

            letter-spacing: 0.04em;

            color: #334155;

            display: flex;

            align-items: center;

            gap: 8px !important;

            margin: 0;

        }



        .erp-section-body {

            padding: 10px 14px;

            background: #ffffff;

        }



        /* Compact Form Row Item */

        .form-row-item {

            display: flex;

            align-items: center;

            padding: 6px 0 !important;

            border-bottom: 1px dashed var(--border-light);

            margin-bottom: 0;

            min-height: 42px !important;

        }



        .form-row-item:last-child {

            border-bottom: none;

        }



        .field-label {

            width: 155px !important;
            min-width: 155px !important;

            flex-shrink: 0;

            font-size: 14px !important;

            font-weight: 600;

            color: #334155;

            display: flex;

            align-items: center;

            gap: 4px;

            margin: 0;

        }



        .field-value {

            flex: 1;

            min-width: 0;

        }



        /* Compact Sleek Inputs & Selects */

        .odoo-input {

            width: 100%;

            height: 38px !important;

            padding: 6px 12px !important;
            font-size: 14.5px !important;

            font-size: 14px;

            font-weight: 500;

            color: var(--text-main);

            background: #ffffff;

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-sm);

            outline: none;

            transition: all 0.12s ease-in-out;

        }



        .odoo-input:focus {

            border-color: var(--primary);

            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.12);

        }



        .odoo-select {

            width: 100%;

            height: 38px !important;

            padding: 6px 32px 6px 12px !important;
            font-size: 14.5px !important;

            font-size: 14px;

            font-weight: 500;

            color: var(--text-main);

            background: #ffffff url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") no-repeat right 8px center;

            background-size: 12px !important;

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-sm);

            outline: none;

            appearance: none;

            -webkit-appearance: none;

            cursor: pointer;

            transition: all 0.12s ease-in-out;

        }



        .odoo-select:focus {

            border-color: var(--primary);

            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.12);

        }



        /* Radio Options */

        .radio-group-odoo {

            display: flex;

            align-items: center;

            gap: 18px !important;

        }



        .odoo-radio {

            display: inline-flex;

            align-items: center;

            gap: 7px !important;

            font-size: 14.5px !important;

            font-weight: 500;

            color: #334155;

            cursor: pointer;

            margin: 0;

        }



        .odoo-radio input[type="radio"] {

            width: 17px !important;

            height: 17px !important;

            accent-color: #0d9488;

            cursor: pointer;

        }



        /* Sleek Inline Matrix Location Selector Cell */

        .matrix-loc-cell {

            display: flex;

            align-items: center;

            gap: 4px;

            white-space: nowrap;

        }

        .matrix-loc-cell .loc-pill-group {

            display: inline-flex;

            border-radius: 4px;

            overflow: hidden;

            border: 1px solid #cbd5e1;

            background: #f8fafc;

        }

        .matrix-loc-cell .loc-pill-group .btn {

            border: none !important;

            color: #64748b !important;

            background: transparent !important;

            padding: 0 10px !important;

            font-size: 13px !important;

            font-weight: 800 !important;

            line-height: 28px !important;

            height: 28px !important;

            border-radius: 0 !important;

            box-shadow: none !important;

            transition: all 0.12s ease;

        }

        .matrix-loc-cell .loc-pill-group .btn-check:checked + .btn {

            background-color: #2563eb !important;

            color: #ffffff !important;

        }

        .matrix-loc-cell .row-wh-select {

            height: 32px !important;

            font-size: 14px !important;

            font-weight: 600 !important;

            padding: 2px 20px 2px 8px !important;

            border-radius: 4px !important;

            border: 1px solid #cbd5e1 !important;

            background-color: #ffffff !important;

            color: #1e293b !important;

            max-width: 95px !important;

        }

        .matrix-loc-cell .row-shop-badge {

            font-size: 10px !important;

            height: 22px !important;

            padding: 0 8px !important;

            background: #f1f5f9 !important;

            border: 1px solid #cbd5e1 !important;

            color: #475569 !important;

            font-weight: 600 !important;

            border-radius: 4px !important;

            display: inline-flex;

            align-items: center;

        }



        /* Compact Switch Toggle */

        .odoo-switch {

            position: relative;

            display: inline-block;

            width: 44px !important;

            height: 24px !important;

            margin: 0;

            vertical-align: middle;

        }



        .odoo-switch input {

            opacity: 0;

            width: 0;

            height: 0;

        }



        .slider-round {

            position: absolute;

            cursor: pointer;

            top: 0;

            left: 0;

            right: 0;

            bottom: 0;

            background-color: #cbd5e1;

            transition: .2s;

            border-radius: 20px;

            border: 1px solid #94a3b8;

        }



        .slider-round:before {

            position: absolute;

            content: "";

            height: 18px !important;

            width: 18px !important;

            left: 2px;

            bottom: 2px;

            background-color: white;

            transition: .2s;

            border-radius: 50%;

            box-shadow: 0 1px 2px rgba(0,0,0,0.2);

        }



        .odoo-switch input:checked + .slider-round {

            background-color: #10b981;

            border-color: #059669;

        }



        .odoo-switch input:checked + .slider-round:before {

            transform: translateX(20px !important);

        }



        /* Currency & Units */

        .currency-input-wrap {

            display: flex;

            align-items: center;

            gap: 8px;

        }



        .currency-prefix {

            font-size: 14px !important;

            font-weight: 700;

            color: #475569;

            white-space: nowrap;

        }



        .unit-suffix {

            font-size: 13.5px !important;

            font-weight: 500;

            color: #64748b;

            white-space: nowrap;

        }



        /* Tax Tag Badge */

        .tax-pill-badge {

            display: inline-flex;

            align-items: center;

            gap: 7px !important;

            background: #f1f5f9;

            color: #1e293b;

            border: 1px solid var(--border-strong);

            padding: 4px 12px !important;

            border-radius: 14px;

            font-size: 14px !important;

            font-weight: 700;

            cursor: pointer;

            height: 32px !important;

        }



        .tax-pill-badge:hover {

            background: #e2e8f0;

        }



        .tax-pill-badge .close-tax {

            font-size: 15px !important;

            color: #64748b;

            cursor: pointer;

            font-weight: bold;

        }



        .tax-pill-badge .close-tax:hover {

            color: #ef4444;

        }



        /* Quick Add Modal Button */

        .btn-quick-add {

            background: #f8fafc;

            border: 1px solid var(--border-strong);

            color: var(--primary);

            font-weight: 700;

            width: 38px !important;

            height: 38px !important;

            border-radius: var(--radius-sm);

            display: grid;

            place-items: center;

            font-size: 18px !important;

            transition: all 0.12s;

            flex-shrink: 0;

            padding: 0;

        }



        .btn-quick-add:hover {

            background: var(--primary);

            color: #ffffff;

            border-color: var(--primary);

        }



        /* Internal Notes Textarea */

        .notes-textarea {

            width: 100%;

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-md);

            padding: 10px 14px !important;

            font-size: 14px !important;

            color: var(--text-main);

            background: #ffffff;

            outline: none;

            resize: vertical;

            min-height: 75px !important;

            transition: border-color 0.12s;

        }



        .notes-textarea:focus {

            border-color: var(--primary);

            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.12);

        }



        /* =========================================================

           ATTRIBUTES & VARIANTS STYLING (MATCHING ODOO SCREENSHOT)

           ========================================================= */

        .attr-table {

            border-collapse: separate;

            border-spacing: 0;

            width: 100%;

        }



        .attr-table th {

            font-size: 12.5px !important;

            font-weight: 700 !important;

            color: #334155 !important;

            background: #f8fafc !important;

            padding: 8px 10px !important;

            border-bottom: 1.5px solid var(--border-strong) !important;

        }



        .attr-table td {

            padding: 6px 8px !important;

            vertical-align: middle !important;

            border-bottom: 1px solid var(--border-light) !important;

        }



        .attr-grip-handle {

            cursor: grab;

            color: #94a3b8;

            font-size: 12px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            padding: 4px;

        }



        .attr-grip-handle:hover {

            color: var(--primary);

        }



        .attr-input-wrap {

            position: relative;

        }



        .attr-name-input {

            width: 100%;

            height: 30px;

            padding: 3px 26px 3px 10px;

            font-size: 14px;

            font-weight: 500;

            color: #0f172a;

            background: #ffffff;

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-sm);

            outline: none;

        }



        .attr-name-input:focus {

            border-color: var(--primary);

            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.12);

        }



        .attr-caret-btn {

            position: absolute;

            right: 8px;

            top: 50%;

            transform: translateY(-50%);

            background: transparent;

            border: none;

            color: #00a09d;

            font-size: 11px;

            cursor: pointer;

            padding: 2px;

        }



        .attr-dropdown-menu {

            position: absolute;

            top: calc(100% + 2px);

            left: 0;

            min-width: 280px;

            width: 100%;

            max-height: 260px;

            overflow-y: auto;

            background: #222736;

            border: 1px solid #384252;

            border-radius: 4px;

            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45);

            z-index: 1060;

            padding: 4px 0;

            display: none;

            list-style: none;

            margin: 0;

        }



        .attr-dropdown-menu.show {

            display: block;

        }



        .attr-dropdown-item {

            padding: 6px 14px;

            font-size: 14px;

            color: #e2e8f0;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: space-between;

            transition: background 0.1s, color 0.1s;

        }



        .attr-dropdown-item:hover,

        .attr-dropdown-item.highlighted {

            background: #2b3346;

            color: #38bdf8;

        }



        .attr-dropdown-search-more {

            padding: 8px 14px 7px 14px;

            font-size: 12.5px;

            color: #00a09d !important;

            font-weight: 600;

            cursor: pointer;

            display: flex;

            align-items: center;

            gap: 6px;

            border-top: 1px solid #2e3748;

            background: #1f2432;

            transition: background 0.1s, color 0.1s;

        }



        .attr-dropdown-search-more:hover {

            background: #262d3e;

            color: #14b8a6 !important;

            text-decoration: underline;

        }



        /* Search: Attribute Modal Custom Styles (Matching Image 2 exactly) */

        #searchAttributeModal .modal-content {

            background-color: #212530 !important;

            border: 1px solid #333d4e !important;

            border-radius: 6px !important;

            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.75) !important;

            overflow: hidden !important;

            color: #e2e8f0 !important;

        }



        #searchAttributeModal .modal-header {

            background-color: #212530 !important;

            border-bottom: 1px solid #2e3544 !important;

            color: #ffffff !important;

            padding: 10px 18px !important;

        }



        #searchAttributeModal .modal-header .modal-title {

            color: #ffffff !important;

            font-size: 15px !important;

            font-weight: 600 !important;

            letter-spacing: 0.01em;

        }



        #searchAttributeModal .modal-header .btn-close-attr-modal {

            color: #94a3b8 !important;

            font-size: 18px !important;

            background: transparent !important;

            border: none !important;

            cursor: pointer;

            line-height: 1;

            padding: 2px 6px;

            transition: color 0.15s ease;

        }



        #searchAttributeModal .modal-header .btn-close-attr-modal:hover {

            color: #ffffff !important;

        }



        #searchAttributeModal .attr-modal-subbar {

            background-color: #252a37 !important;

            border-bottom: 1px solid #2e3544 !important;

            padding: 8px 18px !important;

        }



        #searchAttributeModal .attr-modal-search-box {

            position: relative;

            width: 380px;

            max-width: 100%;

            margin: 0 auto;

        }



        #searchAttributeModal .attr-modal-search-box input {

            background-color: #171b23 !important;

            border: 1px solid #00a09d !important;

            border-radius: 4px !important;

            color: #ffffff !important;

            height: 31px !important;

            padding: 4px 28px 4px 30px !important;

            font-size: 12.5px !important;

            box-shadow: none !important;

        }



        #searchAttributeModal .attr-modal-search-box input::placeholder {

            color: #94a3b8 !important;

            opacity: 0.85;

        }



        #searchAttributeModal .modal-body {

            background-color: #212530 !important;

            color: #e2e8f0 !important;

            max-height: 440px;

            overflow-y: auto;

        }



        /* Custom Scrollbar for Modal Body */

        #searchAttributeModal .modal-body::-webkit-scrollbar {

            width: 8px;

        }

        #searchAttributeModal .modal-body::-webkit-scrollbar-track {

            background: #171b23;

        }

        #searchAttributeModal .modal-body::-webkit-scrollbar-thumb {

            background: #3c4456;

            border-radius: 4px;

        }

        #searchAttributeModal .modal-body::-webkit-scrollbar-thumb:hover {

            background: #505a72;

        }



        /* Modal Table & Cells (Force full dark background overriding Bootstrap defaults) */

        #searchAttributeModal table,

        #searchAttributeModal .attr-modal-table {

            width: 100% !important;

            border-collapse: separate !important;

            border-spacing: 0 !important;

            background-color: #212530 !important;

            color: #e2e8f0 !important;

            margin: 0 !important;

        }



        #searchAttributeModal .attr-modal-table thead {

            background-color: #212530 !important;

            position: sticky;

            top: 0;

            z-index: 5;

        }



        #searchAttributeModal .attr-modal-table thead tr {

            background-color: #212530 !important;

        }



        #searchAttributeModal .attr-modal-table thead th {

            background-color: #212530 !important;

            color: #cbd5e1 !important;

            font-size: 13px !important;

            font-weight: 600 !important;

            padding: 9px 14px !important;

            border-top: none !important;

            border-left: none !important;

            border-right: none !important;

            border-bottom: 1.5px solid #2e3544 !important;

            letter-spacing: 0.01em;

        }



        #searchAttributeModal .attr-modal-table tbody {

            background-color: #212530 !important;

        }



        #searchAttributeModal .attr-modal-table tbody tr {

            background-color: #212530 !important;

            cursor: pointer;

            transition: background-color 0.12s ease;

        }



        #searchAttributeModal .attr-modal-table tbody tr:hover,

        #searchAttributeModal .attr-modal-table tbody tr:hover td {

            background-color: #2b3342 !important;

        }



        #searchAttributeModal .attr-modal-table tbody tr.active-row,

        #searchAttributeModal .attr-modal-table tbody tr.active-row td {

            background-color: #373e52 !important;

        }



        #searchAttributeModal .attr-modal-table tbody td {

            background-color: #212530 !important;

            color: #cbd5e1 !important;

            font-size: 13px !important;

            padding: 9px 14px !important;

            vertical-align: middle !important;

            border-top: none !important;

            border-left: none !important;

            border-right: none !important;

            border-bottom: 1px solid #2b3240 !important;

        }



        #searchAttributeModal .attr-col-name {

            color: #ffffff !important;

            font-weight: 500 !important;

            font-size: 13px !important;

        }



        #searchAttributeModal .attr-col-meta {

            color: #94a3b8 !important;

            font-size: 13px !important;

        }



        #searchAttributeModal .attr-modal-grip {

            color: #64748b !important;

            font-size: 14px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

        }



        #searchAttributeModal .modal-footer {

            background-color: #212530 !important;

            border-top: 1px solid #2e3544 !important;

            padding: 10px 18px !important;

        }



        /* ========================================================= */

        /* Create Attribute Modal (Image 3 exact replica) */

        /* ========================================================= */

        #createAttributeModal .modal-content {

            background-color: #212530 !important;

            border: 1px solid #333d4e !important;

            border-radius: 6px !important;

            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.75) !important;

            overflow: hidden !important;

            color: #e2e8f0 !important;

        }



        #createAttributeModal .modal-header {

            background-color: #212530 !important;

            border-bottom: 1px solid #2e3544 !important;

            padding: 10px 18px !important;

        }



        #createAttributeModal .modal-header .modal-title {

            color: #ffffff !important;

            font-size: 15px !important;

            font-weight: 600 !important;

        }



        #createAttributeModal .modal-body {

            background-color: #212530 !important;

            color: #e2e8f0 !important;

            padding: 22px 24px !important;

        }



        #createAttributeModal .create-attr-title-input {

            background: transparent !important;

            border: none !important;

            border-bottom: 1px solid transparent !important;

            color: #ffffff !important;

            font-size: 24px !important;

            font-weight: 400 !important;

            width: 75% !important;

            padding: 4px 0 8px 0 !important;

            outline: none !important;

            border-radius: 0 !important;

            box-shadow: none !important;

        }



        #createAttributeModal .create-attr-title-input::placeholder {

            color: #64748b !important;

            opacity: 0.85;

        }



        #createAttributeModal .create-attr-title-input:focus {

            border-bottom: 1.5px solid #00a09d !important;

        }



        #createAttributeModal .create-attr-select {

            background-color: transparent !important;

            border: none !important;

            color: #ffffff !important;

            border-radius: 0 !important;

            padding-left: 0 !important;

            padding-right: 22px !important;

            font-size: 13.5px !important;

            cursor: pointer;

            box-shadow: none !important;

            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;

            background-repeat: no-repeat !important;

            background-position: right center !important;

            background-size: 12px 10px !important;

        }



        #createAttributeModal .create-attr-select option {

            background-color: #212530 !important;

            color: #ffffff !important;

        }



        #createAttributeModal .create-attr-radio {

            accent-color: #00a09d;

            width: 15px;

            height: 15px;

            cursor: pointer;

        }



        #createAttributeModal .attr-help-q {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            color: #38bdf8;

            font-size: 11px;

            margin-left: 3px;

            font-weight: 700;

            cursor: help;

        }



        #createAttributeModal .create-attr-tab {

            background: transparent !important;

            border: none !important;

            border-top: 2px solid #b854a6 !important;

            color: #d946ef !important;

            font-weight: 600 !important;

            font-size: 13px !important;

            padding: 8px 16px !important;

            border-radius: 0 !important;

            letter-spacing: 0.01em;

        }



        #createAttributeModal .create-attr-table {

            width: 100% !important;

            border-collapse: collapse !important;

            background-color: #212530 !important;

            margin: 0 !important;

        }



        #createAttributeModal .create-attr-table thead th {

            background-color: #212530 !important;

            color: #e2e8f0 !important;

            font-size: 13px !important;

            font-weight: 600 !important;

            padding: 9px 14px !important;

            border-top: 1px solid #2e3544 !important;

            border-bottom: 1px solid #2e3544 !important;

            border-left: none !important;

            border-right: none !important;

        }



        #createAttributeModal .create-attr-table tbody tr {

            background-color: #212530 !important;

            border-bottom: 1px solid #2a313e !important;

        }



        #createAttributeModal .create-attr-table tbody td {

            background-color: #212530 !important;

            color: #e2e8f0 !important;

            padding: 6px 14px !important;

            vertical-align: middle !important;

            border: none !important;

            border-bottom: 1px solid #2a313e !important;

        }



        #createAttributeModal .create-attr-val-field {

            background: transparent !important;

            border: none !important;

            border-bottom: 1px solid #4a5568 !important;

            color: #ffffff !important;

            border-radius: 0 !important;

            padding: 3px 0 5px 0 !important;

            font-size: 13px !important;

            width: 100% !important;

            box-shadow: none !important;

            outline: none !important;

        }



        #createAttributeModal .create-attr-val-field:focus {

            border-bottom-color: #ffffff !important;

        }



        #createAttributeModal .create-attr-val-field::placeholder {

            color: #64748b !important;

            opacity: 0.6;

        }



        #createAttributeModal .create-attr-price-field {

            background: transparent !important;

            border: none !important;

            color: #cbd5e1 !important;

            text-align: right !important;

            font-size: 13px !important;

            width: 70px !important;

            margin-left: auto !important;

            padding: 3px 0 !important;

            box-shadow: none !important;

            outline: none !important;

        }



        #createAttributeModal .create-attr-price-field:focus {

            border-bottom: 1px solid #00a09d !important;

            color: #ffffff !important;

        }



        #createAttributeModal .delete-val-row-btn {

            color: #64748b !important;

            transition: color 0.15s ease;

        }



        #createAttributeModal .delete-val-row-btn:hover {

            color: #ef4444 !important;

        }



        #createAttributeModal .modal-footer {

            background-color: #212530 !important;

            border-top: 1px solid #2e3544 !important;

            padding: 10px 18px !important;

            justify-content: flex-start !important;

        }



        /* Values Multi-Tag Container */

        .values-tag-box {

            display: flex;

            align-items: center;

            flex-wrap: wrap;

            gap: 4px;

            min-height: 30px;

            padding: 2px 8px;

            background: #ffffff;

            border: 1px solid var(--border-strong);

            border-radius: var(--radius-sm);

            cursor: text;

            transition: border-color 0.12s;

        }



        .values-tag-box:focus-within {

            border-color: var(--primary);

            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.12);

        }



        .tag-pill {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            background: #eef2ff;

            color: var(--primary);

            border: 1px solid #c7d2fe;

            padding: 1px 8px;

            border-radius: 12px;

            font-size: 12px;

            font-weight: 600;

            line-height: 1.4;

        }



        .tag-pill .remove-tag {

            cursor: pointer;

            font-size: 14px;

            color: #818cf8;

            font-weight: bold;

        }



        .tag-pill .remove-tag:hover {

            color: #ef4444;

        }



        .tag-input-field {

            border: none;

            outline: none;

            font-size: 14px;

            padding: 2px 4px;

            flex: 1;

            min-width: 160px;

            background: transparent;

            color: #0f172a;

        }



        .tag-input-field::placeholder {

            color: #94a3b8;

            font-size: 12.5px;

        }



        .btn-configure-attr {

            background: #334155;

            color: #ffffff;

            border: none;

            border-radius: var(--radius-sm);

            padding: 3px 10px;

            font-size: 11px;

            font-weight: 600;

            transition: all 0.12s;

            cursor: pointer;

        }



        .btn-configure-attr:hover {

            background: #1e293b;

            color: #ffffff;

        }



        .btn-edit-attr {

            background: #475569;

            color: #ffffff;

            border: none;

            border-radius: var(--radius-sm);

            padding: 3px 8px;

            font-size: 11px;

            font-weight: 600;

            transition: all 0.12s;

            cursor: pointer;

        }



        .btn-edit-attr:hover {

            background: #334155;

            color: #ffffff;

        }



        .btn-delete-attr {

            background: transparent;

            border: none;

            color: #94a3b8;

            font-size: 14px;

            padding: 3px 5px;

            cursor: pointer;

            transition: color 0.12s;

        }



        .btn-delete-attr:hover {

            color: #ef4444;

        }



        .btn-edit-master-attr:hover {

            color: #38bdf8 !important;

        }



        .btn-delete-master-attr:hover {

            color: #ef4444 !important;

        }



        /* Deactivated variant row styling */
        #variantsTable tbody tr.variant-deactivated {
            opacity: 0.45;
            background: #fff3cd !important;
            pointer-events: none; /* disable inputs */
        }
        #variantsTable tbody tr.variant-deactivated .deactivate-var-btn {
            pointer-events: all; /* but allow the undo button */
            opacity: 1;
        }
        #variantsTable tbody tr.variant-deactivated td {
            text-decoration: line-through;
            color: #888 !important;
        }
        #variantsTable tbody tr.variant-deactivated input,
        #variantsTable tbody tr.variant-deactivated select {
            background: #f8d7da !important;
            color: #aaa !important;
        }



        .add-line-btn {

            color: #00a09d;

            background: transparent;

            border: none;

            font-size: 14px;

            font-weight: 600;

            padding: 6px 10px;

            cursor: pointer;

            display: inline-flex;

            align-items: center;

            gap: 6px;

            transition: all 0.12s;

        }



        .add-line-btn:hover {

            color: #008784;

            text-decoration: underline;

        }



        /* ========================================================= */

        /* Top Smart Stat Buttons (Odoo Style)                       */

        /* ========================================================= */

        .odoo-smart-buttons-wrap {

            display: flex;

            align-items: center;

            gap: 8px;

            flex-wrap: wrap;

        }



        .odoo-smart-btn {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: #ffffff;

            border: 1px solid #cbd5e1;

            border-radius: 6px;

            padding: 5px 12px;

            cursor: pointer;

            transition: all 0.15s ease;

            box-shadow: 0 1px 2px rgba(0,0,0,0.04);

            text-decoration: none;

        }



        .odoo-smart-btn:hover {

            border-color: #00a09d;

            background: #f0fdfa;

        }



        .odoo-smart-btn .smart-btn-icon {

            font-size: 15px;

            color: #00a09d;

            display: flex;

            align-items: center;

            justify-content: center;

        }



        .odoo-smart-btn .smart-btn-meta {

            display: flex;

            flex-direction: column;

            text-align: left;

            line-height: 1.1;

        }



        .odoo-smart-btn .smart-btn-val {

            font-size: 14px;

            font-weight: 700;

            color: #0f172a;

        }



        .odoo-smart-btn .smart-btn-lbl {

            font-size: 10px;

            color: #64748b;

            font-weight: 600;

            text-transform: uppercase;

            letter-spacing: 0.02em;

        }



        /* ============================================================== */

        /* QUICKBOOKS & ODOO ERP: CONFIGURE ATTRIBUTE VALUES MODAL         */

        /* High-Density Grid, Zero Wasted Spaces & High Contrast Legibility*/

        /* ============================================================== */

        #configureAttributeModal .modal-content,

        .qb-config-modal-content {

            background-color: #ffffff !important;

            border: 1.5px solid #1e3a5f !important;

            border-radius: 6px !important;

            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.25) !important;

            overflow: hidden !important;

            color: #0f172a !important;

        }



        .qb-config-modal-header {

            background: linear-gradient(180deg, #18385e 0%, #102641 100%) !important;

            border-bottom: 2px solid #0077c5 !important;

            padding: 8px 14px !important;

            color: #ffffff !important;

        }



        .qb-config-icon-badge {

            width: 26px;

            height: 26px;

            background: rgba(255, 255, 255, 0.12);

            border: 1px solid rgba(255, 255, 255, 0.2);

            border-radius: 4px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            font-size: 12px;

            flex-shrink: 0;

            color: #f59e0b;

        }



        .qb-crumb-root {

            color: #93c5fd !important;

            font-weight: 600;

        }



        .qb-crumb-sep {

            color: rgba(255, 255, 255, 0.45) !important;

            margin: 0 3px;

        }



        .qb-crumb-product {

            color: #e2e8f0 !important;

            font-weight: 600;

            max-width: 200px;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;

            display: inline-block;

            vertical-align: middle;

        }



        .qb-crumb-attr {

            color: #ffffff !important;

            font-weight: 700;

            font-size: 14px;

        }



        .qb-config-close {

            background: transparent !important;

            border: none !important;

            color: #ffffff !important;

            font-size: 16px !important;

            line-height: 1 !important;

            opacity: 0.85 !important;

            cursor: pointer !important;

            padding: 3px 6px !important;

            border-radius: 4px !important;

            transition: all 0.15s ease;

        }



        .qb-config-close:hover {

            opacity: 1 !important;

            background: rgba(255, 255, 255, 0.18) !important;

        }



        .qb-config-action-strip {

            background: #f8fafc !important;

            border-bottom: 1px solid #e2e8f0 !important;

            padding: 6px 14px !important;

        }



        #saveConfigAttrBtn {

            background: linear-gradient(180deg, #714b67 0%, #5d3d54 100%) !important;

            color: #ffffff !important;

            font-size: 12px !important;

            font-weight: 700 !important;

            padding: 4px 18px !important;

            border-radius: 4px !important;

            border: 1px solid #4a3043 !important;

            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0, 0, 0, 0.12) !important;

            cursor: pointer !important;

            transition: filter 0.15s ease;

        }



        #saveConfigAttrBtn:hover {

            filter: brightness(1.12) !important;

            color: #ffffff !important;

        }



        #discardConfigAttrBtn {

            background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%) !important;

            border: 1px solid #cbd5e1 !important;

            color: #334155 !important;

            font-size: 12px !important;

            font-weight: 600 !important;

            padding: 4px 16px !important;

            border-radius: 4px !important;

            cursor: pointer !important;

            transition: all 0.15s ease;

        }



        #discardConfigAttrBtn:hover {

            background: #e2e8f0 !important;

            color: #0f172a !important;

        }



        .qb-config-status-badge {

            font-size: 12px;

            color: #334155 !important;

            font-weight: 600;

        }



        #configureAttributeModal .modal-body,

        .qb-config-modal-body {

            background-color: #ffffff !important;

        }



        #configureAttributeModal .config-attr-table thead th {

            background: linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%) !important;

            color: #0f172a !important;

            font-size: 12px !important;

            font-weight: 700 !important;

            padding: 6px 12px !important;

            border-top: none !important;

            border-bottom: 2px solid #cbd5e1 !important;

            text-transform: uppercase;

            letter-spacing: 0.02em;

        }



        .config-th-hint {

            font-size: 11px !important;

            color: #0284c7 !important;

            font-weight: 600 !important;

            margin-left: 5px !important;

            text-transform: none !important;

            letter-spacing: normal !important;

        }



        #configureAttributeModal .config-attr-table tbody tr {

            background-color: #ffffff !important;

            border-bottom: 1px solid #e2e8f0 !important;

            transition: background-color 0.1s ease;

        }



        #configureAttributeModal .config-attr-table tbody tr:hover {

            background-color: #f8fafc !important;

        }



        #configureAttributeModal .config-attr-table tbody td {

            padding: 4px 10px !important;

            vertical-align: middle !important;

            color: #0f172a !important;

            font-size: 12.5px !important;

            border: none !important;

            border-bottom: 1px solid #e2e8f0 !important;

            line-height: 1.3 !important;

        }



        /* High-Density Exclude For Pills & Tag Box */

        .exclude-tag-box {

            display: flex;

            align-items: center;

            flex-wrap: wrap;

            gap: 4px;

            min-height: 27px;

            padding: 2px 6px;

            background: #ffffff;

            border: 1px solid #cbd5e1;

            border-radius: 4px;

            cursor: pointer;

            position: relative;

            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);

            transition: border-color 0.15s ease, box-shadow 0.15s ease;

        }



        .exclude-tag-box:focus-within,

        .exclude-tag-box.active-focus {

            border-color: #008784 !important;

            box-shadow: 0 0 0 2px rgba(0, 135, 132, 0.18) !important;

        }



        .exclude-pill {

            display: inline-flex;

            align-items: center;

            gap: 4px;

            background: #fee2e2;

            color: #991b1b;

            border: 1px solid #fecaca;

            border-radius: 4px;

            padding: 1px 6px;

            height: 20px;

            font-size: 11px;

            font-weight: 700;

            line-height: 1;

        }



        .exclude-pill .exclude-remove {

            cursor: pointer;

            color: #dc2626;

            font-size: 14px;

            font-weight: 800;

            line-height: 1;

        }



        .exclude-pill .exclude-remove:hover {

            color: #7f1d1d;

        }



        .exclude-input-field {

            border: none;

            outline: none;

            background: transparent;

            color: #0f172a;

            font-size: 12px;

            font-weight: 500;

            padding: 1px 2px;

            height: 21px;

            flex: 1;

            min-width: 80px;

        }



        .exclude-input-field::placeholder {

            color: #94a3b8;

            font-size: 11.5px;

        }



        /* Active Checkbox Styling in Config Modal */

        .config-active-check {

            accent-color: #008784;

            width: 16px;

            height: 16px;

            cursor: pointer;

            margin: 0 auto;

            display: block;

        }



        /* Extra Price Input in Config Modal */

        .config-extra-price-input {

            background: #ffffff !important;

            border: 1px solid #cbd5e1 !important;

            color: #0f172a !important;

            border-radius: 4px !important;

            padding: 2px 8px !important;

            font-size: 12px !important;

            text-align: right !important;

            width: 90px !important;

            height: 26px !important;

            outline: none !important;

        }



        .config-extra-price-input:focus {

            border-color: #008784 !important;

        }



        /* Floating Exclude Dropdown */

        .exclude-dropdown-menu {

            position: fixed !important;

            z-index: 10000015 !important;

            background: #ffffff !important;

            border: 1px solid #cbd5e1 !important;

            border-radius: 5px;

            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;

            max-height: 220px;

            overflow-y: auto;

            display: none;

            margin: 0;

            padding: 4px 0;

            list-style: none;

        }



        .exclude-dropdown-item {

            padding: 5px 12px;

            font-size: 12px;

            font-weight: 600;

            color: #1e293b;

            cursor: pointer;

            border-bottom: 1px solid #f8fafc;

            transition: background 0.1s;

        }



        .exclude-dropdown-item:last-child {

            border-bottom: none;

        }



        .exclude-dropdown-item:hover {

            background: #f0fdf4;

            color: #008784;

            font-weight: 700;

        }



        .qb-config-footer {

            background: #f8fafc !important;

            border-top: 1px solid #e2e8f0 !important;

        }



        .qb-config-btn-close {

            background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%) !important;

            border: 1px solid #cbd5e1 !important;

            color: #334155 !important;

            font-weight: 600 !important;

            font-size: 11.5px !important;

            height: 26px !important;

            padding: 0 14px !important;

            border-radius: 4px !important;

            cursor: pointer !important;

        }



        .qb-config-btn-close:hover {

            background: #e2e8f0 !important;

            color: #0f172a !important;

        }

        /* Floating Inline Values Suggestion Dropdown */

        .values-suggest-dropdown {

            position: fixed !important;

            z-index: 999999 !important;

            background: #ffffff !important;

            border: 1px solid #cbd5e1 !important;

            border-radius: 4px;

            box-shadow: 0 10px 25px rgba(0,0,0,0.12) !important;

            max-height: 240px;

            overflow-y: auto;

            display: none;

            margin: 0;

            padding: 4px 0;

            list-style: none;

        }



        .values-suggest-item {

            padding: 6px 12px;

            font-size: 12.5px;

            color: #1e293b;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: space-between;

        }



        .values-suggest-item:hover,

        .values-suggest-item.active {

            background: #f1f5f9;

            color: #0f172a;

        }



        .values-suggest-create {

            color: #00a09d !important;

            font-weight: 600;

            border-bottom: 1px solid #f1f5f9;

        }



        .values-suggest-create:hover {

            background: #f0fdfa !important;

            color: #008784 !important;

        }



        /* Odoo-style Variant Table Combination Badge */

        .variant-combo-pill {

            display: inline-block;

            background: #e2e8f0;

            color: #1e293b;

            font-size: 14px !important;

            font-weight: 700 !important;

            padding: 4px 10px !important;

            border-radius: 5px !important;

            margin: 2px 3px !important;

            border: 1px solid #cbd5e1;

            white-space: nowrap !important;

            line-height: 1.4 !important;

        }



        /* Matrix Table - Clean ERP Flat Grid with Zebra Rows & Interactive Focus */

        /* =====================================================================
           VARIANTS MATRIX TABLE: FULL WIDTH, STRIPED ROWS, HOVER HIGHLIGHT & RESIZING (ENHANCED FONT SIZE)
           ===================================================================== */
        body.vt-col-resizing {
            cursor: col-resize !important;
            user-select: none !important;
        }

        body.vt-col-resizing * {
            user-select: none !important;
        }

        /* Sticky Scrollable Container for Matrix Table */
        #variantsContainer .table-responsive {
            max-height: calc(100vh - 210px);
            min-height: 500px;
            overflow-y: auto !important;
            overflow-x: auto !important;
            position: relative;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            scroll-behavior: smooth;
        }

        #variantsContainer .table-responsive::-webkit-scrollbar {
            width: 8px;
            height: 9px;
        }

        #variantsContainer .table-responsive::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }

        #variantsContainer .table-responsive::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }

        #variantsContainer .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        #variantsTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: none !important;
            border-top: none !important;
            border-bottom: 2px solid #cbd5e1 !important;
            border-radius: 0 !important;
            width: 100% !important;
        }

        #variantsTable thead {
            position: sticky !important;
            top: 0 !important;
            z-index: 25 !important;
        }

        #variantsTable thead th {
            position: sticky !important;
            top: 0 !important;
            z-index: 25 !important;
            background: #f1f5f9 !important;
            color: #1e293b !important;
            font-size: 15px !important;
            font-weight: 800 !important;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 10px 8px !important;
            border-top: 1px solid #e2e8f0 !important;
            border-left: none !important;
            border-right: 1px solid #e2e8f0 !important;
            border-bottom: 2px solid #cbd5e1 !important;
            white-space: nowrap;
            user-select: none;
            box-sizing: border-box;
            box-shadow: 0 2px 4px rgba(15, 23, 42, 0.08), inset 0 -2px 0 #cbd5e1 !important;
        }

        #variantsTable thead th span,
        #variantsTable thead th div {
            font-size: 15px !important;
            font-weight: 800 !important;
        }

        #variantsTable thead th button {
            font-size: 12px !important;
        }

        #variantsTable thead th:last-child {
            border-right: none !important;
        }

        /* Column Resizer Handle (Portion change by dragging column border) */
        #variantsTable thead th .vt-col-resizer {
            position: absolute;
            top: 0;
            right: 0;
            width: 8px;
            height: 100%;
            cursor: col-resize;
            user-select: none;
            z-index: 10;
            display: block;
        }

        #variantsTable thead th .vt-col-resizer::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            right: 0;
            width: 2px;
            background: transparent;
            transition: background 0.15s ease;
        }

        #variantsTable thead th .vt-col-resizer:hover::after,
        #variantsTable thead th .vt-col-resizer.is-resizing::after {
            background: #2563eb;
            box-shadow: 0 0 5px rgba(37, 99, 235, 0.9);
        }

        /* Alternating Zebra Striping ("background strip wala") */
        #variantsTable tbody tr:nth-child(even) td {
            background-color: #dbe7f4 !important; /* Distinct QuickBooks Cool Blue Stripe */
        }

        #variantsTable tbody tr:nth-child(odd) td {
            background-color: #ffffff !important;
        }

        /* Hover Highlight on any strip/row ("jis bhe trip/strip par cursor lakar jayn vo highlight ho") */
        #variantsTable tbody tr:hover td {
            background-color: #bfdbfe !important; /* Prominent dark blue hover highlight */
        }

        #variantsTable tbody tr:hover td:first-child {
            box-shadow: inset 5px 0 0 #1d4ed8 !important; /* Dark royal blue prominent indicator strip */
        }

        #variantsTable tbody td {
            padding: 6px 8px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-left: none !important;
            border-right: 1px solid #cbd8e7 !important;
            border-bottom: 1px solid #c8d7e6 !important;
            font-size: 15px !important;
            color: #0f172a !important;
            transition: background-color 0.12s ease;
        }

        #variantsTable tbody td:last-child {
            border-right: none !important;
        }

        /* Cell inputs & selects - font size increased to 15px, height 36px, transparent idle background */
        #variantsTable tbody td .form-control,
        #variantsTable tbody td .form-control-sm,
        #variantsTable tbody td .form-select,
        #variantsTable tbody td .form-select-sm,
        #variantsTable tbody td input,
        #variantsTable tbody td select,
        #variantsTable tbody td .variant-location-input,
        #variantsTable tbody td .variant-sky-pcode-input,
        #variantsTable tbody td .variant-rot-pcode-input {
            height: 36px !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            border-radius: 4px !important;
            border: 1px solid transparent !important;
            background-color: transparent !important;
            box-shadow: none !important;
            padding: 4px 8px !important;
            color: #0f172a !important;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        /* Hover on cell input */
        #variantsTable tbody td .form-control:hover,
        #variantsTable tbody td .form-select:hover,
        #variantsTable tbody td input:hover,
        #variantsTable tbody td select:hover {
            border-color: #94a3b8 !important;
            background-color: rgba(255, 255, 255, 0.7) !important;
        }

        /* On Click / Focus: highlight active box */
        #variantsTable tbody td .form-control:focus,
        #variantsTable tbody td .form-select:focus,
        #variantsTable tbody td input:focus,
        #variantsTable tbody td select:focus {
            border: 1.5px solid #2563eb !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.22) !important;
            outline: none !important;
        }

        /* Readonly inputs (e.g. P-Codes, Serial) */
        #variantsTable tbody td input[readonly] {
            border: 1px solid transparent !important;
            background-color: transparent !important;
            cursor: default;
            font-weight: 700 !important;
            color: #334155 !important;
            font-size: 15px !important;
        }

        #variantsTable tbody td input[readonly]:focus {
            border: 1.5px solid #94a3b8 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 2px rgba(148, 163, 184, 0.2) !important;
        }

        /* Hide number spinner buttons (up/down +/- buttons) */
        #variantsTable input[type=number]::-webkit-outer-spin-button,
        #variantsTable input[type=number]::-webkit-inner-spin-button,
        .config-attr-table input[type=number]::-webkit-outer-spin-button,
        .config-attr-table input[type=number]::-webkit-inner-spin-button {
            -webkit-appearance: none !important;
            margin: 0 !important;
        }

        #variantsTable input[type=number],
        .config-attr-table input[type=number] {
            -moz-appearance: textfield !important;
        }

        /* Draggable Column Headers (reordering position) */
        #variantsTable thead th[draggable="true"] {
            cursor: grab !important;
            user-select: none !important;
        }

        #variantsTable thead th[draggable="true"]:active {
            cursor: grabbing !important;
        }

        #variantsTable thead th.th-dragging {
            opacity: 0.4 !important;
            background: #e0e7ff !important;
        }

        #variantsTable thead th.th-drag-over-left {
            border-left: 3px solid #2563eb !important;
            background-color: #e0e7ff !important;
        }

        #variantsTable thead th.th-drag-over-right {
            border-right: 3px solid #2563eb !important;
            background-color: #e0e7ff !important;
        }

        /* Specific Cell Highlights */
        #variantsTable td.col-serial input {
            font-size: 15px !important;
            font-weight: 800 !important;
        }
        #variantsTable td.col-item-number input {
            font-size: 15px !important;
            font-weight: 700 !important;
        }
        #variantsTable td.col-ref input {
            font-size: 14.5px !important;
            font-weight: 600 !important;
        }
        #variantsTable td.col-name {
            font-size: 15px !important;
            font-weight: 600 !important;
        }
        #variantsTable input.stock-input {
            font-size: 16px !important;
            font-weight: 800 !important;
        }
        #variantsTable input.conv-factor-input {
            font-size: 15px !important;
            font-weight: 700 !important;
            height: 36px !important;
        }

        #variantsTable input.variant-sky-pcode-input,
        #variantsTable input.variant-rot-pcode-input {
            font-size: 15px !important;
            font-weight: 800 !important;
            letter-spacing: 0.5px !important;
        }
        #variantsTable .variant-location-input {
            font-size: 14.5px !important;
            height: 36px !important;
            font-weight: 600 !important;
        }

        /* Action Buttons */

        .btn-primary-odoo {

            background: var(--primary);

            color: #fff;

            border: none;

            padding: 8px 22px !important;

            border-radius: var(--radius-md);

            font-weight: 700;

            font-size: 14.5px !important;

            display: inline-flex;

            align-items: center;

            gap: 6px;

            box-shadow: 0 1px 4px rgba(79, 70, 229, 0.25);

            transition: all 0.15s;

        }



        .btn-primary-odoo:hover {

            background: var(--primary-hover);

            color: #fff;

        }



        .btn-cancel-odoo {

            background: #fff;

            color: #475569;

            border: 1px solid var(--border-strong);

            padding: 8px 20px !important;

            border-radius: var(--radius-md);

            font-weight: 600;

            font-size: 14.5px !important;

            text-decoration: none;

            display: inline-flex;

            align-items: center;

            transition: all 0.12s;

        }



        .btn-cancel-odoo:hover {

            background: #f1f5f9;

            color: var(--text-main);

        }



        /* Mobile Responsive */

        @media (max-width: 767px) {
            /* Full-screen Android-app overlay when Variants Matrix is opened on mobile */
            #tab-variants-matrix.active {
                position: fixed !important;
                inset: 0 !important;
                z-index: 99999 !important;
                background: #f3f6fb !important;
                font-family: "Plus Jakarta Sans", "Segoe UI", Helvetica, Arial, sans-serif !important;
                overflow-y: auto !important;
                padding: 0 0 28px 0 !important;
                display: block !important;
            }
            /* Systematic Android-app card layout for Variants Matrix on mobile */
            .mobile-swipe-hint,
            #variantsContainer .d-md-none.bg-primary-subtle {
                display: none !important;
            }
            #variantsContainer .table-responsive {
                overflow-x: hidden !important;
                border: none !important;
                background: transparent !important;
                padding: 4px 2px !important;
            }
            #variantsTable,
            #variantsTable tbody {
                display: block !important;
                width: 100% !important;
                min-width: 0 !important;
            }
            #variantsTable thead {
                display: none !important;
            }
            #variantsTable tbody tr {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 10px 12px !important;
                background: #ffffff !important;
                border: 1px solid #e5eaf3 !important;
                border-top: 3px solid #2563eb !important;
                border-radius: 20px !important;
                padding: 16px !important;
                margin-bottom: 14px !important;
                box-shadow: 0 14px 30px -18px rgba(15, 23, 60, 0.35) !important;
                width: 100% !important;
            }
            #variantsTable tbody tr td {
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                justify-content: flex-start !important;
                width: 100% !important;
                min-width: 0 !important;
                max-width: 100% !important;
                padding: 0 !important;
                border: none !important;
                white-space: normal !important;
                gap: 3px !important;
            }
            #variantsTable tbody tr td.col-select {
                grid-column: 1 / -1 !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: flex-start !important;
                gap: 8px !important;
                padding-bottom: 6px !important;
                border-bottom: 1px solid #e2e8f0 !important;
            }
            #variantsTable tbody tr td.col-name,
            #variantsTable tbody tr td.col-attrs,
            #variantsTable tbody tr td.col-image,
            #variantsTable tbody tr td.col-storage-type,
            #variantsTable tbody tr td.col-location,
            #variantsTable tbody tr td.col-action {
                grid-column: 1 / -1 !important;
            }
            #variantsTable tbody tr td.col-action {
                flex-direction: row !important;
                justify-content: flex-end !important;
                padding-top: 8px !important;
                border-top: 1px solid #e2e8f0 !important;
            }
            #variantsTable tbody tr td::before {
                font-size: 10.5px !important;
                font-weight: 700 !important;
                color: #64748b !important;
                text-transform: uppercase !important;
                letter-spacing: 0.3px !important;
            }
            #variantsTable tbody tr td.col-select::before { content: "Select"; order: 2; }
            #variantsTable tbody tr td.col-serial::before { content: "Serial No"; }
            #variantsTable tbody tr td.col-ref::before { content: "Internal Ref"; }
            #variantsTable tbody tr td.col-item-number::before { content: "Item #"; }
            #variantsTable tbody tr td.col-name::before { content: "Product Name"; }
            #variantsTable tbody tr td.col-attrs::before { content: "Attributes"; }
            #variantsTable tbody tr td.col-image::before { content: "Image"; }
            #variantsTable tbody tr td.col-storage-type::before { content: "Location Type"; }
            #variantsTable tbody tr td.col-location::before { content: "Rack / Shelf"; }
            #variantsTable tbody tr td.col-stock::before { content: "On Hand"; }
            #variantsTable tbody tr td.col-conv::before { content: "Conv / Pack"; }
            #variantsTable tbody tr td.col-sale::before { content: "Sky Price"; }
            #variantsTable tbody tr td.col-sky-pcode::before { content: "Sky P-Code"; }
            #variantsTable tbody tr td.col-cost::before { content: "Cost"; }
            #variantsTable tbody tr td.col-wholesale::before { content: "Rot Price"; }
            #variantsTable tbody tr td.col-rot-pcode::before { content: "Rot P-Code"; }
            #variantsTable tbody tr td.col-barcode::before { content: "Barcode"; }
            #variantsTable tbody tr td input:not([type="checkbox"]),
            #variantsTable tbody tr td select {
                max-width: 100% !important;
                width: 100% !important;
                text-align: left !important;
                font-size: 13px !important;
                height: 32px !important;
            }
        }
        @media (max-width: 991px) {

            .page-container {

                padding: 10px 8px 70px 8px;

            }

            .product-identity-card {

                padding: 12px;

            }

            .title-row {

                flex-wrap: wrap;

            }

            .image-box-container {

                margin-top: 10px;

            }

            .odoo-tabs-content-wrap {

                padding: 12px;

            }

            .form-row-item {

                flex-direction: column;

                align-items: flex-start;

                gap: 4px;

                min-height: auto;

                padding: 8px 0;

            }

            .field-label {

                width: 100%;

            }

            .desktop-action-bar {

                display: none !important;

            }

            .mobile-action-bar {

                display: flex !important;

            }

        }



        .mobile-action-bar {

            display: none;

            position: fixed;

            bottom: 0;

            left: 0;

            right: 0;

            z-index: 1050;

            background: #fff;

            border-top: 1.5px solid var(--border-strong);

            padding: 10px 14px;

            box-shadow: 0 -3px 15px rgba(0,0,0,0.08);

            gap: 10px;

        }

        /* =====================================================================
           OPENING STOCK QB/ODOO THEME PARITY + FULL-SCREEN MATRIX MAXIMIZATION
           ===================================================================== */
        .main-wrapper,
        .page-wrapper {
            padding: 0 !important;
            margin: 0 !important;
            min-height: auto !important;
        }
        .app-page-body,
        .main-content {
            padding: 0 !important;
            margin: 0 !important;
            min-height: auto !important;
        }
        .content {
            padding: 2px 4px !important;
            margin: 0 !important;
        }
        footer {
            display: none !important;
        }
        body.product-page-body {
            background: #e9eff6 !important;
        }
        .page-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 2px 4px !important;
            box-sizing: border-box !important;
            font-family: 'Poppins', "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        }
        .page-container input,
        .page-container select,
        .page-container button,
        .page-container textarea,
        .page-container .font-monospace,
        #variantsTable,
        #variantsTable th,
        #variantsTable td,
        #variantsTable input,
        #variantsTable select,
        #variantsTable .font-monospace {
            font-family: 'Poppins', "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        }
        .odoo-tabs-content-wrap .form-label,
        #tab-general .form-label {
            font-size: 14.5px !important;
        }
        .odoo-tabs-content-wrap .form-control,
        .odoo-tabs-content-wrap .form-select {
            font-size: 15px !important;
        }

        /* Dark Navy Top Bar (matches Opening Stock .qb-win-header) */
        .page-header-bar {
            min-height: 34px !important;
            background: linear-gradient(180deg, #18385e 0%, #102641 100%) !important;
            color: #ffffff !important;
            border: 1px solid #0a192b !important;
            border-radius: 4px !important;
            padding: 3px 10px !important;
            margin-bottom: 3px !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.22);
            gap: 8px !important;
        }
        .page-header-bar h5 {
            font-size: 16px !important;
            font-weight: 700 !important;
            color: #ffffff !important;
            margin: 0 !important;
            letter-spacing: 0.2px;
        }
        .page-header-bar small {
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #93c5fd !important;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .page-header-bar .back-btn {
            width: 26px !important;
            height: 26px !important;
            border-radius: 4px !important;
            background: rgba(255,255,255,0.16) !important;
            border: 1px solid rgba(255,255,255,0.34) !important;
            color: #ffffff !important;
            font-size: 12px !important;
        }
        .page-header-bar .back-btn:hover {
            background: rgba(255,255,255,0.28) !important;
            border-color: #ffffff !important;
            color: #ffffff !important;
        }

        /* QuickBooks / Opening Stock Glossy Action Buttons */
        .qb-btn-blue {
            background: linear-gradient(180deg, #5ea5ee 0%, #3077c1 48%, #2061a9 52%, #195293 100%) !important;
            border: 1px solid #15457a !important;
            border-radius: 4px !important;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.45), 0 1px 2px rgba(0,0,0,0.2) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 13px !important;
            padding: 2px 10px !important;
            min-height: 26px !important;
            height: 26px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            cursor: pointer;
            text-decoration: none !important;
            white-space: nowrap;
        }
        .qb-btn-blue:hover { filter: brightness(1.08); color: #ffffff !important; }

        .qb-btn-green,
        .page-header-bar .btn-primary-odoo,
        .desktop-action-bar .btn-primary-odoo {
            background: linear-gradient(180deg, #53af41 0%, #35832a 100%) !important;
            border: 1px solid #286c1f !important;
            border-radius: 4px !important;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.4), 0 1px 2px rgba(0,0,0,0.2) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 13px !important;
            padding: 2px 11px !important;
            min-height: 26px !important;
            height: 26px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            cursor: pointer;
            text-decoration: none !important;
            white-space: nowrap;
        }
        .qb-btn-green:hover,
        .page-header-bar .btn-primary-odoo:hover,
        .desktop-action-bar .btn-primary-odoo:hover {
            filter: brightness(1.08);
            color: #ffffff !important;
        }

        .odoo-action-btn,
        .page-header-bar .btn-cancel-odoo,
        .desktop-action-bar .btn-cancel-odoo {
            background: linear-gradient(180deg, #ffffff 0%, #e4ecf6 100%) !important;
            border: 1.5px solid #3f5c80 !important;
            color: #0a192b !important;
            font-weight: 700 !important;
            border-radius: 4px !important;
            min-height: 26px !important;
            height: 26px !important;
            padding: 1px 10px !important;
            font-size: 13px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            box-shadow: 0 1px 1px rgba(0,0,0,0.08);
            cursor: pointer;
            text-decoration: none !important;
            white-space: nowrap;
        }
        .odoo-action-btn:hover,
        .page-header-bar .btn-cancel-odoo:hover,
        .desktop-action-bar .btn-cancel-odoo:hover {
            background: #dbeafe !important;
            border-color: #2563eb !important;
            color: #1d4ed8 !important;
        }

        /* Compact Single-Row Product Identity Ribbon */
        .product-identity-card {
            background: linear-gradient(180deg, #e4ecf6 0%, #c7d6ea 100%) !important;
            border: 1.5px solid #5c7899 !important;
            border-radius: 4px !important;
            padding: 4px 8px !important;
            margin-bottom: 3px !important;
            box-shadow: none !important;
        }
        .product-identity-card .title-row {
            margin-bottom: 0 !important;
            gap: 6px !important;
        }
        .product-identity-card .star-fav-btn {
            width: 30px !important;
            height: 30px !important;
            border: 1.5px solid #3f5c80 !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            font-size: 14px !important;
        }
        .product-identity-card .product-name-input {
            height: 32px !important;
            font-size: 17px !important;
            font-weight: 700 !important;
            color: #020617 !important;
            border: 1.5px solid #3f5c80 !important;
            border-radius: 4px !important;
            padding: 2px 10px !important;
            background: #ffffff !important;
        }
        .product-identity-card .flags-row {
            gap: 11px !important;
            flex-wrap: nowrap !important;
        }
        .product-identity-card .odoo-check-label {
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #0a192b !important;
            gap: 5px !important;
        }
        .product-identity-card .odoo-check-label input[type="checkbox"] {
            width: 16px !important;
            height: 16px !important;
            accent-color: #18385e !important;
        }
        .product-identity-card .odoo-smart-btn {
            height: 30px !important;
            padding: 1px 9px !important;
            border: 1.5px solid #3f5c80 !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            gap: 5px !important;
            box-shadow: none !important;
        }
        .product-identity-card .odoo-smart-btn .smart-btn-icon {
            font-size: 13.5px !important;
            color: #18385e !important;
        }
        .product-identity-card .odoo-smart-btn .smart-btn-meta {
            flex-direction: row !important;
            align-items: baseline !important;
            gap: 4px !important;
        }
        .product-identity-card .odoo-smart-btn .smart-btn-val {
            font-size: 14.5px !important;
            font-weight: 700 !important;
            color: #020617 !important;
        }
        .product-identity-card .odoo-smart-btn .smart-btn-lbl {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #1e293b !important;
        }
        .product-identity-card .image-box-container {
            width: 36px !important;
            height: 30px !important;
            margin: 0 !important;
        }
        .product-identity-card .product-avatar-box {
            border: 1.5px solid #3f5c80 !important;
            border-radius: 4px !important;
            background: #ffffff !important;
        }
        .product-identity-card .product-avatar-box .cam-icon {
            font-size: 14px !important;
            color: #18385e !important;
        }
        .product-identity-card .product-avatar-box .cam-plus,
        .product-identity-card #uploadPlaceholder .fw-bold {
            display: none !important;
        }
        .product-identity-card .product-avatar-overlay {
            font-size: 8px !important;
        }
        .product-identity-card .product-avatar-overlay i {
            font-size: 10px !important;
        }
        .product-identity-card .clear-img-btn {
            width: 15px !important;
            height: 15px !important;
            font-size: 10px !important;
            top: -5px !important;
            right: -5px !important;
        }

        /* Tabs Ribbon & Tight Content Wrapper */
        .odoo-tabs-container {
            margin-bottom: 3px !important;
        }
        .odoo-tabs-nav {
            background: linear-gradient(180deg, #e4ecf6 0%, #c7d6ea 100%) !important;
            border: 1.5px solid #5c7899 !important;
            border-radius: 4px 4px 0 0 !important;
            padding: 3px 8px !important;
            gap: 6px !important;
        }
        .odoo-tab-link {
            background: #ffffff !important;
            border: 1.5px solid #476282 !important;
            border-radius: 4px !important;
            padding: 1px 13px !important;
            height: 27px !important;
            display: inline-flex !important;
            align-items: center !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            color: #0a192b !important;
        }
        .odoo-tab-link:hover {
            background: #edf3fa !important;
            border-color: #102641 !important;
            color: #020617 !important;
        }
        .odoo-tab-link.active {
            background: linear-gradient(180deg, #5ea5ee 0%, #3077c1 48%, #2061a9 52%, #195293 100%) !important;
            border: 1px solid #15457a !important;
            color: #ffffff !important;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.3), 0 1px 2px rgba(0,0,0,0.2) !important;
        }
        .odoo-tabs-content-wrap {
            padding: 3px !important;
            border: 1.5px solid #5c7899 !important;
            border-top: none !important;
            border-radius: 0 0 4px 4px !important;
            background: #eef2f7 !important;
            box-shadow: none !important;
        }

        /* Section Cards & Compact Attributes Config */
        .erp-section-card {
            border: 1.5px solid #5c7899 !important;
            border-radius: 4px !important;
            margin-bottom: 3px !important;
            background: #ffffff !important;
        }
        .erp-section-header {
            background: linear-gradient(180deg, #e4ecf6 0%, #c7d6ea 100%) !important;
            border-bottom: 1.5px solid #5c7899 !important;
            padding: 3px 8px !important;
            min-height: 30px !important;
        }
        .erp-section-title {
            font-size: 13.5px !important;
            font-weight: 700 !important;
            color: #0a192b !important;
            gap: 6px !important;
        }
        .erp-section-title i {
            font-size: 14px !important;
            color: #18385e !important;
        }
        #tab-general .erp-section-body,
        #tab-sales .erp-section-body,
        #tab-prices .erp-section-body,
        #tab-purchase .erp-section-body,
        #tab-inventory .erp-section-body,
        #tab-accounting .erp-section-body {
            padding: 8px 10px !important;
        }
        #attributesConfigCard .attr-table th {
            background: linear-gradient(180deg, #e8eff7 0%, #cfdceb 100%) !important;
            color: #0a192b !important;
            font-size: 12.5px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            padding: 4px 6px !important;
            border-bottom: 1.5px solid #5c7899 !important;
        }
        #attributesConfigCard .attr-table td {
            padding: 3px 5px !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }
        #attributesConfigCard .attr-name-input {
            height: 28px !important;
            min-height: 28px !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #020617 !important;
            border: 1.5px solid #3f5c80 !important;
            padding: 1px 24px 1px 8px !important;
        }
        #attributesConfigCard .values-tag-box {
            min-height: 28px !important;
            padding: 2px 6px !important;
            gap: 4px !important;
            border: 1.5px solid #3f5c80 !important;
        }
        #attributesConfigCard .tag-pill {
            padding: 1px 7px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            background: #e2ebf5 !important;
            color: #0a192b !important;
            border: 1px solid #476282 !important;
            border-radius: 3px !important;
        }
        #attributesConfigCard .tag-pill .remove-tag {
            color: #b91c1c !important;
            font-size: 14px !important;
        }
        #attributesConfigCard .tag-input-field {
            min-width: 75px !important;
            height: 24px !important;
            font-size: 13.5px !important;
            padding: 1px 4px !important;
            color: #020617 !important;
        }
        #attributesConfigCard .btn-configure-attr,
        #attributesConfigCard .btn-edit-attr {
            padding: 2px 8px !important;
            font-size: 12px !important;
            height: 25px !important;
        }
        #attributesConfigCard .add-line-btn {
            padding: 2px 6px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #0f766e !important;
        }

        /* Opening Stock Matrix Style (#variantsTable) */
        #matrixBodyContainer {
            padding: 0 !important;
        }
        #variantsContainer .table-responsive {
            border: none !important;
            border-radius: 0 !important;
            background: #ffffff !important;
        }
        #variantsTable thead th {
            background: linear-gradient(180deg, #e8eff7 0%, #cfdceb 100%) !important;
            color: #0a192b !important;
            font-size: 12.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.2px !important;
            padding: 5px 5px !important;
            border-top: none !important;
            border-bottom: 2px solid #5c7899 !important;
            border-right: 1px solid #8fa6c2 !important;
            box-shadow: none !important;
        }
        #variantsTable thead th span,
        #variantsTable thead th div {
            font-size: 12.5px !important;
            font-weight: 700 !important;
            gap: 4px !important;
        }
        #variantsTable thead th button.btn-link {
            background: #ffffff !important;
            border: 1px solid #3f5c80 !important;
            border-radius: 3px !important;
            color: #0a192b !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            padding: 0 5px !important;
            height: 19px !important;
            line-height: 17px !important;
            flex-shrink: 0;
        }
        #variantsTable thead th button.btn-link:hover {
            background: #dbeafe !important;
            border-color: #1d4ed8 !important;
            color: #1d4ed8 !important;
        }
        #variantsTable tbody tr:nth-child(even) td {
            background-color: #dbe7f4 !important;
        }
        #variantsTable tbody tr:nth-child(odd) td {
            background-color: #ffffff !important;
        }
        #variantsTable tbody tr:hover td {
            background-color: #bfdbfe !important;
            color: #020617 !important;
        }
        #variantsTable tbody tr:hover td:first-child {
            box-shadow: inset 4px 0 0 #1d4ed8 !important;
        }
        #variantsTable tbody tr:hover td input:not(:focus),
        #variantsTable tbody tr:hover td select:not(:focus) {
            border-color: transparent !important;
        }
        #variantsTable tbody td {
            padding: 4px 5px !important;
            border-bottom: 1px solid #c8d7e6 !important;
            border-right: 1px solid rgba(148, 163, 184, 0.35) !important;
            font-size: 15px !important;
            color: #020617 !important;
        }
        #variantsTable tbody td .form-control,
        #variantsTable tbody td .form-control-sm,
        #variantsTable tbody td .form-select,
        #variantsTable tbody td .form-select-sm,
        #variantsTable tbody td input:not([type="checkbox"]):not([type="radio"]),
        #variantsTable tbody td select,
        #variantsTable tbody td .variant-location-input {
            min-height: 35px !important;
            height: 35px !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            color: #020617 !important;
            background-color: transparent !important;
            border: 1px solid transparent !important;
            border-radius: 4px !important;
            padding: 2px 5px !important;
            box-shadow: none !important;
        }
        #variantsTable tbody td .form-control:hover,
        #variantsTable tbody td .form-select:hover,
        #variantsTable tbody td input:not([type="checkbox"]):not([type="radio"]):hover,
        #variantsTable tbody td select:hover {
            border-color: transparent !important;
            background-color: rgba(255, 255, 255, 0.65) !important;
        }
        #variantsTable tbody td .form-control:focus,
        #variantsTable tbody td .form-select:focus,
        #variantsTable tbody td input:not([type="checkbox"]):not([type="radio"]):focus,
        #variantsTable tbody td select:focus {
            border: 1.5px solid #2563eb !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2) !important;
        }
        #variantsTable tbody td input.variant-sky-pcode-input,
        #variantsTable tbody td input.variant-rot-pcode-input {
            background-color: transparent !important;
            border: 1px solid transparent !important;
            color: #0a192b !important;
            font-weight: 700 !important;
            text-align: center !important;
            font-size: 15px !important;
            height: 35px !important;
            min-height: 35px !important;
        }
        #variantsTable tbody td input.conv-factor-input {
            border: 1px solid transparent !important;
            border-radius: 4px !important;
            height: 35px !important;
            min-height: 35px !important;
            font-size: 15px !important;
            color: #047857 !important;
            background: transparent !important;
        }
        #variantsTable tbody td input[name="variant_serial_no[]"] {
            background-color: transparent !important;
            border: 1px solid transparent !important;
            color: #0a192b !important;
            font-size: 15px !important;
        }
        #variantsTable .col-select input[type="checkbox"] {
            width: 18px !important;
            height: 18px !important;
            position: static !important;
            margin: 0 auto !important;
            accent-color: #18385e !important;
            cursor: pointer;
        }
        #variantsTable .matrix-loc-cell {
            gap: 4px !important;
            min-width: 146px !important;
        }
        #variantsTable .matrix-loc-cell .loc-pill-group {
            border: none !important;
            background: transparent !important;
            border-radius: 4px !important;
            padding: 0 !important;
            gap: 2px !important;
            height: 35px !important;
            align-items: center;
        }
        #variantsTable .matrix-loc-cell .loc-pill-group .btn {
            height: 28px !important;
            line-height: 28px !important;
            padding: 0 8px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #0a192b !important;
            border: none !important;
            background: rgba(15, 23, 42, 0.06) !important;
            border-radius: 3px !important;
        }
        #variantsTable .matrix-loc-cell .loc-pill-group .btn-check:checked + .btn {
            background: linear-gradient(180deg, #5ea5ee 0%, #195293 100%) !important;
            color: #ffffff !important;
        }
        #variantsTable .matrix-loc-cell .row-wh-select {
            height: 35px !important;
            min-height: 35px !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #020617 !important;
            border: 1px solid transparent !important;
            background-color: transparent !important;
            max-width: 98px !important;
            padding: 1px 14px 1px 5px !important;
        }
        #variantsTable .matrix-loc-cell .row-shop-badge {
            height: 32px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            background: transparent !important;
            border: none !important;
            color: #0a192b !important;
        }
        #variantsTable .variant-location-input {
            min-width: 122px !important;
            font-size: 14px !important;
        }
        #variantsTable .variant-combo-pill {
            font-size: 13.5px !important;
            font-weight: 700 !important;
            padding: 2px 7px !important;
            margin: 1px 2px !important;
            background: rgba(15, 23, 42, 0.08) !important;
            color: #0a192b !important;
            border: none !important;
            border-radius: 3px !important;
            line-height: 1.3 !important;
        }

        /* Sticky Slim Opening Stock Footer Action Bar */
        .desktop-action-bar {
            background: linear-gradient(180deg, #e4ecf6 0%, #c7d6ea 100%) !important;
            border: 1.5px solid #5c7899 !important;
            border-radius: 4px !important;
            padding: 2px 10px !important;
            height: 32px !important;
            min-height: 32px !important;
            margin: 0 !important;
            box-shadow: none !important;
            justify-content: space-between !important;
        }
        .desktop-action-bar > span {
            font-size: 12.5px !important;
        }

        /* Full Viewport Height Matrix Occupancy on Desktop */
        @media (min-width: 992px) {
            html, body.product-page-body {
                height: 100% !important;
                overflow: hidden !important;
            }
            body.product-page-body .container-scroller {
                height: 100vh !important;
                max-height: 100vh !important;
                min-height: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
            }
            body.product-page-body .app-page-body {
                flex: 1 1 0 !important;
                min-height: 0 !important;
                height: auto !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
                padding: 2px 4px 4px 4px !important;
            }
            .page-container {
                flex: 1 1 0 !important;
                min-height: 0 !important;
                height: auto !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
                padding: 2px 4px !important;
            }
            .page-header-bar {
                flex-shrink: 0 !important;
            }
            #productForm {
                flex: 1 1 0 !important;
                min-height: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
            }
            .product-identity-card {
                flex-shrink: 0 !important;
            }
            .odoo-tabs-container {
                flex: 1 1 0 !important;
                min-height: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                margin-bottom: 4px !important;
                overflow: hidden !important;
            }
            .odoo-tabs-nav {
                flex-shrink: 0 !important;
            }
            .odoo-tabs-content-wrap {
                flex: 1 1 0 !important;
                min-height: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                overflow: hidden !important;
            }
            .desktop-action-bar {
                flex-shrink: 0 !important;
            }
            #tab-general.active,
            #tab-sales.active,
            #tab-prices.active,
            #tab-purchase.active,
            #tab-inventory.active,
            #tab-accounting.active {
                flex: 1 1 0;
                min-height: 0;
                overflow-y: auto;
                overflow-x: hidden;
                padding-bottom: 6px;
            }
            #tab-variants.active,
            #tab-variants-matrix.active {
                flex: 1 1 0;
                min-height: 0;
                display: flex !important;
                flex-direction: column;
                overflow-y: auto;
                overflow-x: hidden;
            }
            #attributesConfigCard {
                flex-shrink: 0;
            }
            #generatedVariantsCard {
                flex: 1 1 0;
                min-height: 200px;
                display: flex !important;
                flex-direction: column;
                margin-bottom: 2px !important;
                border: 1.5px solid #5c7899 !important;
            }
            #matrixBodyContainer {
                flex: 1 1 0;
                min-height: 0;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                padding: 0 !important;
            }
            #variantsContainer {
                flex: 1 1 0;
                min-height: 0;
                display: flex;
                flex-direction: column;
            }
            #variantsContainer .table-responsive {
                flex: 1 1 0;
                min-height: 0;
                max-height: none !important;
                overflow: auto !important;
            }
        }
        .mobile-matrix-scroll-hint {
            display: none;
        }

        @media (max-width: 991.98px) {
            html, body.product-page-body {
                overflow-x: hidden !important;
            }
            .app-mobile-topbar {
                padding: 0 10px !important;
            }
            .app-mobile-topbar > div:first-child {
                min-width: 0;
                flex: 1 1 auto;
            }
            .app-mobile-brand-title {
                max-width: 130px !important;
                font-size: 14px !important;
            }
            .page-container {
                padding: 6px 6px 88px 6px !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
            }

            /* Header & Product Identity Card */
            .page-header-bar {
                padding: 8px 10px !important;
                border-radius: 10px !important;
                margin-bottom: 6px !important;
            }
            .page-header-bar h5 {
                font-size: 14.5px !important;
                line-height: 1.25 !important;
            }
            .page-header-bar small {
                font-size: 10.5px !important;
            }
            .product-identity-card {
                padding: 10px !important;
                border-radius: 10px !important;
                margin-bottom: 6px !important;
            }
            .product-identity-card .title-row {
                min-width: 0 !important;
                width: 100% !important;
                flex: 1 1 100% !important;
            }
            .product-identity-card .product-name-input {
                font-size: 15px !important;
                padding: 6px 10px !important;
                height: 38px !important;
            }
            .product-identity-card .flags-row {
                width: 100%;
                flex-wrap: wrap !important;
                gap: 8px 12px !important;
                margin-top: 2px;
            }
            .product-identity-card .image-box-container {
                margin-top: 0 !important;
            }

            /* Tabs: Prevent Right-Edge Cut-Off on "Variants Matrix" */
            .odoo-tabs-nav {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 5px !important;
                padding: 6px !important;
                border-radius: 10px 10px 0 0 !important;
                overflow: visible !important;
            }
            .odoo-tab-item {
                flex: 1 1 auto !important;
                min-width: 0 !important;
            }
            .odoo-tab-link {
                width: 100% !important;
                justify-content: center !important;
                text-align: center !important;
                height: auto !important;
                min-height: 34px !important;
                padding: 6px 8px !important;
                font-size: 12px !important;
                line-height: 1.15 !important;
                white-space: normal !important;
            }
            .odoo-tabs-content-wrap {
                padding: 6px !important;
                border-radius: 0 0 10px 10px !important;
            }

            /* Matrix Section Header: Clean Title + 2x2 Action Grid */
            .erp-section-header {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 8px !important;
                padding: 10px !important;
            }
            .erp-section-title {
                font-size: 13px !important;
                line-height: 1.3 !important;
            }

            /* Attributes & Values Card + Mobile Card Rows (#attributesConfigTable) */
            #attributesConfigCard .erp-section-header {
                flex-direction: row !important;
                flex-wrap: wrap !important;
                align-items: center !important;
                justify-content: space-between !important;
            }
            #attrConfigBody {
                padding: 8px !important;
                background: #f8fafc !important;
            }
            #attributesConfigTable thead {
                display: none !important;
            }
            #attributesConfigTable,
            #attributesConfigTable tbody {
                display: block !important;
                width: 100% !important;
            }
            #attributesConfigTable tbody tr.attr-row {
                display: grid !important;
                grid-template-columns: 26px 1fr !important;
                gap: 8px 6px !important;
                background: #ffffff !important;
                border: 1.5px solid #cbd5e1 !important;
                border-radius: 10px !important;
                padding: 10px !important;
                margin-bottom: 10px !important;
                box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04) !important;
            }
            #attributesConfigTable tbody tr.attr-row:last-child {
                margin-bottom: 2px !important;
            }
            #attributesConfigTable tbody tr.attr-row td {
                border: none !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            #attributesConfigTable tbody tr.attr-row td:nth-child(1) {
                grid-column: 1;
                grid-row: 1;
                display: flex !important;
                align-items: center;
                justify-content: center;
            }
            #attributesConfigTable tbody tr.attr-row td:nth-child(2) {
                grid-column: 2;
                grid-row: 1;
            }
            #attributesConfigTable tbody tr.attr-row .attr-name-input {
                height: 36px !important;
                font-size: 13.5px !important;
                font-weight: 700 !important;
            }
            #attributesConfigTable tbody tr.attr-row .attr-caret-btn {
                height: 36px !important;
            }
            #attributesConfigTable tbody tr.attr-row td:nth-child(3) {
                grid-column: 1 / -1;
                grid-row: 2;
            }
            #attributesConfigTable tbody tr.attr-row .values-tag-box {
                min-height: 40px !important;
                padding: 6px 8px !important;
            }
            #attributesConfigTable tbody tr.attr-row td:nth-child(4) {
                grid-column: 1 / -1;
                grid-row: 3;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
                gap: 6px !important;
                padding-top: 8px !important;
                border-top: 1px dashed #e2e8f0 !important;
                white-space: normal !important;
            }
            #attributesConfigTable tbody tr.attr-row .btn-configure-attr,
            #attributesConfigTable tbody tr.attr-row .btn-edit-attr {
                flex: 1 1 0 !important;
                height: 34px !important;
                font-size: 12.5px !important;
                font-weight: 700 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 5px !important;
                margin: 0 !important;
                border-radius: 7px !important;
            }
            #attributesConfigTable tbody tr.attr-row .btn-delete-attr {
                width: 38px !important;
                height: 34px !important;
                flex: 0 0 38px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 7px !important;
                background: #fef2f2 !important;
                color: #dc2626 !important;
                border: 1px solid #fecaca !important;
            }
            #attrConfigBody > .border-top.bg-light {
                flex-wrap: wrap !important;
                gap: 6px !important;
                padding: 8px 10px !important;
                border-radius: 8px !important;
                margin-top: 6px !important;
            }
            #generatedVariantsCard .matrix-header-actions {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 6px !important;
                width: 100% !important;
            }
            #generatedVariantsCard .matrix-header-actions > * {
                width: 100% !important;
                justify-content: center !important;
                height: 34px !important;
                font-size: 11.5px !important;
                padding: 0 8px !important;
                border-radius: 8px !important;
                margin: 0 !important;
                white-space: nowrap !important;
            }

            /* Matrix Table: Proper Height, Smooth Horizontal & Vertical Touch Scroll */
            .mobile-matrix-scroll-hint {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                background: #eff6ff;
                color: #1d4ed8;
                border-bottom: 1px solid #bfdbfe;
                padding: 6px 10px;
                font-size: 11.5px;
                font-weight: 700;
            }
            #matrixBodyContainer {
                padding: 0 !important;
                overflow: visible !important;
            }
            #variantsContainer {
                overflow: visible !important;
            }
            #variantsContainer .table-responsive {
                min-height: 220px !important;
                max-height: 62vh !important;
                overflow-x: auto !important;
                overflow-y: auto !important;
                -webkit-overflow-scrolling: touch !important;
                border-radius: 0 0 6px 6px !important;
            }
            #variantsTable {
                width: max-content !important;
                min-width: 100% !important;
                table-layout: auto !important;
            }
            #variantsTable thead th {
                font-size: 11px !important;
                padding: 8px 8px !important;
                white-space: nowrap !important;
            }
            #variantsTable tbody td {
                padding: 6px 6px !important;
            }
            #variantsTable tbody td input,
            #variantsTable tbody td select {
                font-size: 13px !important;
                min-height: 32px !important;
            }
            #variantsTable td.col-serial { min-width: 105px !important; }
            #variantsTable td.col-ref { min-width: 105px !important; }
            #variantsTable td.col-item-number { min-width: 96px !important; }
            #variantsTable td.col-name { min-width: 130px !important; }
            #variantsTable td.col-attrs { min-width: 110px !important; }
            #variantsTable td.col-stock { min-width: 82px !important; }
            #variantsTable td.col-sale,
            #variantsTable td.col-cost,
            #variantsTable td.col-wholesale { min-width: 84px !important; }

            /* Sticky Bottom Action Bar */
            .mobile-action-bar {
                padding: 8px 12px !important;
                z-index: 1055 !important;
                box-shadow: 0 -4px 18px rgba(15, 23, 42, 0.14) !important;
            }
        }

    </style>



    <div class="container-fluid page-container">



        {{-- Page Top Header (Opening Stock Navy Ribbon) --}}

        <div class="page-header-bar">

            <div class="d-flex align-items-center gap-2">

                <a href="{{ route('product') }}" class="back-btn" title="Back to Products">

                    <i class="fas fa-arrow-left"></i>

                </a>

                <div class="d-flex align-items-baseline gap-2 flex-wrap">

                    <h5 class="fw-bold mb-0">Edit Product: {{ $product->item_name }}</h5>

                    <small>/ Catalog &amp; Variants Matrix</small>

                </div>

            </div>



            {{-- Action Buttons (Top Right Desktop) --}}

            <div class="d-none d-md-flex align-items-center gap-2">

                <a href="{{ route('product') }}" class="btn-cancel-odoo">Cancel</a>

                <button type="button" class="btn-primary-odoo" id="topSaveProductBtn">

                    <i class="fas fa-save"></i> Update Product

                </button>

            </div>

        </div>



        {{-- Main Form --}}

        <form id="productForm" action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" novalidate>

            @csrf

            @method('PUT')

            <input type="hidden" name="id" value="{{ $product->id }}">

            @csrf



            {{-- 1. COMPACT SINGLE-ROW PRODUCT IDENTITY RIBBON --}}

            <div class="product-identity-card">

                <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px;">

                    {{-- Left: Star + Product Title Input --}}

                    <div class="title-row flex-grow-1" style="min-width: 240px;">

                        <button type="button" class="star-fav-btn {{ ($product->is_favorite ?? 0) ? 'active' : '' }}" id="starToggle" title="Toggle Favorite">

                            <i class="far fa-star"></i>

                        </button>

                        <input type="hidden" name="is_favorite" id="is_favorite_input" value="{{ $product->is_favorite ?? 0 }}">

                        <div class="flex-grow-1">

                            <input type="text"

                                   class="product-name-input"

                                   name="product_name"

                                   id="product_name"

                                   placeholder="e.g. Cementex SLC"

                                   value="{{ old('product_name', $product->item_name) }}"

                                   autocomplete="off"

                                   required>

                        </div>

                    </div>

                    {{-- Right: Flags + Variant Stat + Compact Photo Box --}}

                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">

                        <div class="flags-row d-flex align-items-center">

                            <label class="odoo-check-label">

                                <input type="hidden" name="can_be_sold" value="0">
                                <input type="checkbox" name="can_be_sold" id="can_be_sold" value="1" {{ ($product->can_be_sold ?? 1) ? 'checked' : '' }}>

                                <span>Sales</span>

                            </label>

                            <label class="odoo-check-label">

                                <input type="hidden" name="can_be_purchased" value="0">
                                <input type="checkbox" name="can_be_purchased" id="can_be_purchased" value="1" {{ ($product->can_be_purchased ?? 1) ? 'checked' : '' }}>

                                <span>Purchase</span>

                            </label>

                            <label class="odoo-check-label d-flex align-items-center" title="Active: Visible in catalog & sales. Uncheck for Draft/Planning mode.">

                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ ($product->is_active ?? 1) ? 'checked' : '' }} onchange="document.getElementById('statusLabelBadge').textContent = this.checked ? 'Active' : 'Draft (Planned)'; document.getElementById('statusLabelBadge').className = this.checked ? 'badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5' : 'badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5';">

                                <span>Status:</span>

                                <span class="badge {{ ($product->is_active ?? 1) ? 'bg-success-subtle text-success border-success-subtle' : 'bg-warning-subtle text-warning border-warning-subtle' }} border px-2 py-0.5" id="statusLabelBadge" style="font-size: 11px;">{{ ($product->is_active ?? 1) ? 'Active' : 'Draft (Planned)' }}</span>

                            </label>

                        </div>

                        <div class="odoo-smart-buttons-wrap">

                            <button type="button" class="odoo-smart-btn" id="topVariantsStatBtn" title="View Product Variants">

                                <div class="smart-btn-icon"><i class="fas fa-layer-group"></i></div>

                                <div class="smart-btn-meta">

                                    <span class="smart-btn-val" id="topVariantsCount">0</span>

                                    <span class="smart-btn-lbl">Variants</span>

                                </div>

                            </button>

                        </div>

                        <div class="image-box-container position-relative">

                            <input type="file" id="imageInput" name="image" accept="image/*" style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); border: 0; opacity: 0;">

                            <input type="hidden" name="remove_image" id="removeImageInput" value="0">

                            @php

                                $currentImgUrl = $product->image_url;

                            @endphp

                            <label for="imageInput" class="product-avatar-box mb-0" id="avatarBox" title="Click or drop image to upload/change" style="cursor: pointer;">

                                <img id="preview" src="{{ $currentImgUrl ?? '' }}" class="{{ $currentImgUrl ? '' : 'd-none' }}" alt="Product Preview">

                                <div id="uploadPlaceholder" class="text-center p-0 {{ $currentImgUrl ? 'd-none' : '' }}" style="pointer-events: none;">

                                    <div class="cam-icon-wrap">

                                        <i class="fas fa-camera cam-icon"></i>

                                        <span class="cam-plus">+</span>

                                    </div>

                                    <div class="fw-bold text-muted mt-1" style="font-size: 10px;">Upload</div>

                                </div>

                                <div class="product-avatar-overlay">

                                    <i class="fas fa-camera"></i>

                                    <span>Change</span>

                                </div>

                            </label>

                            <button type="button" id="clearImageBtn" class="clear-img-btn {{ $currentImgUrl ? '' : 'd-none' }}" title="Remove image">&times;</button>

                        </div>

                    </div>

                </div>

            </div>



            {{-- 2. TABS NAVIGATION BAR & CONTENT --}}

            <div class="odoo-tabs-container">

                <ul class="odoo-tabs-nav" id="odooTabsNav">

                    <li class="odoo-tab-item">

                        <button type="button" class="odoo-tab-link active" data-tab="tab-general">General Information</button>

                    </li>

                    <li class="odoo-tab-item">

                        <button type="button" class="odoo-tab-link" data-tab="tab-variants">Attributes & Variants</button>

                    </li>

                    <li class="odoo-tab-item" id="tabVariantsMatrixItem">

                        <button type="button" class="odoo-tab-link" data-tab="tab-variants-matrix">Variants Matrix</button>

                    </li>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const tabItem = document.getElementById('tabVariantsMatrixItem');
                            if (tabItem) tabItem.style.display = '';
                        });
                    </script>

                    <li class="odoo-tab-item" style="display: none !important;">

                        <button type="button" class="odoo-tab-link" data-tab="tab-sales">Sales</button>

                    </li>

                    <li class="odoo-tab-item" style="display: none !important;">

                        <button type="button" class="odoo-tab-link" data-tab="tab-prices">Prices</button>

                    </li>

                    <li class="odoo-tab-item" style="display: none !important;">

                        <button type="button" class="odoo-tab-link" data-tab="tab-purchase">Purchase</button>

                    </li>

                    <li class="odoo-tab-item" style="display: none !important;">

                        <button type="button" class="odoo-tab-link" data-tab="tab-inventory">Inventory</button>

                    </li>

                    <li class="odoo-tab-item" style="display: none !important;">

                        <button type="button" class="odoo-tab-link" data-tab="tab-accounting">Accounting</button>

                    </li>

                </ul>



                <div class="odoo-tabs-content-wrap">



                    {{-- TAB 1: GENERAL INFORMATION (Sleek Odoo Layout) --}}

                    <div class="odoo-tab-pane active" id="tab-general">

                        <div class="row g-3">

                            

                            {{-- Left Column: Classification & Invoicing --}}

                            <div class="col-lg-5 col-md-12">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title">

                                            <i class="fas fa-sliders-h text-primary"></i> Product Type & Logistics

                                        </h6>

                                    </div>

                                    <div class="erp-section-body">

                                        

                                        {{-- Product Type ? --}}

                                        <div class="form-row-item">

                                            <label class="field-label">

                                                Product Type

                                                <span class="tooltip-icon" title="Goods: Storable inventory product. Service: Non-physical service. Combo: Bundle of items."><i class="fas fa-question-circle"></i></span>

                                            </label>

                                            <div class="field-value">

                                                <div class="radio-group-odoo">

                                                    <label class="odoo-radio">

                                                        <input type="radio" name="product_type" value="goods" checked>

                                                        <span>Goods</span>

                                                    </label>

                                                    <label class="odoo-radio">

                                                        <input type="radio" name="product_type" value="service">

                                                        <span>Service</span>

                                                    </label>

                                                    <label class="odoo-radio">

                                                        <input type="radio" name="product_type" value="combo">

                                                        <span>Combo</span>

                                                    </label>

                                                </div>

                                            </div>

                                        </div>



                                        {{-- Invoicing Policy ? --}}

                                        <div class="form-row-item">

                                            <label class="field-label">

                                                Invoicing Policy

                                                <span class="tooltip-icon" title="Ordered quantities: invoice upon purchase/sale order confirmation. Delivered quantities: invoice upon shipment."><i class="fas fa-question-circle"></i></span>

                                            </label>

                                            <div class="field-value">

                                                <select class="odoo-select" name="invoicing_policy" id="invoicing_policy">

                                                    <option value="ordered" selected>Ordered quantities</option>

                                                    <option value="delivered">Delivered quantities</option>

                                                </select>

                                            </div>

                                        </div>



                                        {{-- Track Inventory ? --}}

                                        <div class="form-row-item">

                                            <label class="field-label">

                                                Track Inventory

                                                <span class="tooltip-icon" title="Enable real-time stock tracking and inventory valuation"><i class="fas fa-question-circle"></i></span>

                                            </label>

                                            <div class="field-value d-flex align-items-center gap-2">

                                                <label class="odoo-switch">

                                                    <input type="checkbox" name="track_inventory" id="track_inventory" value="1" checked>

                                                    <span class="slider-round"></span>

                                                </label>

                                                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-0" style="font-size:12px; padding:3px 8px;" id="trackInventoryBadge">Active</span>

                                            </div>

                                        </div>



                                        {{-- Unit of Measurement (Master for all variants & QuickBooks POS UOM) --}}

                                        <div class="form-row-item">

                                            <label class="field-label d-flex align-items-center justify-content-between">

                                                <span>Base Unit of Measure <span class="text-danger ms-1">*</span></span>

                                                <span class="tooltip-icon" title="QuickBooks POS Unit of Measure System: Define Base Unit and multi-level units (e.g. Feet -> Pipe-16ft, Pipe-20ft) with separate prices, barcodes and ordering/selling preferences."><i class="fas fa-question-circle"></i></span>

                                            </label>

                                            <div class="field-value">

                                                <div class="d-flex gap-1 align-items-center flex-wrap">

                                                    <select class="odoo-select fw-semibold" id="general_unit_id" name="unit_id" required style="min-width: 140px; flex: 1;">

                                                        <option value="">Select Base Unit...</option>

                                                        @if(isset($units))

                                                            @foreach ($units as $u)

                                                                <option value="{{ $u->id }}" data-name="{{ $u->name }}" {{ ($product->unit_id == $u->id || (!empty($product->unit) && $product->unit->name === $u->name)) ? 'selected' : '' }}>{{ $u->name }}</option>

                                                            @endforeach

                                                        @endif

                                                    </select>

                                                    <button type="button" class="btn-quick-add" data-bs-toggle="modal" data-bs-target="#unitModal" data-toggle="modal" data-target="#unitModal" title="Add Unit">+</button>

                                                    <button type="button" class="btn btn-outline-primary btn-sm px-2 py-1 fw-bold shadow-sm d-inline-flex align-items-center" id="btnOpenUomModal" data-toggle="modal" data-target="#quickbooksUomModal" data-bs-toggle="modal" data-bs-target="#quickbooksUomModal" onclick="if(window.QuickbooksUom && typeof window.QuickbooksUom.openModal === 'function') { window.QuickbooksUom.openModal(); }" style="font-size: 13px; height: 38px; border-radius: 4px;" title="Open QuickBooks Unit of Measure Configuration">

                                                        <i class="fas fa-layer-group me-1 text-primary"></i> Units

                                                    </button>

                                                </div>

                                                <div class="mt-1 d-flex align-items-center gap-1" id="uomSummaryBadge">

                                                    @if(!empty($product->uom_data) && is_array($product->uom_data) && !empty($product->uom_data['units']))

                                                        <span class="badge bg-soft-primary text-primary border border-primary-subtle" style="font-size: 12px;">

                                                            <i class="fas fa-check-circle me-1"></i> QB Units: {{ count($product->uom_data['units']) }} defined

                                                        </span>

                                                    @endif

                                                </div>

                                                {{-- Hidden input for serializing QuickBooks UOM JSON structure --}}

                                                <input type="hidden" name="uom_data" id="product_uom_data" value="{{ is_array($product->uom_data) ? json_encode($product->uom_data) : ($product->uom_data ?? '') }}">

                                                <small class="text-muted" style="font-size:12.5px;">

                                                    <i class="fas fa-link text-primary me-1"></i> Base unit for inventory valuation & QuickBooks multi-unit conversions

                                                </small>

                                            </div>

                                        </div>



                                        {{-- Packing (Standard vs Custom) --}}

                                        <div class="form-row-item">

                                            <label class="field-label">

                                                Packing

                                                <span class="tooltip-icon" title="Configure standard predefined packaging or enter custom pack size for this product"><i class="fas fa-question-circle"></i></span>

                                            </label>

                                            <div class="field-value">

                                                <div class="radio-group-odoo mb-2">

                                                    <label class="odoo-radio">

                                                        <input type="radio" name="packing_type" value="standard" id="packing_type_standard" checked>

                                                        <span>Standard</span>

                                                    </label>

                                                    <label class="odoo-radio">

                                                        <input type="radio" name="packing_type" value="custom" id="packing_type_custom">

                                                        <span>Custom</span>

                                                    </label>

                                                </div>



                                                {{-- Standard Packing Selector --}}

                                                <div id="standardPackingContainer">

                                                    <div class="d-flex gap-1">

                                                        <select class="odoo-select" id="package_type_id" name="package_type_id">

                                                            <option value="" data-pieces="1">Select Standard Packing...</option>

                                                            @if(isset($packageTypes))

                                                                @foreach ($packageTypes as $pkg)

                                                                    <option value="{{ $pkg->id }}" data-pieces="{{ $pkg->pieces_per_box }}" data-name="{{ $pkg->name }}" {{ ($product->pieces_per_box == $pkg->pieces_per_box || $product->packing_name === $pkg->name) ? 'selected' : '' }}>{{ $pkg->name }} ({{ $pkg->pieces_per_box }} pcs)</option>

                                                                @endforeach

                                                            @endif

                                                        </select>

                                                        <button type="button" class="btn-quick-add" data-bs-toggle="modal" data-bs-target="#packageTypeModal" data-toggle="modal" data-target="#packageTypeModal" title="Add Standard Packing">+</button>

                                                    </div>

                                                    <div class="d-flex justify-content-between align-items-center mt-1">

                                                        <small class="text-muted" id="standardPackingHint" style="font-size:12.5px;">

                                                            <i class="fas fa-box-open text-primary me-1"></i> <span id="standardPackingHintText">Choose predefined box/carton packing</span>

                                                        </small>

                                                    </div>

                                                </div>



                                                {{-- Custom Packing Inputs --}}

                                                <div id="customPackingContainer" style="display: none;">

                                                    <div class="row g-1">

                                                        <div class="col-7">

                                                            <input type="text" class="odoo-input" name="custom_packing_name" id="custom_packing_name" value="{{ $product->packing_name ?? '' }}" placeholder="Packing Name (e.g. Bundle of 8)">

                                                        </div>

                                                        <div class="col-5">

                                                            <div class="input-group input-group-sm">

                                                                <input type="number" class="odoo-input text-center fw-bold" name="custom_pieces_per_box" id="custom_pieces_per_box" min="1" value="{{ $product->pieces_per_box ?? 1 }}" placeholder="Pcs">

                                                                <span class="input-group-text py-0 px-2 bg-light text-muted" style="font-size:12.5px;" id="customPiecesBadge">Pcs/Pk</span>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <small class="text-muted" style="font-size:12.5px;">

                                                        <i class="fas fa-edit text-info me-1"></i> Specify custom pieces per pack/box for this product

                                                    </small>

                                                </div>

                                            </div>

                                        </div>



                                    </div>

                                </div>

                            </div>



                            {{-- Right Column: Pricing & Identification --}}

                            <div class="col-lg-7 col-md-12">

                                

                                {{-- Hidden inputs to preserve backend and script compatibility (Taxation Settings card removed) --}}
                                <input type="hidden" name="general_sale_price" id="general_sale_price" value="{{ $product->sale_price_per_piece ?: $product->sale_price_per_box ?: '1.00' }}">
                                <input type="hidden" name="general_cost_price" id="general_cost_price" value="{{ $product->purchase_price_per_piece ?: '0.00' }}">
                                <input type="hidden" name="sales_tax_percent" id="sales_tax_percent" value="0">
                                <input type="hidden" name="purchase_tax_percent" id="purchase_tax_percent" value="0">
                                <span id="unitSuffixSale" class="d-none">per Units</span>
                                <span id="unitSuffixCost" class="d-none">per Units</span>

                                {{-- Card 2: Categorization & Reference --}}

                                <div class="erp-section-card">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title">

                                            <i class="fas fa-sitemap text-primary"></i> Categorization & Identity

                                        </h6>

                                    </div>

                                    <div class="erp-section-body">

                                        

                                        {{-- Category --}}

                                        <div class="form-row-item">

                                            <label class="field-label">Category <span class="text-danger ms-1">*</span></label>

                                            <div class="field-value">

                                                <div class="d-flex gap-1">

                                                    <select class="odoo-select" id="category-dropdown" name="category_id" required>

                                                        <option value="">Select category...</option>

                                                        @foreach ($categories as $cat)

                                                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>

                                                        @endforeach

                                                    </select>

                                                    <button type="button" class="btn-quick-add" data-bs-toggle="modal" data-bs-target="#categoryModal" data-toggle="modal" data-target="#categoryModal" title="Add Category">+</button>

                                                </div>

                                            </div>

                                        </div>



                                        {{-- Reference (Hidden - auto-generated) --}}

                                        <div class="form-row-item" style="display: none;">

                                            <label class="field-label">Reference</label>

                                            <div class="field-value">

                                                <input type="text" class="odoo-input" name="reference" id="reference" value="{{ $product->item_code }}" placeholder="e.g. ITEM-0001 or SKU">

                                            </div>

                                        </div>



                                        {{-- Company --}}

                                        <div class="form-row-item">

                                            <label class="field-label">Barcode</label>

                                            <div class="field-value">

                                                <input type="text" class="odoo-input font-monospace" name="barcode" id="barcode" value="{{ $product->barcode_path ?? $product->item_code }}" placeholder="Barcode">

                                            </div>

                                        </div>



                                        <div class="form-row-item">

                                            <label class="field-label">Company</label>

                                            <div class="field-value">

                                                <select class="odoo-select" name="company" id="company">

                                                    <option value="all" selected>Visible to all</option>

                                                    <option value="kent_hardware">Kent Hardware</option>

                                                </select>

                                            </div>

                                        </div>



                                    </div>

                                </div>



                            </div>



                            {{-- Bottom Row: Internal Notes Card --}}

                            <div class="col-12">

                                <div class="erp-section-card">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title">

                                            <i class="fas fa-sticky-note text-primary"></i> Internal Notes

                                        </h6>

                                        <small class="text-muted" style="font-size:12.5px;">Private staff notes</small>

                                    </div>

                                    <div class="erp-section-body">

                                        <textarea class="notes-textarea" name="internal_notes" id="internal_notes" rows="2" placeholder="This note is only for internal purposes.">{{ $product->remarks ?? '' }}</textarea>

                                    </div>

                                </div>

                            </div>



                        </div>

                    </div>



                    {{-- TAB 2: ATTRIBUTES & VARIANTS (EXACT FORM AS IN USER IMAGE) --}}

                    <div class="odoo-tab-pane" id="tab-variants">

                        

                        {{-- 1. ATTRIBUTES & VALUES CONFIGURATION TABLE (COMPACT + COLLAPSIBLE) --}}

                        <div class="erp-section-card" id="attributesConfigCard" style="overflow: visible !important;">

                            <div class="erp-section-header">

                                <h6 class="erp-section-title">

                                    <i class="fas fa-sliders-h"></i> Attributes &amp; Values Configuration

                                </h6>

                                <div class="d-flex align-items-center" style="gap: 6px;">

                                    <span class="badge" style="background: #ffffff; color: #0a192b; border: 1.5px solid #3f5c80; font-size: 11px; font-weight: 800; padding: 2px 7px;" id="matrixVariantCountBadge">0 Variants</span>

                                    <button type="button" class="odoo-action-btn" id="toggleAttrConfigBtn" title="Collapse/Expand Attributes Config to maximize matrix">

                                        <i class="fas fa-chevron-up" id="toggleAttrConfigIcon"></i> <span id="toggleAttrConfigText">Hide Config</span>

                                    </button>

                                </div>

                            </div>

                            <div class="erp-section-body p-0" id="attrConfigBody" style="overflow: visible !important;">

                                <div style="overflow: visible !important; width: 100%;">

                                    <table class="attr-table" id="attributesConfigTable" style="overflow: visible !important;">

                                        <thead>

                                            <tr>

                                                <th style="width: 28px;" class="text-center"></th>

                                                <th style="width: 210px;">Attribute</th>

                                                <th>Values</th>

                                                <th style="width: 150px;" class="text-end pe-2">Actions</th>

                                            </tr>

                                        </thead>

                                        <tbody id="attributesConfigBody">

                                            {{-- Attribute rows injected dynamically via JS --}}

                                        </tbody>

                                    </table>

                                </div>

                                <div class="py-1 px-2 border-top bg-light d-flex align-items-center justify-content-between">

                                    <button type="button" class="add-line-btn" id="addAttributeLineBtn">

                                        <i class="fas fa-plus-circle"></i> Add a line

                                    </button>

                                    <small style="font-size:11px; color: #334155;">Type value and press <b>Enter</b> or <b>comma</b> to add tags</small>

                                </div>

                            </div>

                        </div>



                    </div>

                    <div class="odoo-tab-pane" id="tab-variants-matrix">
                        <div class="d-md-none d-flex align-items-center justify-content-between px-3 py-3 text-white sticky-top shadow" style="background: radial-gradient(600px 300px at 90% 0, rgba(99,102,241,.55), transparent 70%), radial-gradient(500px 300px at 0 100%, rgba(37,99,235,.5), transparent 70%), linear-gradient(135deg, #0b1533, #14235a); z-index: 10;">
                            <button type="button" class="btn btn-sm text-white p-0 d-flex align-items-center gap-2 fw-semibold" onclick="document.querySelector('.odoo-tab-link[data-tab=\'tab-variants\']')?.click();">
                                <i class="fas fa-arrow-left"></i> <span>Variants Matrix</span>
                            </button>
                            <button type="button" class="btn btn-sm btn-light fw-bold px-3 py-1" style="font-size: 12px; border-radius: 6px;" onclick="document.querySelector('.odoo-tab-link[data-tab=\'tab-variants\']')?.click();">
                                Done
                            </button>
                        </div>

                        {{-- 2. GENERATED VARIANTS MATRIX (MAXIMIZED OPENING STOCK MATRIX) --}}

                        <div class="erp-section-card" id="generatedVariantsCard">

                            <div class="erp-section-header">

                                <h6 class="erp-section-title">

                                    <i class="fas fa-layer-group"></i> Generated Variants Matrix &amp; Pricing

                                </h6>

                                <div class="d-flex align-items-center flex-wrap matrix-header-actions" style="gap: 5px;">

                                    <button type="button" class="odoo-action-btn" id="toggleMatrixBtn">

                                        <i class="fas fa-eye"></i> <span id="toggleMatrixText">Hide Matrix</span>

                                    </button>

                                    <button type="button" class="odoo-action-btn" id="customizeVariantColumnsBtn" data-toggle="modal" data-target="#customizeVariantsModal" data-bs-toggle="modal" data-bs-target="#customizeVariantsModal" onclick="showCustomizeVariantsModal()" title="Customize Columns (or right-click table header)">

                                        <i class="fas fa-columns"></i> Customize Columns

                                    </button>

                                    <a href="{{ route('opening_stock.index') }}" target="_blank" class="qb-btn-blue" title="Open Opening Stock & Pricing Page">

                                        <i class="fas fa-cubes-stacked"></i> Opening Stock

                                    </a>

                                    <button type="button" class="qb-btn-green" id="enableVariantsBtn">

                                        <i class="fas fa-plus"></i> Add Custom Row

                                    </button>

                                </div>

                            </div>



                            <div class="erp-section-body" id="matrixBodyContainer">

                                <div id="variantsContainer">

                                    <div class="mobile-matrix-scroll-hint">
                                        <span><i class="fas fa-arrows-alt-h me-1"></i> Swipe horizontally to edit all columns</span>
                                        <span class="badge bg-primary text-white">Scrollable</span>
                                    </div>

                                    <div class="table-responsive">

                                        <table class="table table-sm align-middle mb-0" id="variantsTable">

                                            <thead>

                                                <tr>

                                                    <th style="width: 32px;" class="text-center col-select" data-col-key="col-select"><input type="checkbox" class="form-check-input" id="selectAllVariantsCheck" title="Select All"></th>

                                                    <th style="width: 105px;" class="col-serial text-center" data-col-key="col-serial">Serial No</th>

                                                    <th style="width: 108px;" class="col-ref" data-col-key="col-ref">Internal Ref</th>

                                                    <th style="width: 100px;" class="col-item-number text-center" data-col-key="col-item-number">Item #</th>

                                                    <th style="min-width: 96px;" class="col-name" data-col-key="col-name">Product Name</th>

                                                    <th style="min-width: 155px;" class="col-sales-desc" data-col-key="col-sales-desc">

                                                        <div class="d-flex align-items-center justify-content-between" style="gap: 4px;">

                                                            <span>Sale Description</span>

                                                            <label class="d-inline-flex align-items-center mb-0 fw-bold text-nowrap" style="gap: 3px; cursor: pointer; font-size: 10px;" title="Sync Sale Description across all variant rows">
                                                                <input type="checkbox" class="form-check-input m-0" id="syncSaleDescriptionAcrossVariants" checked>
                                                                <span>All</span>
                                                            </label>

                                                        </div>

                                                    </th>

                                                    <th style="min-width: 125px;" class="col-attrs" data-col-key="col-attrs">Attributes</th>

                                                    <th style="width: 78px;" class="text-center col-image" data-col-key="col-image">Image</th>

                                                    <th style="min-width: 144px; width: 144px;" class="col-storage-type" data-col-key="col-storage-type">

                                                        <div class="d-flex align-items-center justify-content-between" style="gap: 4px;">

                                                            <span>Location Type</span>

                                                            <button type="button" class="btn btn-xs btn-link p-0 text-decoration-none fw-bold" onclick="window.applyFirstRowStorageTypeToAll()" title="Copy Row 1 Location Type to all rows">

                                                                <i class="fas fa-copy"></i> All

                                                            </button>

                                                        </div>

                                                    </th>

                                                    <th style="min-width: 118px; width: 118px;" class="col-location" data-col-key="col-location">

                                                        <div class="d-flex align-items-center justify-content-between" style="gap: 4px;">

                                                            <span>Rack / Shelf</span>

                                                            <button type="button" class="btn btn-xs btn-link p-0 text-decoration-none fw-bold" onclick="window.applyFirstRowLocationToAll()" title="Copy Row 1 Rack/Shelf to all rows">

                                                                <i class="fas fa-copy"></i> All

                                                            </button>

                                                        </div>

                                                    </th>

                                                    <th style="width: 72px;" class="text-center col-stock" data-col-key="col-stock">On Hand</th>

                                                    <th style="width: 74px;" class="text-center conv-col col-conv" id="convFactorHeader" data-col-key="col-conv">Pcs / Box</th>

                                                    <th style="width: 78px;" class="col-sale" data-col-key="col-sale">Sky Price</th>

                                                    <th style="width: 72px;" class="col-sky-pcode" data-col-key="col-sky-pcode">Sky P-Code</th>

                                                    <th style="width: 78px;" class="col-cost" data-col-key="col-cost">Cost</th>

                                                    <th style="width: 78px;" class="col-wholesale" data-col-key="col-wholesale">Rot Price</th>

                                                    <th style="width: 72px;" class="col-rot-pcode" data-col-key="col-rot-pcode">Rot P-Code</th>

                                                    <th style="width: 92px;" class="col-barcode" data-col-key="col-barcode">Barcode</th>

                                                    <th style="width: 46px;" class="text-center col-action" data-col-key="col-action" title="Customize Columns (or right-click any row)">Act <i class="fas fa-sliders-h ms-1" style="font-size: 10px; cursor: pointer; color: #18385e;" onclick="showCustomizeVariantsModal()" title="Customize Columns"></i></th>

                                                </tr>

                                            </thead>

                                            <tbody id="variantsBody">

                                                {{-- JS Injected Rows --}}

                                            </tbody>

                                        </table>

                                    </div>

                                </div>



                                {{-- Mobile Accordion Cards View --}}

                                <div id="mobileVariantsContainer" style="display: none;">

                                    <div id="mobileVariantsBody" class="d-flex flex-column gap-2 mb-2"></div>

                                    <button type="button" class="btn btn-sm btn-outline-primary w-100 py-1" onclick="mobileAddVariant()">

                                        <i class="fas fa-plus me-1"></i> Add Variant

                                    </button>

                                </div>

                            </div>

                        </div>



                    </div>



                    {{-- TAB 3: SALES --}}

                    <div class="odoo-tab-pane" id="tab-sales">

                        <div class="row g-2">

                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-shopping-cart text-primary"></i> E-Commerce & Online Store</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="form-check form-switch mb-2">

                                            <input class="form-check-input" type="checkbox" name="is_web_visible" id="is_web_visible" value="1" checked>

                                            <label class="form-check-label fw-semibold" for="is_web_visible">Visible in Online Store</label>

                                        </div>



                                        <div class="form-check form-switch mb-2">

                                            <input class="form-check-input" type="checkbox" name="show_on_homepage" id="show_on_homepage" value="1">

                                            <label class="form-check-label fw-semibold" for="show_on_homepage">Show on Homepage</label>

                                        </div>



                                        <div class="form-check form-switch mb-2">

                                            <input class="form-check-input" type="checkbox" name="auto_hide_out_of_stock" id="auto_hide_out_of_stock" value="1">

                                            <label class="form-check-label fw-semibold" for="auto_hide_out_of_stock">Auto Hide When Out of Stock</label>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Website Sale Price</label>

                                            <div class="input-group input-group-sm">

                                                <span class="input-group-text">Rs.</span>

                                                <input type="number" step="any" class="form-control form-control-sm" name="web_sale_price" id="web_sale_price" placeholder="Leave empty to use standard price">

                                            </div>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Website Gallery Images</label>

                                            <input type="file" class="form-control form-control-sm" name="web_images[]" multiple accept="image/*">

                                            <small class="text-muted" style="font-size:11px;">You can select multiple photos</small>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-search text-primary"></i> SEO & Quotation Notes</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Meta Title</label>

                                            <input type="text" class="form-control form-control-sm" name="meta_title" placeholder="SEO title">

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Meta Description</label>

                                            <textarea class="form-control form-control-sm" name="meta_description" rows="2" placeholder="Brief SEO description..."></textarea>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Sales Description (Quote / Invoice)</label>

                                            <textarea class="form-control form-control-sm" name="sales_description" rows="2" placeholder="Note shown on invoices."></textarea>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- TAB 4: PRICES --}}

                    <div class="odoo-tab-pane" id="tab-prices">

                        <div class="row g-2">

                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-tags text-primary"></i> Price Tiers & Discounts</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Wholesale Price</label>

                                            <div class="input-group input-group-sm">

                                                <span class="input-group-text">Rs.</span>

                                                <input type="number" step="any" class="form-control form-control-sm" name="wholesale_price" id="wholesale_price" value="{{ $product->wholesale_price ?? '0.00' }}" placeholder="0.00">

                                            </div>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Sale Discount (%)</label>

                                            <div class="input-group input-group-sm">

                                                <input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm" name="sale_discount_percent" id="sale_discount_percent" value="{{ $product->sale_discount_percent ?? '0.00' }}" placeholder="0.00">

                                                <span class="input-group-text">%</span>

                                            </div>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Purchase Discount (%)</label>

                                            <div class="input-group input-group-sm">

                                                <input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm" name="purchase_discount_percent" id="purchase_discount_percent" value="{{ $product->purchase_discount_percent ?? '0.00' }}" placeholder="0.00">

                                                <span class="input-group-text">%</span>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-ruler-combined text-primary"></i> Tile / Area Pricing (M² Mode)</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <p class="text-muted mb-2" style="font-size:11.5px;">Configure length and width for m² items:</p>



                                        <div class="row g-2 mb-2">

                                            <div class="col-6">

                                                <label class="form-label fw-semibold text-muted" style="font-size:12px;">Height (cm)</label>

                                                <input type="number" step="any" class="form-control form-control-sm" name="height_display" id="height_display" value="{{ $product->height ?? '' }}" placeholder="e.g. 60">

                                            </div>

                                            <div class="col-6">

                                                <label class="form-label fw-semibold text-muted" style="font-size:12px;">Width (cm)</label>

                                                <input type="number" step="any" class="form-control form-control-sm" name="width_display" id="width_display" value="{{ $product->width ?? '' }}" placeholder="e.g. 60">

                                            </div>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Price per M²</label>

                                            <div class="input-group input-group-sm">

                                                <span class="input-group-text">Rs.</span>

                                                <input type="number" step="any" class="form-control form-control-sm" name="price_per_m2_display" id="price_per_m2_display" value="{{ $product->price_per_m2 ?? '' }}" placeholder="0.00">

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- TAB 5: PURCHASE --}}

                    <div class="odoo-tab-pane" id="tab-purchase">

                        <div class="row g-2">

                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-truck text-primary"></i> Vendor & Supply Chain</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Preferred Vendor</label>

                                            <input type="text" class="form-control form-control-sm" name="vendor_name" placeholder="Supplier name">

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Vendor Lead Time (Days)</label>

                                            <input type="number" class="form-control form-control-sm" name="lead_time_days" placeholder="e.g. 7" value="7">

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-file-invoice text-primary"></i> Purchase Description</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Purchase Order Notes</label>

                                            <textarea class="form-control form-control-sm" name="purchase_description" rows="3" placeholder="Notes shown on vendor purchase orders."></textarea>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- TAB 6: INVENTORY --}}

                    <div class="odoo-tab-pane" id="tab-inventory">

                        <div class="row g-2">

                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-warehouse text-primary"></i> Warehouse & Unit Configuration</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Primary Unit / Mode</label>

                                            <select class="odoo-select fw-bold" name="size_mode" id="unit-dropdown">

                                                <option value="by_pieces" {{ $product->size_mode === 'by_pieces' ? 'selected' : '' }}>Pcs (Pieces)</option>

                                                <option value="by_cartons" {{ $product->size_mode === 'by_cartons' ? 'selected' : '' }}>Carton</option>

                                                <option value="by_meter" {{ $product->size_mode === 'by_meter' ? 'selected' : '' }}>Meter</option>

                                                <option value="by_feet" {{ $product->size_mode === 'by_feet' ? 'selected' : '' }}>Ft (Feet)</option>

                                                <option value="by_kg" {{ $product->size_mode === 'by_kg' ? 'selected' : '' }}>Kg</option>

                                                <option value="by_gm" {{ $product->size_mode === 'by_gm' ? 'selected' : '' }}>Gm</option>

                                                <option value="by_ton" {{ $product->size_mode === 'by_ton' ? 'selected' : '' }}>Ton</option>

                                                <option value="by_size" {{ $product->size_mode === 'by_size' ? 'selected' : '' }}>By Size (m² Tiles)</option>

                                            </select>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Target Warehouse</label>

                                            <select class="odoo-select" name="warehouse_id" id="warehouse_id">

                                                @if(isset($warehouses) && count($warehouses) > 0)

                                                    @foreach($warehouses as $wh)

                                                        <option value="{{ $wh->id }}">{{ $wh->warehouse_name }}</option>

                                                    @endforeach

                                                @else

                                                    <option value="">Main Warehouse</option>

                                                @endif

                                            </select>

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted d-flex justify-content-between align-items-center" style="font-size:12px;">

                                                <span><i class="fas fa-layer-group text-primary me-1"></i> Default Rack / Shelf Location</span>

                                                <a href="{{ route('storage_locations.index') }}" target="_blank" class="text-primary text-decoration-none fw-bold" style="font-size:11px;">

                                                    <i class="fas fa-external-link-alt mr-1"></i> Racks & Shelves

                                                </a>

                                            </label>

                                            <div class="input-group input-group-sm mb-1">

                                                <span class="input-group-text bg-white text-muted"><i class="fas fa-map-marker-alt"></i></span>

                                                <input type="text" 

                                                       class="form-control" 

                                                       name="remarks" 

                                                       id="remarks" 

                                                       list="storageLocationsDatalist"

                                                       value="{{ $product->remarks ?? '' }}"

                                                       placeholder="e.g. Rack A-1 or Shelf 2"

                                                       title="Specify default rack or shelf location">

                                                <button type="button" class="btn btn-outline-primary btn-sm" id="btnApplyLocationToAllVariants" title="Apply this location to all matrix variants">

                                                    <i class="fas fa-check-double me-1"></i> Apply to All

                                                </button>

                                                <button type="button" class="btn btn-primary btn-sm" id="btnOpenVariantLocationsModal"

                                                    data-toggle="modal" data-target="#variantLocationsModal"

                                                    data-bs-toggle="modal" data-bs-target="#variantLocationsModal"

                                                    onclick="openVariantLocationsModal()" title="Manage locations for each variant">

                                                    <i class="fas fa-tasks me-1"></i> Variant Locations

                                                </button>

                                            </div>

                                            <small class="text-muted" style="font-size:11px;">

                                                Select a Warehouse rack or Shop shelf. Use "Apply to All" to set for all variants, or use "Variant Locations" to assign each variant individually.

                                            </small>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-bell text-primary"></i> Reordering Rules & Stock Alerts</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Minimum Stock Alert (Pieces/Units)</label>

                                            <input type="number" class="form-control form-control-sm" name="alert_quantity" id="alert_quantity" value="{{ $product->alert_quantity ?? 0 }}" placeholder="0">

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Minimum Stock Alert (Cartons)</label>

                                            <input type="number" class="form-control form-control-sm" name="alert_carton_quantity" id="alert_carton_quantity" value="{{ $product->alert_carton_quantity ?? 0 }}" placeholder="0">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- TAB 7: ACCOUNTING --}}

                    <div class="odoo-tab-pane" id="tab-accounting">

                        <div class="row g-2">

                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-book text-primary"></i> General Ledger Accounts</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Income Account (Sales)</label>

                                            <input type="text" class="form-control form-control-sm" name="income_account" placeholder="Default: 4000 Sales Revenue" readonly style="background:#f8fafc;">

                                        </div>



                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Expense Account (COGS)</label>

                                            <input type="text" class="form-control form-control-sm" name="expense_account" placeholder="Default: 5000 Cost of Goods Sold" readonly style="background:#f8fafc;">

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="erp-section-card h-100">

                                    <div class="erp-section-header">

                                        <h6 class="erp-section-title"><i class="fas fa-calculator text-primary"></i> Valuation Accounts</h6>

                                    </div>

                                    <div class="erp-section-body">

                                        <div class="mb-2">

                                            <label class="form-label fw-semibold text-muted" style="font-size:12px;">Price Difference Account</label>

                                            <input type="text" class="form-control form-control-sm" name="price_diff_account" placeholder="Default: 5100 Price Variance" readonly style="background:#f8fafc;">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                </div>{{-- end .odoo-tabs-content-wrap --}}



            </div>{{-- end .odoo-tabs-container --}}



            {{-- DESKTOP ACTION BAR (Opening Stock Slim Footer) --}}

            <div class="d-flex justify-content-between align-items-center desktop-action-bar">

                <span style="font-size: 11.5px; font-weight: 700; color: #0a192b;"><i class="fas fa-info-circle me-1" style="color: #18385e;"></i>Right-click matrix header to customize columns or click Hide Config to maximize matrix rows</span>

                <div class="d-flex align-items-center" style="gap: 6px;">

                    <a href="{{ route('product') }}" class="btn-cancel-odoo">Cancel</a>

                    <button type="submit" id="desktopSubmitBtn" class="btn-primary-odoo">

                        <i class="fas fa-check-circle"></i> UPDATE PRODUCT

                    </button>

                </div>

            </div>



            {{-- HIDDEN FORM CONTROLS FOR STRICT BACKEND COMPATIBILITY --}}

            <div style="display:none !important;">

                <input type="number" name="height" id="height" step="0.01" value="{{ $product->height ?? 0 }}">

                <input type="number" name="width" id="width" step="0.01" value="{{ $product->width ?? 0 }}">

                <input type="number" name="price_per_m2" id="price_per_m2" step="0.01" value="{{ $product->price_per_m2 ?? 0 }}">

                <input type="number" name="purchase_price_per_m2" id="purchase_price_per_m2" step="0.01" value="{{ $product->purchase_price_per_m2 ?? 0 }}">



                <input type="number" name="piece_quantity" id="piece_quantity" value="{{ $product->piece_quantity ?? 0 }}">

                <input type="number" name="pieces_per_box" id="pieces_per_box" value="{{ $product->pieces_per_box ?? 1 }}">

                <input type="number" name="boxes_quantity" id="boxes_quantity" value="{{ $product->boxes_quantity ?? 0 }}">

                <input type="number" name="loose_pieces" id="loose_pieces" value="{{ $product->loose_pieces ?? 0 }}">

                <input type="number" name="sale_price_per_box" id="sale_price_per_box" step="0.01" value="{{ $product->sale_price_per_piece ?: $product->sale_price_per_box }}">

                <input type="number" name="weight_per_piece" id="weight_per_piece" step="0.0001" value="{{ $product->weight_per_piece ?? 0 }}">

                <input type="number" name="purchase_price_per_piece" id="purchase_price_per_piece" step="0.01" value="{{ $product->purchase_price_per_piece ?? 0 }}">

                <input type="hidden" name="p_code" id="p_code" value="{{ $product->p_code }}">

                <input type="hidden" name="sky_p_code" id="sky_p_code" value="{{ $product->p_code }}">

                <input type="hidden" name="rot_p_code" id="rot_p_code" value="{{ $product->rot_p_code }}">

            </div>



        </form>



        {{-- Category Quick Add Modal --}}

        <div id="categoryModal" class="modal fade" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-sm">

                <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md);">

                    <form action="{{ route('store.category') }}" method="POST">

                        @csrf

                        <div class="modal-header border-0 pb-0">

                            <h6 class="modal-title fw-bold" style="font-size:13px;">New Category</h6>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>

                        </div>

                        <div class="modal-body">

                            <input type="hidden" name="page" value="product_page">

                            <div class="mb-2">

                                <label class="form-label fw-bold" style="font-size:12px;">Category Name</label>

                                <input type="text" name="name" class="form-control form-control-sm" required placeholder="e.g. Ceramics">

                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Create Category</button>

                        </div>

                    </form>

                </div>

            </div>

        </div>



        {{-- Subcategory Quick Add Modal --}}

        <div id="subcategoryModal" class="modal fade" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-sm">

                <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md);">

                    <form action="{{ route('store.subcategory') }}" method="POST">

                        @csrf

                        <div class="modal-header border-0 pb-0">

                            <h6 class="modal-title fw-bold" style="font-size:13px;">New Subcategory</h6>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>

                        </div>

                        <div class="modal-body">

                            <input type="hidden" name="page" value="product_page">

                            <div class="mb-2">

                                <label class="form-label fw-bold" style="font-size:12px;">Parent Category</label>

                                <select name="category_id" class="form-select form-select-sm">

                                    @foreach ($categories as $c)

                                        <option value="{{ $c->id }}">{{ $c->name }}</option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="mb-2">

                                <label class="form-label fw-bold" style="font-size:12px;">Name</label>

                                <input type="text" name="name" class="form-control form-control-sm" required placeholder="e.g. Floor Tiles">

                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Create Subcategory</button>

                        </div>

                    </form>

                </div>

            </div>

        </div>



        {{-- Brand Quick Add Modal --}}

        <div id="brandModal" class="modal fade" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-sm">

                <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md);">

                    <form action="{{ route('store.Brand') }}" method="POST">

                        @csrf

                        <div class="modal-header border-0 pb-0">

                            <h6 class="modal-title fw-bold" style="font-size:13px;">New Brand</h6>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>

                        </div>

                        <div class="modal-body">

                            <input type="hidden" name="page" value="product_page">

                            <div class="mb-2">

                                <label class="form-label fw-bold" style="font-size:12px;">Brand Name</label>

                                <input type="text" name="name" class="form-control form-control-sm" required placeholder="e.g. Master">

                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Create Brand</button>

                        </div>

                    </form>

                </div>

            </div>

        </div>



        {{-- Unit Quick Add Modal --}}

        <div id="unitModal" class="modal fade" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-sm">

                <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md);">

                    <form id="quickAddUnitForm" action="{{ route('store.Unit') }}" method="POST">

                        @csrf

                        <div class="modal-header border-0 pb-0">

                            <h6 class="modal-title fw-bold" style="font-size:13px;">New Unit of Measure</h6>

                            <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="opacity:0.8; font-size:22px; border:none; background:transparent; cursor:pointer;"><span aria-hidden="true">&times;</span></button>

                        </div>

                        <div class="modal-body">

                            <input type="hidden" name="page" value="product_page">

                            <div class="mb-2">

                                <label class="form-label fw-bold" style="font-size:12px;">Unit Name</label>

                                <input type="text" name="name" id="modalUnitNameInput" class="form-control form-control-sm" required placeholder="e.g. Set, Bundle, Carton">

                            </div>

                            <button type="submit" id="btnSubmitQuickUnit" class="btn btn-primary btn-sm w-100 rounded-pill">Create Unit</button>

                        </div>

                    </form>

                </div>

            </div>

        </div>



        {{-- QuickBooks Desktop Point of Sale Unit of Measure (UOM) Modal --}}

        @include('admin_panel.product.partials.quickbooks_uom_modal')



        {{-- Standard Packaging Quick Add Modal --}}

        <div id="packageTypeModal" class="modal fade" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-sm">

                <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md);">

                    <form id="quickAddPackageTypeForm" action="{{ route('store.package_type') }}" method="POST">

                        @csrf

                        <div class="modal-header border-0 pb-0">

                            <h6 class="modal-title fw-bold" style="font-size:13px;">New Standard Packaging</h6>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>

                        </div>

                        <div class="modal-body">

                            <div class="mb-2">

                                <label class="form-label fw-bold" style="font-size:12px;">Packaging Name</label>

                                <input type="text" name="name" id="modalPkgNameInput" class="form-control form-control-sm" required placeholder="e.g. Carton of 100">

                            </div>

                            <div class="mb-2">

                                <label class="form-label fw-bold" style="font-size:12px;">Pieces Per Pack / Box</label>

                                <input type="number" name="pieces_per_box" id="modalPkgPiecesInput" class="form-control form-control-sm" required min="1" value="1" placeholder="e.g. 100">

                            </div>

                            <button type="submit" id="btnSubmitQuickPkg" class="btn btn-primary btn-sm w-100 rounded-pill">Save Standard Packing</button>

                        </div>

                    </form>

                </div>

            </div>

        </div>



        {{-- Quick Add Rack / Shelf Modal --}}

        <div id="quickAddStorageLocationModal" class="modal fade" tabindex="-1" aria-hidden="true" style="z-index: 1060;">

            <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 400px;">

                <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md);">

                    <form id="quickAddStorageLocationForm" action="{{ route('storage_locations.store') }}" method="POST">

                        @csrf

                        <div class="modal-header border-0 pb-0">

                            <h6 class="modal-title fw-bold" id="quickLocModalTitle" style="font-size:13.5px;">

                                <i class="fas fa-cubes text-primary me-1"></i> <span id="quickLocModalTitleText">Create Storage Location</span>

                            </h6>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>

                        </div>

                        <div class="modal-body pt-2">

                            {{-- Type Switcher Pills --}}

                            <div class="mb-2.5">

                                <label class="form-label fw-bold text-muted small mb-1" style="font-size: 11px;">LOCATION TYPE</label>

                                <div class="btn-group btn-group-sm w-100" role="group">

                                    <input type="radio" class="btn-check" name="type" id="quickLocTypeRack" value="warehouse_rack" checked autocomplete="off">

                                    <label class="btn btn-outline-primary py-1.5 fw-bold" for="quickLocTypeRack" style="font-size: 11px; cursor: pointer;">

                                        <i class="fas fa-warehouse me-1"></i> Warehouse Rack

                                    </label>



                                    <input type="radio" class="btn-check" name="type" id="quickLocTypeShelf" value="shop_shelf" autocomplete="off">

                                    <label class="btn btn-outline-primary py-1.5 fw-bold" for="quickLocTypeShelf" style="font-size: 11px; cursor: pointer;">

                                        <i class="fas fa-store me-1"></i> Shop Shelf

                                    </label>

                                </div>

                            </div>



                            {{-- Warehouse Selector (Visible when warehouse_rack) --}}

                            <div class="mb-2" id="quickLocWarehouseGroup">

                                <label class="form-label fw-bold" style="font-size:11.5px;">Warehouse <span class="text-danger">*</span></label>

                                <select name="warehouse_id" id="quickLocWarehouseSelect" class="form-select form-select-sm" style="font-size: 12px;">

                                    @if(isset($warehouses))

                                        @foreach($warehouses as $wh)

                                            <option value="{{ $wh->id }}">{{ $wh->warehouse_name }}</option>

                                        @endforeach

                                    @endif

                                </select>

                            </div>



                            {{-- Branch / Shop Selector (Visible when shop_shelf) --}}

                            <div class="mb-2" id="quickLocBranchGroup" style="display: none;">

                                <label class="form-label fw-bold" style="font-size:11.5px;">Shop / Branch <span class="text-danger">*</span></label>

                                <select name="branch_id" id="quickLocBranchSelect" class="form-select form-select-sm" style="font-size: 12px;">

                                    @if(isset($branches))

                                        @foreach($branches as $br)

                                            <option value="{{ $br->id }}">{{ $br->name }}</option>

                                        @endforeach

                                    @else

                                        @php $brList = \App\Models\Branch::all(); @endphp

                                        @foreach($brList as $br)

                                            <option value="{{ $br->id }}">{{ $br->name }}</option>

                                        @endforeach

                                    @endif

                                </select>

                            </div>



                            {{-- Location Name --}}

                            <div class="mb-2">

                                <label class="form-label fw-bold" id="quickLocNameLabel" style="font-size:11.5px;">Rack Name <span class="text-danger">*</span></label>

                                <input type="text" name="name" id="quickLocNameInput" class="form-control form-control-sm" required placeholder="e.g. Rack A-1">

                                <div class="invalid-feedback" id="quickLocNameError" style="font-size: 11px;"></div>

                            </div>



                            {{-- Location Code (Optional) --}}

                            <div class="mb-2">

                                <label class="form-label text-muted fw-semibold" style="font-size:11px;">Code / Reference (Optional)</label>

                                <input type="text" name="code" id="quickLocCodeInput" class="form-control form-control-sm" placeholder="e.g. RA-01">

                            </div>



                            {{-- Zone or Aisle (Optional) --}}

                            <div class="mb-3">

                                <label class="form-label text-muted fw-semibold" style="font-size:11px;">Zone / Aisle (Optional)</label>

                                <input type="text" name="zone_or_aisle" id="quickLocZoneInput" class="form-control form-control-sm" placeholder="e.g. Aisle 3, Row B">

                            </div>



                            <button type="submit" id="btnSubmitQuickStorageLoc" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold">

                                <i class="fas fa-check me-1"></i> Save & Select

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>



        @include('admin_panel.partials.variant_image_lightbox')

        {{-- QuickBooks POS Style: Customize Variant Columns Modal --}}

        <div id="customizeVariantsModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 1055;">

            <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;" role="document">

                <div class="modal-content border-0 shadow-lg" style="border-radius: var(--radius-md); overflow: hidden;">

                    <div class="modal-header py-2.5 px-3 bg-light border-bottom d-flex align-items-center justify-content-between">

                        <div class="d-flex align-items-center gap-2">

                            <i class="fas fa-columns text-primary fs-6"></i>

                            <div>

                                <h6 class="modal-title fw-bold mb-0 text-dark" style="font-size: 14px;">Customize Table Columns</h6>

                                <span class="text-muted" style="font-size: 11px;">Show or hide columns in the Variants Matrix</span>

                            </div>

                        </div>

                        <button type="button" class="close text-secondary qb-var-modal-close" onclick="hideCustomizeVariantsModal()" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="font-size:24px;border:none;background:transparent;line-height:1;cursor:pointer;padding:0 4px;">

                            <span aria-hidden="true">&times;</span>

                        </button>

                    </div>

                    <div class="modal-body p-3">

                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">

                            <span class="fw-semibold text-secondary" style="font-size: 12px;">Available Columns:</span>

                            <div class="btn-group btn-group-sm">

                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;" id="varColSelectAll">Select All</button>

                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 11px;" id="varColResetDefault">Reset Default</button>

                            </div>

                        </div>

                        <div class="row g-2" id="variantColumnsChecklist">

                            @php

                                $matrixCols = [

                                    ['key' => 'col-serial',     'label' => 'Serial No'],

                                    ['key' => 'col-ref',        'label' => 'Internal Ref'],

                                    ['key' => 'col-item-number', 'label' => 'Item #'],

                                    ['key' => 'col-name',       'label' => 'Product Name'],

                                    ['key' => 'col-sales-desc', 'label' => 'Sale Description'],

                                    ['key' => 'col-attrs',      'label' => 'Attributes'],

                                    ['key' => 'col-image',      'label' => 'Image'],

                                    ['key' => 'col-storage-type', 'label' => 'Location Type'],

                                    ['key' => 'col-location',   'label' => 'Rack / Shelf'],

                                    ['key' => 'col-stock',      'label' => 'On Hand (Stock)'],

                                    ['key' => 'col-conv',       'label' => 'Pcs / Carton'],

                                    ['key' => 'col-sale',       'label' => 'Sky Price'],

                                    ['key' => 'col-sky-pcode',  'label' => 'Sky P-Code'],

                                    ['key' => 'col-cost',       'label' => 'Cost (Purch)'],

                                    ['key' => 'col-wholesale',  'label' => 'Rot Price.'],

                                    ['key' => 'col-rot-pcode',  'label' => 'Rot P-Code'],

                                    ['key' => 'col-barcode',    'label' => 'Barcode'],

                                    ['key' => 'col-action',     'label' => 'Action'],

                                ];

                            @endphp

                            @foreach($matrixCols as $mc)

                                <div class="col-6 col-sm-6">

                                    <div class="col-toggle-card is-active" data-col="{{ $mc['key'] }}" id="card_var_{{ $mc['key'] }}" onclick="toggleVariantColumnCard('{{ $mc['key'] }}')">

                                        <input type="checkbox" id="chk_var_{{ $mc['key'] }}" data-col="{{ $mc['key'] }}" class="var-col-chk d-none" checked>

                                        <span class="col-toggle-checkbox">

                                            <i class="fas fa-check"></i>

                                        </span>

                                        <span class="col-toggle-label">

                                            {{ $mc['label'] }}

                                        </span>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <div class="modal-footer py-2 px-3 bg-light border-top d-flex justify-content-between align-items-center">

                        <span class="text-muted fst-italic" style="font-size: 11px;"><i class="fas fa-info-circle me-1 text-primary"></i> Right-click table rows or header anytime to open</span>

                        <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill qb-var-modal-close" onclick="applyAndCloseCustomizeModal()" data-dismiss="modal" data-bs-dismiss="modal">Apply &amp; Close</button>

                    </div>

                </div>

            </div>

        </div>



        {{-- Global Datalist for Storage Locations (Warehouse Racks & Shop Shelves) --}}

        <datalist id="storageLocationsDatalist">

            @if(isset($storageLocations) && count($storageLocations) > 0)

                @foreach($storageLocations as $sl)

                    <option value="{{ $sl->name }}{{ $sl->code ? ' ('.$sl->code.')' : '' }}">{{ $sl->full_display_name }}</option>

                @endforeach

            @endif

        </datalist>



        {{-- Modal: Manage Variant Locations (Bulk and Per-Variant Assignment) --}}

        <div id="variantLocationsModal" class="modal fade" tabindex="-1" aria-hidden="true" style="z-index: 1055;">

            <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 850px;">

                <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">

                    <div class="modal-header bg-dark text-white py-3 px-4 d-flex align-items-center justify-content-between">

                        <div class="d-flex align-items-center gap-2">

                            <i class="fas fa-layer-group text-primary fs-5"></i>

                            <div>

                                <h6 class="modal-title font-weight-bold mb-0 text-white" style="font-size: 15px;">Manage Variant Locations (Racks &amp; Shelves)</h6>

                                <small class="text-light opacity-75" style="font-size: 11px;">Assign specific warehouse racks or shop shelves to individual variants</small>

                            </div>

                        </div>

                        <button type="button" class="btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="background: transparent; border: none; color: white; font-size: 18px; cursor: pointer;" onclick="hideVariantLocationsModal()">

                            <i class="fas fa-times"></i>

                        </button>

                    </div>



                    <div class="modal-body p-3 bg-light">

                        <!-- Quick Bulk Assign Bar -->

                        <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">

                            <div class="card-body p-3">

                                <label class="fw-bold text-dark mb-1" style="font-size: 12px;">

                                    <i class="fas fa-magic text-primary me-1"></i> Quick Bulk Assign Location

                                </label>

                                <div class="input-group input-group-sm">

                                    <span class="input-group-text bg-white"><i class="fas fa-map-marker-alt text-muted"></i></span>

                                    <input type="text" id="modalBulkLocationInput" class="form-control" list="storageLocationsDatalist" placeholder="Select or type Rack / Shelf...">

                                    <button type="button" class="btn btn-outline-primary" id="btnModalApplyToSelected" title="Assign to checked variants">

                                        <i class="fas fa-check-square me-1"></i> Apply to Selected

                                    </button>

                                    <button type="button" class="btn btn-primary" id="btnModalApplyToAll" title="Assign to all variants in the table">

                                        <i class="fas fa-check-double me-1"></i> Apply to ALL

                                    </button>

                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2">

                                    <small class="text-muted" style="font-size: 11px;">

                                        Tip: Select a Rack/Shelf from the list, or type a new code and click "Apply to ALL".

                                    </small>

                                    <a href="{{ route('storage_locations.index') }}" target="_blank" class="text-primary fw-bold" style="font-size: 11px;">

                                        <i class="fas fa-plus-circle me-1"></i> Create New Rack / Shelf

                                    </a>

                                </div>

                            </div>

                        </div>



                        <!-- Variants Location Table -->

                        <div class="card border-0 shadow-sm" style="border-radius: 8px;">

                            <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">

                                <table class="table table-hover table-bordered table-sm mb-0 align-middle" id="modalVariantLocationsTable">

                                    <thead class="table-light sticky-top" style="z-index: 5;">

                                        <tr>

                                            <th style="width: 35px;" class="text-center">

                                                <input type="checkbox" class="form-check-input" id="modalSelectAllLocCheck" title="Select All">

                                            </th>

                                            <th style="width: 90px;">Serial No</th>

                                            <th>Variant Details</th>

                                            <th style="min-width: 220px;">Assigned Location (Rack / Shelf)</th>

                                            <th style="width: 60px;" class="text-center">Action</th>

                                        </tr>

                                    </thead>

                                    <tbody id="modalVariantLocationsBody">

                                        <!-- Injected dynamically from matrix rows -->

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>



                    <div class="modal-footer bg-white py-2 px-3 border-top d-flex justify-content-between align-items-center">

                        <span class="text-muted" style="font-size: 11px;" id="modalLocCountSummary">0 variants listed</span>

                        <div>

                            <button type="button" class="btn btn-secondary btn-sm px-3 me-2" data-dismiss="modal" data-bs-dismiss="modal" onclick="hideVariantLocationsModal()">Cancel</button>

                            <button type="button" class="btn btn-success btn-sm px-4 fw-bold" id="btnSaveVariantLocationsModal">

                                <i class="fas fa-save me-1"></i> Save &amp; Apply Locations

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- QuickBooks POS Style: Right-click Header Context Menu --}}

        <div id="qbVariantsContextMenu" class="qb-custom-context-menu">

            <div class="qb-ctx-header">

                <i class="fas fa-sliders-h text-primary"></i>

                <span>Matrix Table Options</span>

            </div>

            <button type="button" class="qb-ctx-item text-primary" id="qbCtxCustomizeVariantsBtn">

                <i class="fas fa-columns"></i>

                <span><strong>Customize Columns...</strong></span>

            </button>

            <div class="qb-ctx-divider"></div>

            <button type="button" class="qb-ctx-item text-muted" id="qbCtxResetVariantsBtn">

                <i class="fas fa-undo"></i>

                <span>Reset to Default</span>

            </button>

        </div>



        {{-- Search: Attribute Modal (Matching Image 2 Exactly) --}}

        <div id="searchAttributeModal" class="modal fade" tabindex="-1" aria-hidden="true" style="z-index: 9999999 !important;">

            <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 820px; z-index: 10000000 !important;">

                <div class="modal-content border-0 shadow-lg" style="background: #212530 !important; border-radius: 6px; overflow: hidden; border: 1px solid #333d4e !important;">

                    {{-- Header --}}

                    <div class="modal-header py-2 px-3 border-0 d-flex align-items-center justify-content-between" style="background: #212530 !important; border-bottom: 1px solid #2e3544 !important;">

                        <h6 class="modal-title fw-bold mb-0" style="color: #ffffff !important; font-size: 15px; letter-spacing: 0.01em;">Search: Attribute</h6>

                        <button type="button" class="btn-close-attr-modal" onclick="hideSearchAttrModal()" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="background: transparent; border: none; color: #94a3b8; font-size: 17px; cursor: pointer; line-height: 1; padding: 2px 6px;">

                            <i class="fas fa-times"></i>

                        </button>

                    </div>



                    {{-- Search bar & Pagination counter (Centered search matching Image 2) --}}

                    <div class="attr-modal-subbar d-flex align-items-center justify-content-between" style="background: #252a37 !important; border-bottom: 1px solid #2e3544 !important; padding: 8px 16px;">

                        <div style="width: 140px;" class="d-none d-md-block"></div>

                        <div class="attr-modal-search-box">

                            <i class="fas fa-search position-absolute" style="left: 10px; top: 50%; transform: translateY(-50%); font-size: 11.5px; color: #94a3b8;"></i>

                            <input type="text" id="modalAttrSearchInput" class="form-control form-control-sm" placeholder="Search..." autocomplete="off">

                            <i class="fas fa-caret-down position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); font-size: 11px; color: #94a3b8;"></i>

                        </div>

                        <div class="d-flex align-items-center gap-2" style="font-size: 12.5px; min-width: 140px; justify-content: flex-end;">

                            <span id="attrPaginationInfo" style="color: #cbd5e1; font-weight: 500; font-size: 12.5px;">1-29 / 29</span>

                            <div class="btn-group btn-group-sm">

                                <button type="button" class="btn btn-sm py-0 px-2" id="attrPrevPageBtn" style="background: #171b23; border: 1px solid #333d4e; color: #94a3b8; height: 26px;"><i class="fas fa-chevron-left" style="font-size: 10px;"></i></button>

                                <button type="button" class="btn btn-sm py-0 px-2" id="attrNextPageBtn" style="background: #171b23; border: 1px solid #333d4e; color: #94a3b8; height: 26px;"><i class="fas fa-chevron-right" style="font-size: 10px;"></i></button>

                            </div>

                        </div>

                    </div>



                    {{-- Table Body (Guaranteed 100% dark background) --}}

                    <div class="modal-body p-0" style="background: #212530 !important; max-height: 440px; overflow-y: auto;">

                        <table class="attr-modal-table mb-0" style="width: 100%; border-collapse: separate; border-spacing: 0; background: #212530 !important;">

                            <thead>

                                <tr style="background: #212530 !important; position: sticky; top: 0; z-index: 10;">

                                    <th style="width: 42px; padding: 9px 14px; border-bottom: 1.5px solid #2e3544 !important; background: #212530 !important; color: #94a3b8; font-size: 12px; font-weight: 600;"></th>

                                    <th style="min-width: 200px; padding: 9px 14px; border-bottom: 1.5px solid #2e3544 !important; background: #212530 !important; color: #cbd5e1; font-size: 13px; font-weight: 600;">Attribute</th>

                                    <th style="width: 160px; padding: 9px 14px; border-bottom: 1.5px solid #2e3544 !important; background: #212530 !important; color: #cbd5e1; font-size: 13px; font-weight: 600;">Display Type</th>

                                    <th style="width: 160px; padding: 9px 14px; border-bottom: 1.5px solid #2e3544 !important; background: #212530 !important; color: #cbd5e1; font-size: 13px; font-weight: 600;">Variant Creation</th>

                                    <th style="width: 90px; padding: 9px 14px; border-bottom: 1.5px solid #2e3544 !important; background: #212530 !important; color: #cbd5e1; font-size: 13px; font-weight: 600; text-align: right;">Actions</th>

                                </tr>

                            </thead>

                            <tbody id="modalAttrTableBody" style="background: #212530 !important;">

                                {{-- Injected dynamically --}}

                            </tbody>

                        </table>

                    </div>



                    {{-- Footer with Create New & Close --}}

                    <div class="modal-footer py-2 px-3 border-0 d-flex align-items-center justify-content-between" style="background: #212530 !important; border-top: 1px solid #2e3544 !important;">

                        <div class="d-flex align-items-center gap-2">

                            <button type="button" class="btn" id="modalCreateNewAttrBtn" style="background: #714b67 !important; color: #ffffff !important; font-size: 12.5px; font-weight: 600; padding: 6px 16px; border-radius: 4px; border: none; transition: opacity 0.15s;">Create New</button>

                            <button type="button" class="btn" id="modalCloseAttrBtn" onclick="hideSearchAttrModal()" data-bs-dismiss="modal" data-dismiss="modal" style="background: #353a47 !important; color: #e2e8f0 !important; font-size: 12.5px; font-weight: 600; padding: 6px 16px; border-radius: 4px; border: none; transition: opacity 0.15s;">Close</button>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- Create Attribute Modal (Matching Image 3 Exactly) --}}

        <div id="createAttributeModal" class="modal fade" tabindex="-1" aria-hidden="true" style="z-index: 10000000 !important;">

            <div class="modal-dialog modal-dialog-centered modal-lg" id="createAttrModalDialog" style="max-width: 860px; z-index: 10000001 !important; transition: max-width 0.2s ease;">

                <div class="modal-content border-0 shadow-lg" style="background: #212530 !important; border-radius: 6px; overflow: hidden; border: 1px solid #333d4e !important;">

                    {{-- Header --}}

                    <div class="modal-header py-2 px-3 border-0 d-flex align-items-center justify-content-between" style="background: #212530 !important; border-bottom: 1px solid #2e3544 !important;">

                        <h6 class="modal-title fw-bold mb-0" id="createAttrModalTitle" style="color: #ffffff !important; font-size: 15px; letter-spacing: 0.01em;">Create Attribute</h6>

                        <div class="d-flex align-items-center gap-2">

                            <button type="button" class="btn-toggle-create-fullscreen" id="createAttrFullscreenBtn" title="Toggle Fullscreen" style="background: transparent; border: none; color: #94a3b8; font-size: 13px; cursor: pointer; padding: 2px 6px;">

                                <i class="fas fa-expand-arrows-alt"></i>

                            </button>

                            <button type="button" class="btn-close-create-modal" onclick="hideCreateAttributeModal()" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="background: transparent; border: none; color: #94a3b8; font-size: 17px; cursor: pointer; line-height: 1; padding: 2px 6px;">

                                <i class="fas fa-times"></i>

                            </button>

                        </div>

                    </div>



                    {{-- Body --}}

                    <div class="modal-body p-4" style="background: #212530 !important;">

                        {{-- Attribute Name (Large input with cyan bottom border) --}}

                        <div class="mb-4">

                            <input type="text" id="createAttrNameInput" class="create-attr-title-input" placeholder="Attribute Name" autocomplete="off">

                        </div>



                        {{-- Display Type --}}

                        <div class="row align-items-center mb-3">

                            <div class="col-sm-3" style="color: #cbd5e1; font-size: 13.5px; font-weight: 500;">

                                Display Type <span class="attr-help-q" title="The display type used in the eCommerce product page">?</span>

                            </div>

                            <div class="col-sm-4">

                                <select id="createAttrDisplayType" onchange="toggleCreateAttrColumns()" class="form-select form-select-sm create-attr-select">

                                    <option value="Radio" selected>Radio</option>

                                    <option value="Pills">Pills</option>

                                    <option value="Select">Select</option>

                                    <option value="Color">Color</option>

                                    <option value="Image">Image</option>

                                    <option value="Multi-checkbox">Multi-checkbox</option>

                                </select>

                            </div>

                        </div>



                        {{-- Variant Creation --}}

                        <div class="row align-items-center mb-4">

                            <div class="col-sm-3" style="color: #cbd5e1; font-size: 13.5px; font-weight: 500;">

                                Variant Creation <span class="attr-help-q" title="Instantly creates variants, Dynamically only creates upon selection in sales, Never doesn't generate stockable variants">?</span>

                            </div>

                            <div class="col-sm-9 d-flex align-items-center gap-4">

                                <label class="d-flex align-items-center gap-2 mb-0" style="cursor: pointer; color: #ffffff; font-size: 13px;">

                                    <input type="radio" name="createAttrVariantCreation" value="Instantly" checked class="create-attr-radio">

                                    <span>Instantly</span>

                                </label>

                                <label class="d-flex align-items-center gap-2 mb-0" style="cursor: pointer; color: #cbd5e1; font-size: 13px;">

                                    <input type="radio" name="createAttrVariantCreation" value="Dynamically" class="create-attr-radio">

                                    <span>Dynamically</span>

                                </label>

                                <label class="d-flex align-items-center gap-2 mb-0" style="cursor: pointer; color: #cbd5e1; font-size: 13px;">

                                    <input type="radio" name="createAttrVariantCreation" value="Never" class="create-attr-radio">

                                    <span>Never</span>

                                </label>

                            </div>

                        </div>



                        {{-- Tabs --}}

                        <div class="create-attr-tabs d-flex align-items-center" style="border-bottom: 1px solid #2e3544; margin-top: 10px;">

                            <button type="button" class="btn create-attr-tab" style="background: transparent; border: none; border-top: 2px solid #b854a6; color: #d946ef; font-weight: 600; font-size: 13px; padding: 7px 16px; border-radius: 0;">

                                Attribute Values

                            </button>

                        </div>



                        {{-- Values Table --}}

                        <div class="create-attr-table-wrap" style="background: #212530; min-height: 120px;">

                            <table class="create-attr-table w-100" style="border-collapse: collapse;">

                                <thead>

                                    <tr style="border-bottom: 1px solid #2e3544;">

                                        <th style="width: 34px; padding: 10px 8px; text-align: center;"></th>

                                        <th style="padding: 10px 14px; color: #cbd5e1; font-size: 13px; font-weight: 600; text-align: left;" class="col-val-header">Value</th>

                                        <th style="padding: 10px 14px; color: #cbd5e1; font-size: 13px; font-weight: 600; text-align: left;" class="create-attr-freetext-col">Free text</th>

                                        <th style="padding: 10px 14px; color: #cbd5e1; font-size: 13px; font-weight: 600; text-align: left; display: none;" class="create-attr-color-col">Color</th>

                                        <th style="padding: 10px 14px; color: #cbd5e1; font-size: 13px; font-weight: 600; text-align: left; display: none;" class="create-attr-image-col">Image</th>

                                        <th style="padding: 10px 14px; color: #cbd5e1; font-size: 13px; font-weight: 600; text-align: right;" class="col-price-header">Default Extra Price</th>

                                        <th style="width: 36px; text-align: center;"></th>

                                    </tr>

                                </thead>

                                <tbody id="createAttrValuesTableBody">

                                    {{-- Dynamically added lines --}}

                                </tbody>

                            </table>

                            <div class="py-2 px-3">

                                <a href="javascript:void(0)" id="createAttrAddLineBtn" style="color: #00a09d; font-size: 13px; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 4px;">

                                    Add a line

                                </a>

                            </div>

                            {{-- Dark empty space below table matching Image 3 --}}

                            <div style="height: 44px; background: #242936; border-top: 1px solid #2e3544; border-bottom: 1px solid #2e3544;"></div>

                        </div>

                    </div>



                    {{-- Footer --}}

                    <div class="modal-footer py-2 px-3 border-0 d-flex align-items-center justify-content-start gap-2" style="background: #212530 !important; border-top: 1px solid #2e3544 !important;">

                        <button type="button" class="btn" id="saveCreateAttrBtn" style="background: #714b67 !important; color: #ffffff !important; font-size: 12.5px; font-weight: 600; padding: 6px 18px; border-radius: 4px; border: none;">Save</button>

                        <button type="button" class="btn" id="discardCreateAttrBtn" onclick="hideCreateAttributeModal()" data-bs-dismiss="modal" data-dismiss="modal" style="background: #353a47 !important; color: #e2e8f0 !important; font-size: 12.5px; font-weight: 600; padding: 6px 18px; border-radius: 4px; border: none;">Discard</button>

                    </div>

                </div>

            </div>

        </div>



        {{-- Configure Attribute Values Modal (QuickBooks & Odoo High-Density ERP System) --}}

        <div id="configureAttributeModal" class="modal fade" tabindex="-1" aria-hidden="true" style="z-index: 10000000 !important;">

            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 960px; z-index: 10000001 !important;">

                <div class="modal-content qb-config-modal-content border-0 shadow-lg">

                    {{-- Executive QuickBooks & Odoo Modal Header --}}

                    <div class="qb-config-modal-header py-2 px-3 d-flex align-items-center justify-content-between">

                        <div class="d-flex align-items-center gap-2">

                            <div class="qb-config-icon-badge">

                                <i class="fas fa-sliders-h text-warning"></i>

                            </div>

                            <div class="d-flex align-items-center gap-2" style="font-size: 13.5px;">

                                <span class="qb-crumb-root">Products</span>

                                <span class="qb-crumb-sep">/</span>

                                <span id="configModalProductBreadcrumb" class="qb-crumb-product">Product</span>

                                <span class="qb-crumb-sep">/</span>

                                <span id="configModalAttrTitle" class="qb-crumb-attr">Size</span>

                            </div>

                        </div>

                        <button type="button" class="qb-config-close" onclick="hideConfigureAttributeModal()" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">

                            <i class="fas fa-times"></i>

                        </button>

                    </div>



                    {{-- Action buttons bar in modal (Save / Discard) & Clean Status Info --}}

                    <div class="qb-config-action-strip d-flex align-items-center justify-content-between px-3 py-2">

                        <div class="d-flex align-items-center gap-2">

                            <button type="button" class="btn" id="saveConfigAttrBtn">

                                <i class="fas fa-check me-1"></i> Save

                            </button>

                            <button type="button" class="btn" id="discardConfigAttrBtn" onclick="hideConfigureAttributeModal()" data-bs-dismiss="modal" data-dismiss="modal">

                                Discard

                            </button>

                        </div>

                        <div class="qb-config-status-badge d-flex align-items-center gap-1.5">

                            <i class="fas fa-info-circle text-primary"></i>

                            <span id="configModalStatusTip">Values configuration &amp; combination exclusions</span>

                        </div>

                    </div>



                    {{-- High Density Table Body --}}

                    <div class="modal-body p-0 qb-config-modal-body" style="max-height: 480px; overflow-y: auto;">

                        <table class="config-attr-table w-100" id="configAttrValuesTable" style="border-collapse: separate; border-spacing: 0;">

                            <thead>

                                <tr>

                                    <th style="width: 36px; padding: 6px 8px; text-align: center;"></th>

                                    <th style="width: 150px; padding: 6px 12px;">Value</th>

                                    <th style="padding: 6px 12px;">

                                        Exclude For <span class="config-th-hint">(Never pair with these values)</span>

                                    </th>

                                    <th style="width: 80px; text-align: center; padding: 6px 8px;">Active</th>

                                    <th style="width: 130px; text-align: right; padding: 6px 16px; display: none;">Extra Price</th>

                                </tr>

                            </thead>

                            <tbody id="configAttrValuesBody">

                                {{-- Injected dynamically --}}

                            </tbody>

                        </table>

                    </div>



                    {{-- Footer --}}

                    <div class="modal-footer py-2 px-3 border-0 d-flex align-items-center justify-content-between qb-config-footer">

                        <div class="d-flex align-items-center gap-1.5" style="color: #64748b; font-size: 11.5px; font-weight: 500;">

                            <i class="fas fa-shield-alt text-primary"></i>

                            <span>Excluded combinations will appear as disabled in the Variants Matrix and Sale.</span>

                        </div>

                        <button type="button" class="btn btn-sm qb-config-btn-close" onclick="hideConfigureAttributeModal()">Close</button>

                    </div>

                </div>

            </div>

        </div>



        </div>{{-- end .page-container --}}



    {{-- MOBILE STICKY ACTION BAR --}}

    <div class="mobile-action-bar">

        <a href="{{ route('product') }}" class="btn btn-outline-secondary fw-semibold" style="flex:1;border-radius:8px;height:40px;display:flex;align-items:center;justify-content:center;font-size:13px;">

            <i class="fas fa-times me-1"></i>Cancel

        </a>

        <button type="button" id="mobileSubmitBtn" style="flex:2;background:linear-gradient(135deg,#4f46e5,#4338ca);border:none;border-radius:8px;height:40px;color:#fff;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;gap:6px;">

            <i class="fas fa-check-circle"></i> Update Product

        </button>

    </div>



@endsection



@section('js')

    <script>

        // =========================================================

        // Edit Mode: Injected Existing Product & Variants

        // =========================================================

        window.isEditMode = true;

        window.editProductId = {{ $product->id }};

        window.existingProduct = @json($product);

        window.existingProductVariants = @json($variants ?? []);

        window.existingProductAttributes = @json($product->attributes_data ?? []);



        // =========================================================

        // Product Avatar Image Upload & Removal Handlers

        // =========================================================

        window.handleProductImageSelect = function(input) {

            if (input && input.files && input.files[0]) {

                const file = input.files[0];

                if (file.type && !file.type.startsWith('image/')) {

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({

                            icon: 'warning',

                            title: 'Invalid File',

                            text: 'Please select a valid image file (JPG, PNG, WEBP, GIF).'

                        });

                    } else {

                        alert('Please select a valid image file.');

                    }

                    input.value = '';

                    return;

                }



                if (file.size > 10 * 1024 * 1024) {

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({

                            icon: 'warning',

                            title: 'File Too Large',

                            text: 'The selected image is larger than 10MB.'

                        });

                    } else {

                        alert('Image must be under 10MB.');

                    }

                    input.value = '';

                    return;

                }



                const removeImgInput = document.getElementById('removeImageInput');

                const preview = document.getElementById('preview');

                const ph = document.getElementById('uploadPlaceholder');

                const clr = document.getElementById('clearImageBtn');



                if (removeImgInput) removeImgInput.value = '0';



                const r = new FileReader();

                r.onload = function(e) {

                    if (preview) {

                        preview.src = e.target.result;

                        preview.classList.remove('d-none');

                    }

                    if (ph) ph.classList.add('d-none');

                    if (clr) clr.classList.remove('d-none');

                };

                r.readAsDataURL(file);

            }

        };



        window.removeProductAvatar = function(e) {

            if (e) {

                if (typeof e.preventDefault === 'function') e.preventDefault();

                if (typeof e.stopPropagation === 'function') e.stopPropagation();

            }

            const imgInput = document.getElementById('imageInput');

            const removeImgInput = document.getElementById('removeImageInput');

            const preview = document.getElementById('preview');

            const ph = document.getElementById('uploadPlaceholder');

            const clr = document.getElementById('clearImageBtn');



            if (imgInput) imgInput.value = '';

            if (removeImgInput) removeImgInput.value = '1';

            if (preview) {

                preview.src = '';

                preview.classList.add('d-none');

            }

            if (ph) ph.classList.remove('d-none');

            if (clr) clr.classList.add('d-none');

        };



        // =========================================================

        // HTML Escaping Utility

        // =========================================================

        function escapeHtml(str) {

            if (str === null || str === undefined) return '';

            return String(str)

                .replace(/&/g, '&amp;')

                .replace(/"/g, '&quot;')

                .replace(/'/g, '&#39;')

                .replace(/</g, '&lt;')

                .replace(/>/g, '&gt;');

        }

        window.escapeHtml = escapeHtml;



        // =========================================================

        // VARIANT LOCATIONS MODAL CONTROLS (Global Early Declaration)

        // =========================================================

        window.showVariantLocationsModal = function() {

            var modalEl = document.getElementById('variantLocationsModal');

            if (!modalEl) return;

            if (modalEl.parentElement !== document.body) {

                document.body.appendChild(modalEl);

            }

            var opened = false;

            if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                try { jQuery(modalEl).modal('show'); opened = true; } catch (e) {}

            }

            if (!opened && typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                try {

                    var inst = bootstrap.Modal.getInstance ? bootstrap.Modal.getInstance(modalEl) : null;

                    if (!inst) inst = new bootstrap.Modal(modalEl);

                    inst.show();

                    opened = true;

                } catch (e) {}

            }

            if (!opened) {

                modalEl.classList.add('show');

                modalEl.style.display = 'block';

                modalEl.style.opacity = '1';

                modalEl.removeAttribute('aria-hidden');

                modalEl.setAttribute('aria-modal', 'true');

                document.body.classList.add('modal-open');



                var backdrop = document.querySelector('.variant-loc-custom-backdrop');

                if (!backdrop) {

                    backdrop = document.createElement('div');

                    backdrop.className = 'modal-backdrop fade show variant-loc-custom-backdrop';

                    backdrop.style.cssText = 'position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.6); z-index: 1050 !important;';

                    document.body.appendChild(backdrop);

                    backdrop.addEventListener('click', window.hideVariantLocationsModal);

                }

            }

        };



        window.hideVariantLocationsModal = function() {

            var modalEl = document.getElementById('variantLocationsModal');

            if (!modalEl) return;

            var closed = false;

            if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                try { jQuery(modalEl).modal('hide'); closed = true; } catch (e) {}

            }

            if (!closed && typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                try {

                    var inst = bootstrap.Modal.getInstance ? bootstrap.Modal.getInstance(modalEl) : null;

                    if (inst) inst.hide();

                    closed = true;

                } catch (e) {}

            }

            modalEl.classList.remove('show');

            modalEl.style.display = 'none';

            modalEl.setAttribute('aria-hidden', 'true');

            document.body.classList.remove('modal-open');

            document.querySelectorAll('.variant-loc-custom-backdrop').forEach(function(el) { el.remove(); });

        };



        window.openVariantLocationsModal = function() {

            var trs = document.querySelectorAll('#variantsTable #variantsBody tr');

            var modalBody = document.getElementById('modalVariantLocationsBody');

            var summaryEl = document.getElementById('modalLocCountSummary');



            if (modalBody) {

                modalBody.innerHTML = '';

                if (trs.length === 0) {

                    modalBody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">' +

                        '<i class="fas fa-cubes fa-2x mb-2 text-secondary d-block"></i>' +

                        'Matrix table has no variants yet. Please define attributes or add custom rows first.' +

                        '</td></tr>';

                    if (summaryEl) summaryEl.textContent = '0 variants';

                } else {

                    if (summaryEl) summaryEl.textContent = trs.length + ' variants listed';

                    trs.forEach(function(tr, idx) {

                        var vSerialInp = tr.querySelector('[name="variant_serial_no[]"]');

                        var vSerial = vSerialInp ? ((vSerialInp.value || '').trim() || ('VAR-' + String(idx + 1).padStart(4, '0'))) : ('VAR-' + String(idx + 1).padStart(4, '0'));

                        var vUniqueInp = tr.querySelector('[name="variant_item_number[]"]');

                        var vUnique = vUniqueInp ? (vUniqueInp.value || '').trim() : '';

                        var vDisplayCode = vUnique ? ('#' + vUnique + ' · ' + vSerial) : vSerial;

                        

                        var colNameEl = tr.querySelector('.col-name');

                        var vNameInp = tr.querySelector('[name="variant_name[]"]');

                        var vName = (colNameEl && colNameEl.textContent ? colNameEl.textContent.trim() : '') || (vNameInp ? vNameInp.value : 'Product');

                        

                        var colAttrsEl = tr.querySelector('.col-attrs');

                        var vAttrs = colAttrsEl ? colAttrsEl.innerHTML : '';

                        

                        var locInp = tr.querySelector('.variant-location-input');

                        var currentLoc = locInp ? locInp.value : '';



                        var rowTr = document.createElement('tr');

                        rowTr.dataset.matrixIndex = idx;

                        rowTr.innerHTML = 

                            '<td class="text-center">' +

                                '<input type="checkbox" class="form-check-input modal-loc-check" data-idx="' + idx + '">' +

                            '</td>' +

                            '<td class="fw-bold font-monospace text-primary small">' +

                                escapeHtml(vDisplayCode) +

                            '</td>' +

                            '<td>' +

                                '<div class="fw-bold text-dark" style="font-size: 12.5px;">' + escapeHtml(vName) + '</div>' +

                                '<div class="mt-1" style="font-size: 11px;">' + vAttrs + '</div>' +

                            '</td>' +

                            '<td>' +

                                '<div class="input-group input-group-sm">' +

                                    '<span class="input-group-text bg-white"><i class="fas fa-map-pin text-primary" style="font-size:11px;"></i></span>' +

                                    '<input type="text" class="form-control modal-row-loc-input" list="storageLocationsDatalist" value="' + escapeHtml(currentLoc) + '" placeholder="e.g. Rack A-1 or Shelf 2">' +

                                '</div>' +

                            '</td>' +

                            '<td class="text-center">' +

                                '<button type="button" class="btn btn-outline-danger btn-xs py-0 px-2" onclick="this.closest(\'tr\').querySelector(\'.modal-row-loc-input\').value=\'\'" title="Clear Location">' +

                                    '<i class="fas fa-times"></i>' +

                                '</button>' +

                            '</td>';

                        modalBody.appendChild(rowTr);

                    });

                }

            }



            window.showVariantLocationsModal();

        };

        var openVariantLocationsModal = window.openVariantLocationsModal;



        // =========================================================

        // DYNAMIC STORAGE LOCATIONS & WAREHOUSE FILTER LOGIC

        // =========================================================

        window.allStorageLocations = @json($storageLocations ?? []);

        window.allWarehouses = @json($warehouses ?? []);

        window.allBranches = @json($branches ?? []);



        window.getFilteredStorageLocationsFor = function(type, whId) {

            if (!window.allStorageLocations || !Array.isArray(window.allStorageLocations)) return [];

            if (type === 'shop') {

                return window.allStorageLocations.filter(function(loc) {

                    return loc.type === 'shop_shelf';

                });

            } else {

                var targetWh = whId || (window.allWarehouses && window.allWarehouses[0] ? window.allWarehouses[0].id : null);

                return window.allStorageLocations.filter(function(loc) {

                    if (loc.type !== 'warehouse_rack') return false;

                    if (targetWh) {

                        return String(loc.warehouse_id) === String(targetWh);

                    }

                    return true;

                });

            }

        };



        window.renderStorageTypeCellHtml = function(rowUid, defaultType, defaultWhId) {

            defaultType = defaultType || 'warehouse';

            var isWh = (defaultType === 'warehouse');

            var whs = window.allWarehouses || [];

            var firstWhId = whs.length > 0 ? whs[0].id : '';

            defaultWhId = defaultWhId || firstWhId;



            var whOptions = '';

            whs.forEach(function(wh) {

                var isSel = String(wh.id) === String(defaultWhId);

                whOptions += '<option value="' + escapeHtml(wh.id) + '" ' + (isSel ? 'selected' : '') + '>' + escapeHtml(wh.warehouse_name) + '</option>';

            });



            var html = '<div class="matrix-loc-cell d-flex align-items-center gap-1" data-row-uid="' + rowUid + '" style="min-width: 155px;">' +

                '<div class="btn-group btn-group-sm flex-shrink-0 loc-pill-group" role="group">' +

                    '<input type="radio" class="btn-check row-loc-type-radio row-loc-wh" name="loc_type_' + rowUid + '" id="loc_wh_' + rowUid + '" value="warehouse" ' + (isWh ? 'checked' : '') + ' autocomplete="off">' +

                    '<label class="btn btn-outline-primary py-0 px-1.5 fw-bold" for="loc_wh_' + rowUid + '" title="Warehouse" style="cursor: pointer;">WH</label>' +



                    '<input type="radio" class="btn-check row-loc-type-radio row-loc-shop" name="loc_type_' + rowUid + '" id="loc_shop_' + rowUid + '" value="shop" ' + (!isWh ? 'checked' : '') + ' autocomplete="off">' +

                    '<label class="btn btn-outline-primary py-0 px-1.5 fw-bold" for="loc_shop_' + rowUid + '" title="Shop" style="cursor: pointer;">Shop</label>' +

                '</div>' +

                '<select class="form-select form-select-sm row-wh-select" style="' + (!isWh ? 'display: none !important;' : '') + '">' +

                    whOptions +

                '</select>' +

                '<span class="badge row-shop-badge" style="' + (isWh ? 'display: none !important;' : '') + '"><i class="fas fa-store me-1"></i>Shop</span>' +

            '</div>';



            return html;

        };



        window.buildLocationOptionsHtml = function(currentVal, type, whId) {
            type = type || 'warehouse';
            var locs = window.getFilteredStorageLocationsFor(type, whId);
            var placeholder = (type === 'shop') ? 'Select Shelf' : 'Select Rack';

            var optionsHtml = '<option value="">-- ' + placeholder + ' --</option>';
            var hasCurrent = false;

            locs.forEach(function(loc) {
                var val = loc.name;
                var isSelected = (currentVal && String(currentVal).trim().toLowerCase() === String(val).trim().toLowerCase());
                if (isSelected) hasCurrent = true;
                var label = loc.name + (loc.code ? ' (' + loc.code + ')' : '');
                optionsHtml += '<option value="' + escapeHtml(val) + '" ' + (isSelected ? 'selected' : '') + '>' + escapeHtml(label) + '</option>';
            });

            if (currentVal && !hasCurrent && String(currentVal).trim() !== '' && currentVal !== '__custom__' && currentVal !== '__create_new__') {
                optionsHtml += '<option value="' + escapeHtml(currentVal) + '" selected>' + escapeHtml(currentVal) + ' (Custom)</option>';
            }

            var createLabel = (type === 'shop') ? '+ Create New Shelf...' : '+ Create New Rack...';
            optionsHtml += '<option value="__create_new__" style="color: #2563eb; font-weight: bold;">' + createLabel + '</option>';
            return optionsHtml;
        };

        // Lazy-render only placeholder + current selected option to avoid 80k+ <option> DOM nodes on large variant matrices
        window.renderLocationSelectHtml = function(currentVal, type, whId) {
            type = type || 'warehouse';
            var placeholder = (type === 'shop') ? 'Select Shelf' : 'Select Rack';
            var valStr = (currentVal !== undefined && currentVal !== null) ? String(currentVal).trim() : '';
            var whAttr = (whId !== undefined && whId !== null && whId !== '') ? escapeHtml(String(whId)) : '';

            var optionsHtml = '<option value="">-- ' + placeholder + ' --</option>';
            if (valStr !== '' && valStr !== '__custom__' && valStr !== '__create_new__') {
                optionsHtml += '<option value="' + escapeHtml(valStr) + '" selected>' + escapeHtml(valStr) + '</option>';
            }

            return '<select class="form-select form-select-sm variant-location-input" name="variant_location[]" ' +
                'data-lazy-loc="1" data-loc-type="' + escapeHtml(type) + '" data-loc-wh="' + whAttr + '" data-loc-val="' + escapeHtml(valStr) + '">' +
                optionsHtml +
            '</select>';
        };

        window.populateLazyLocationSelect = function(sel) {
            if (!sel || sel.getAttribute('data-lazy-loc') !== '1') return;
            var type = sel.getAttribute('data-loc-type') || 'warehouse';
            var whId = sel.getAttribute('data-loc-wh') || '';
            var curVal = sel.value || sel.getAttribute('data-loc-val') || '';
            sel.innerHTML = window.buildLocationOptionsHtml(curVal, type, whId || null);
            sel.removeAttribute('data-lazy-loc');
        };

        if (!window._lazyLocBound) {
            window._lazyLocBound = true;
            document.addEventListener('mousedown', function(e) {
                var sel = e.target && e.target.closest ? e.target.closest('select.variant-location-input[data-lazy-loc="1"]') : null;
                if (sel) window.populateLazyLocationSelect(sel);
            }, true);
            document.addEventListener('focus', function(e) {
                var sel = e.target && e.target.closest ? e.target.closest('select.variant-location-input[data-lazy-loc="1"]') : null;
                if (sel) window.populateLazyLocationSelect(sel);
            }, true);
        }



        window.openQuickAddStorageLocationModal = function(triggerSelect) {

            window.activeLocSelectForQuickAdd = triggerSelect;

            var $row = triggerSelect ? $(triggerSelect).closest('tr') : null;

            var isWh = true;

            var whId = null;



            if ($row && $row.length) {

                isWh = $row.find('.row-loc-wh').is(':checked');

                whId = $row.find('.row-wh-select').val();

            }



            var modalEl = document.getElementById('quickAddStorageLocationModal');

            if (!modalEl) return;



            var form = document.getElementById('quickAddStorageLocationForm');

            if (form) form.reset();

            $('#quickLocNameError').text('').hide();

            $('#quickLocNameInput').removeClass('is-invalid');



            if (isWh) {

                $('#quickLocTypeRack').prop('checked', true);

                $('#quickLocModalTitleText').text('Create New Warehouse Rack');

                $('#quickLocNameLabel').html('Rack Name <span class="text-danger">*</span>');

                $('#quickLocNameInput').attr('placeholder', 'e.g. Rack A-1, Rack 05');

                $('#quickLocCodeInput').attr('placeholder', 'e.g. RA-01');

                $('#quickLocWarehouseGroup').show();

                $('#quickLocBranchGroup').hide();

                if (whId) $('#quickLocWarehouseSelect').val(whId);

            } else {

                $('#quickLocTypeShelf').prop('checked', true);

                $('#quickLocModalTitleText').text('Create New Shop Shelf');

                $('#quickLocNameLabel').html('Shelf Name <span class="text-danger">*</span>');

                $('#quickLocNameInput').attr('placeholder', 'e.g. Shelf 01, Shelf 02');

                $('#quickLocCodeInput').attr('placeholder', 'e.g. SH-01');

                $('#quickLocWarehouseGroup').hide();

                $('#quickLocBranchGroup').show();

            }



            try {

                if (window.bootstrap && typeof bootstrap.Modal === 'function') {

                    var inst = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);

                    inst.show();

                } else if (typeof jQuery !== 'undefined') {

                    $(modalEl).modal('show');

                }

            } catch(e) {

                $(modalEl).modal('show');

            }



            setTimeout(function() {

                $('#quickLocNameInput').focus();

            }, 300);

        };



        window.applyFirstRowStorageTypeToAll = function() {

            var $firstRow = $('#variantsBody tr').first();

            if (!$firstRow.length) return;



            var isWh = $firstRow.find('.row-loc-wh').is(':checked');

            var whId = $firstRow.find('.row-wh-select').val();



            $('#variantsBody tr').each(function(idx) {

                if (idx === 0) return;

                var $cell = $(this).find('.matrix-loc-cell');

                if (isWh) {

                    $cell.find('.row-loc-wh').prop('checked', true);

                    $cell.find('.row-wh-select').val(whId).css('display', '');

                    $cell.find('.row-shop-badge').css('display', 'none');

                } else {

                    $cell.find('.row-loc-shop').prop('checked', true);

                    $cell.find('.row-wh-select').css('display', 'none');

                    $cell.find('.row-shop-badge').css('display', 'inline-flex');

                }

                $cell.find('.row-loc-type-radio:checked').trigger('change');

            });



            if (typeof Swal !== 'undefined') {

                Swal.fire({

                    icon: 'success',

                    title: 'Applied to All',

                    text: 'Row 1 location type (' + (isWh ? 'Warehouse' : 'Shop') + ') applied to all rows!',

                    timer: 1300,

                    showConfirmButton: false

                });

            }

        };



        function syncSaleDescriptionsToAll(value) {
            $('#variantsBody .variant-sales-desc-input').val(value);
        }

        $(document).on('input', '#variantsBody .variant-sales-desc-input', function() {
            if (!$('#syncSaleDescriptionAcrossVariants').is(':checked')) return;
            syncSaleDescriptionsToAll($(this).val());
        });

        window.applyFirstRowSalesDescToAll = function() {
            var $firstRow = $('#variantsBody tr').first();
            if (!$firstRow.length) return;
            var firstVal = $firstRow.find('.variant-sales-desc-input').val() || '';
            $('#variantsBody tr').each(function() {
                $(this).find('.variant-sales-desc-input').val(firstVal);
            });
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Applied to All',
                    text: 'Row 1 Sale Description applied to all variant rows!',
                    timer: 1300,
                    showConfirmButton: false
                });
            }
        };

        window.applyFirstRowLocationToAll = function() {

            var $firstRow = $('#variantsBody tr').first();

            if (!$firstRow.length) return;



            var firstLocVal = $firstRow.find('.variant-location-input').val();

            if (!firstLocVal) {

                if (typeof Swal !== 'undefined') {

                    Swal.fire('Please Select', 'Select a rack or shelf in Row 1 first.', 'info');

                } else {

                    alert('Select a rack or shelf in Row 1 first.');

                }

                return;

            }



            $('#variantsBody tr').each(function(idx) {

                if (idx === 0) return;

                var $locSelect = $(this).find('.variant-location-input');

                if ($locSelect.find('option[value="' + escapeHtml(firstLocVal) + '"]').length > 0) {

                    $locSelect.val(firstLocVal);

                } else {

                    $locSelect.prepend('<option value="' + escapeHtml(firstLocVal) + '" selected>' + escapeHtml(firstLocVal) + ' (Custom)</option>');

                    $locSelect.val(firstLocVal);

                }

            });



            if (typeof Swal !== 'undefined') {

                Swal.fire({

                    icon: 'success',

                    title: 'Applied to All',

                    text: 'Location "' + firstLocVal + '" applied to all rows!',

                    timer: 1300,

                    showConfirmButton: false

                });

            }

        };



        // =========================================================

        // QUICKBOOKS POS DESKTOP STYLE: MATRIX COLUMN DEFINITIONS

        // (Must be declared at top of script to avoid TDZ ReferenceError)

        // =========================================================

        window.VARIANT_COLUMNS = [

            { key: 'col-serial',     label: 'Serial No',          default: true },

            { key: 'col-ref',        label: 'Internal Ref',       default: true },

            { key: 'col-item-number', label: 'Item #',            default: true },

            { key: 'col-name',       label: 'Product Name',       default: true },

            { key: 'col-sales-desc', label: 'Sale Description',   default: true },

            { key: 'col-attrs',      label: 'Attributes',         default: true },

            { key: 'col-image',      label: 'Image',              default: true },

            { key: 'col-storage-type', label: 'Location Type',    default: true },

            { key: 'col-location',   label: 'Rack / Shelf',       default: true },

            { key: 'col-stock',      label: 'On Hand (Stock)',    default: true },

            { key: 'col-conv',       label: 'Pcs / Carton',       default: true },

            { key: 'col-sale',       label: 'Sky Price',          default: true },

            { key: 'col-sky-pcode',  label: 'Sky P-Code',         default: true },

            { key: 'col-cost',       label: 'Cost (Purch)',       default: true },

            { key: 'col-wholesale',  label: 'Rot Price.',         default: true },

            { key: 'col-rot-pcode',  label: 'Rot P-Code',         default: true },

            { key: 'col-barcode',    label: 'Barcode',            default: true },

            { key: 'col-action',     label: 'Action',             default: true },

        ];

        var VARIANT_COLUMNS = window.VARIANT_COLUMNS;

        var VAR_STORAGE_KEY = 'kent_variants_col_prefs_v3';

        window.VAR_STORAGE_KEY = VAR_STORAGE_KEY;



        window.getVariantColPrefs = function() {

            var defaults = {};

            window.VARIANT_COLUMNS.forEach(function(c) { defaults[c.key] = c.default; });

            try {

                var saved = localStorage.getItem(window.VAR_STORAGE_KEY);

                if (saved) {

                    var parsed = JSON.parse(saved);

                    if (parsed && typeof parsed === 'object') {

                        return Object.assign({}, defaults, parsed);

                    }

                }

            } catch(e) {}

            return defaults;

        };

        var getVariantColPrefs = window.getVariantColPrefs;



        window.saveVariantColPrefs = function(prefs) {

            try {

                localStorage.setItem(window.VAR_STORAGE_KEY, JSON.stringify(prefs));

            } catch(e) {}

        };

        var saveVariantColPrefs = window.saveVariantColPrefs;



        window.applyVariantColVisibility = function(prefs) {

            if (!prefs) prefs = window.getVariantColPrefs();

            var styleEl = document.getElementById('kentVariantColumnsCustomStyle');

            if (!styleEl) {

                styleEl = document.createElement('style');

                styleEl.id = 'kentVariantColumnsCustomStyle';

                document.head.appendChild(styleEl);

            }



            var cssRules = [];

            window.VARIANT_COLUMNS.forEach(function(col) {

                var isVisible = (prefs[col.key] !== false);

                if (!isVisible) {

                    cssRules.push(

                        '#variantsTable .' + col.key + ' { display: none !important; }\n' +

                        '#variantsTable th.' + col.key + ' { display: none !important; }\n' +

                        '#variantsTable td.' + col.key + ' { display: none !important; }'

                    );

                }

                // Direct element inline style override with !important

                document.querySelectorAll('#variantsTable .' + col.key).forEach(function(el) {

                    if (isVisible) {

                        el.style.removeProperty('display');

                        el.style.display = '';

                    } else {

                        el.style.setProperty('display', 'none', 'important');

                    }

                });

            });

            styleEl.textContent = cssRules.join('\n');

        };

        var applyVariantColVisibility = window.applyVariantColVisibility;



        window.updateCardUI = function(colKey, isChecked) {

            var card = document.getElementById('card_var_' + colKey) || document.querySelector('.col-toggle-card[data-col="' + colKey + '"]');

            if (card) {

                if (isChecked) {

                    card.classList.add('is-active');

                } else {

                    card.classList.remove('is-active');

                }

                var chk = card.querySelector('input.var-col-chk');

                if (chk) chk.checked = isChecked;

            }

        };

        var updateCardUI = window.updateCardUI;



        window.toggleVariantColumnCard = function(colKey) {

            var prefs = window.getVariantColPrefs();

            var currentState = (prefs[colKey] !== false);

            var newState = !currentState;

            prefs[colKey] = newState;



            window.saveVariantColPrefs(prefs);

            window.updateCardUI(colKey, newState);

            window.applyVariantColVisibility(prefs);

        };

        var toggleVariantColumnCard = window.toggleVariantColumnCard;



        window.renderVariantColumnsChecklist = function() {

            var prefs = window.getVariantColPrefs();

            window.VARIANT_COLUMNS.forEach(function(col) {

                var isChecked = (prefs[col.key] !== false);

                window.updateCardUI(col.key, isChecked);

            });

        };

        var renderVariantColumnsChecklist = window.renderVariantColumnsChecklist;



        window.applyAndCloseCustomizeModal = function() {

            var prefs = {};

            window.VARIANT_COLUMNS.forEach(function(col) {

                var card = document.getElementById('card_var_' + col.key) || document.querySelector('.col-toggle-card[data-col="' + col.key + '"]');

                if (card) {

                    prefs[col.key] = card.classList.contains('is-active');

                } else {

                    prefs[col.key] = true;

                }

            });

            window.saveVariantColPrefs(prefs);

            window.applyVariantColVisibility(prefs);

            window.hideCustomizeVariantsModal();

        };

        var applyAndCloseCustomizeModal = window.applyAndCloseCustomizeModal;



        window.showCustomizeVariantsModal = function() {

            window.renderVariantColumnsChecklist();

            var modalEl = document.getElementById('customizeVariantsModal');

            if (!modalEl) return;



            try {

                if (window.bootstrap && typeof bootstrap.Modal === 'function') {

                    var inst = bootstrap.Modal.getInstance ? bootstrap.Modal.getInstance(modalEl) : null;

                    (inst || new bootstrap.Modal(modalEl)).show();

                    return;

                }

            } catch(e) {}



            try {

                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    jQuery(modalEl).modal('show');

                    return;

                }

            } catch(e) {}



            // Pure CSS/JS Guaranteed Fallback

            modalEl.classList.add('show');

            modalEl.style.display = 'block';

            modalEl.removeAttribute('aria-hidden');

            document.body.classList.add('modal-open');

            var bd = document.querySelector('.qb-custom-backdrop');

            if (!bd) {

                bd = document.createElement('div');

                bd.className = 'modal-backdrop fade show qb-custom-backdrop';

                document.body.appendChild(bd);

                bd.onclick = window.hideCustomizeVariantsModal;

            }

        };

        var showCustomizeVariantsModal = window.showCustomizeVariantsModal;



        window.hideCustomizeVariantsModal = function() {

            var modalEl = document.getElementById('customizeVariantsModal');

            if (!modalEl) return;



            try {

                if (window.bootstrap && typeof bootstrap.Modal === 'function') {

                    var inst = bootstrap.Modal.getInstance ? bootstrap.Modal.getInstance(modalEl) : null;

                    if (inst) inst.hide();

                }

            } catch(e) {}



            try {

                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    jQuery(modalEl).modal('hide');

                }

            } catch(e) {}



            modalEl.classList.remove('show');

            modalEl.style.display = 'none';

            modalEl.setAttribute('aria-hidden', 'true');

            document.body.classList.remove('modal-open');

            var bd = document.querySelector('.qb-custom-backdrop');

            if (bd) bd.remove();

            document.querySelectorAll('.modal-backdrop').forEach(function(b) { b.remove(); });

        };

        var hideCustomizeVariantsModal = window.hideCustomizeVariantsModal;



        document.addEventListener('DOMContentLoaded', function() {
            if (window.initDraggableVariantColumns) window.initDraggableVariantColumns();
            if (window.applySavedColumnOrder) window.applySavedColumnOrder();
    

            const form = document.getElementById('productForm');

            const unitDropdown = document.getElementById('unit-dropdown');



            // ── Dynamic Row-Level Location Type & Warehouse Handlers ──

            $(document).on('change', '.row-loc-type-radio', function() {

                var $cell = $(this).closest('.matrix-loc-cell');

                var $row = $(this).closest('tr');

                var isWh = ($(this).val() === 'warehouse');



                if (isWh) {

                    $cell.find('.row-wh-select').show();

                    $cell.find('.row-shop-badge').hide();

                } else {

                    $cell.find('.row-wh-select').hide();

                    $cell.find('.row-shop-badge').css('display', 'inline-flex');

                }



                var type = isWh ? 'warehouse' : 'shop';

                var whId = $cell.find('.row-wh-select').val();

                var $locSelect = $row.find('.variant-location-input');

                var currentVal = $locSelect.val();



                var locs = window.getFilteredStorageLocationsFor ? window.getFilteredStorageLocationsFor(type, whId) : [];

                var placeholder = isWh ? 'Select Rack' : 'Select Shelf';

                var optionsHtml = '<option value="">-- ' + placeholder + ' --</option>';

                var hasCurrent = false;



                locs.forEach(function(loc) {

                    var val = loc.name;

                    var isSelected = (currentVal && String(currentVal).trim().toLowerCase() === String(val).trim().toLowerCase());

                    if (isSelected) hasCurrent = true;

                    var label = loc.name + (loc.code ? ' (' + loc.code + ')' : '');

                    optionsHtml += '<option value="' + escapeHtml(val) + '" ' + (isSelected ? 'selected' : '') + '>' + escapeHtml(label) + '</option>';

                });



                if (currentVal && !hasCurrent && String(currentVal).trim() !== '' && currentVal !== '__custom__' && currentVal !== '__create_new__') {

                    optionsHtml += '<option value="' + escapeHtml(currentVal) + '" selected>' + escapeHtml(currentVal) + ' (Custom)</option>';

                }

                var createLabel = isWh ? '+ Create New Rack...' : '+ Create New Shelf...';

                optionsHtml += '<option value="__create_new__" style="color: #2563eb; font-weight: bold;">' + createLabel + '</option>';

                $locSelect.html(optionsHtml);

            });



            $(document).on('change', '.row-wh-select', function() {

                var $cell = $(this).closest('.matrix-loc-cell');

                var $row = $(this).closest('tr');

                var whId = $(this).val();

                var $locSelect = $row.find('.variant-location-input');

                var currentVal = $locSelect.val();



                var locs = window.getFilteredStorageLocationsFor ? window.getFilteredStorageLocationsFor('warehouse', whId) : [];

                var optionsHtml = '<option value="">-- Select Rack --</option>';

                var hasCurrent = false;



                locs.forEach(function(loc) {

                    var val = loc.name;

                    var isSelected = (currentVal && String(currentVal).trim().toLowerCase() === String(val).trim().toLowerCase());

                    if (isSelected) hasCurrent = true;

                    var label = loc.name + (loc.code ? ' (' + loc.code + ')' : '');

                    optionsHtml += '<option value="' + escapeHtml(val) + '" ' + (isSelected ? 'selected' : '') + '>' + escapeHtml(label) + '</option>';

                });



                if (currentVal && !hasCurrent && String(currentVal).trim() !== '' && currentVal !== '__custom__' && currentVal !== '__create_new__') {

                    optionsHtml += '<option value="' + escapeHtml(currentVal) + '" selected>' + escapeHtml(currentVal) + ' (Custom)</option>';

                }

                optionsHtml += '<option value="__create_new__" style="color: #2563eb; font-weight: bold;">+ Create New Rack...</option>';

                $locSelect.html(optionsHtml);

            });



            // Handle "+ Create New Rack / Shelf..." inside table selects (opens popup modal)

            $(document).on('change', '.variant-location-input', function() {

                var val = $(this).val();

                if (val === '__create_new__' || val === '__custom__') {

                    $(this).val('');

                    if (window.openQuickAddStorageLocationModal) {

                        window.openQuickAddStorageLocationModal(this);

                    }

                }

            });



            // Toggle Location Type in Quick Add Modal

            $(document).on('change', 'input[name="type"]', function() {

                if ($(this).closest('#quickAddStorageLocationModal').length) {

                    var isWh = ($(this).val() === 'warehouse_rack');

                    if (isWh) {

                        $('#quickLocModalTitleText').text('Create New Warehouse Rack');

                        $('#quickLocNameLabel').html('Rack Name <span class="text-danger">*</span>');

                        $('#quickLocNameInput').attr('placeholder', 'e.g. Rack A-1, Rack 05');

                        $('#quickLocCodeInput').attr('placeholder', 'e.g. RA-01');

                        $('#quickLocWarehouseGroup').show();

                        $('#quickLocBranchGroup').hide();

                    } else {

                        $('#quickLocModalTitleText').text('Create New Shop Shelf');

                        $('#quickLocNameLabel').html('Shelf Name <span class="text-danger">*</span>');

                        $('#quickLocNameInput').attr('placeholder', 'e.g. Shelf 01, Shelf 02');

                        $('#quickLocCodeInput').attr('placeholder', 'e.g. SH-01');

                        $('#quickLocWarehouseGroup').hide();

                        $('#quickLocBranchGroup').show();

                    }

                }

            });



            // AJAX Form Submit for Quick Add Storage Location

            $(document).on('submit', '#quickAddStorageLocationForm', function(e) {

                e.preventDefault();

                var $form = $(this);

                var $btn = $('#btnSubmitQuickStorageLoc');

                var origBtnText = $btn.html();



                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

                $('#quickLocNameError').text('').hide();

                $('#quickLocNameInput').removeClass('is-invalid');



                $.ajax({

                    url: $form.attr('action'),

                    method: 'POST',

                    data: $form.serialize(),

                    headers: {

                        'X-Requested-With': 'XMLHttpRequest'

                    },

                    success: function(res) {

                        $btn.prop('disabled', false).html(origBtnText);

                        var loc = res.location || {};

                        var locName = loc.name || $('#quickLocNameInput').val().trim();

                        var locCode = loc.code || $('#quickLocCodeInput').val().trim();

                        var locType = loc.type || $('input[name="type"]:checked', $form).val();

                        var whId = loc.warehouse_id || $('#quickLocWarehouseSelect').val();

                        var branchId = loc.branch_id || $('#quickLocBranchSelect').val();



                        // Add to in-memory list

                        if (!window.allStorageLocations) window.allStorageLocations = [];

                        window.allStorageLocations.push({

                            id: loc.id || Date.now(),

                            name: locName,

                            code: locCode,

                            type: locType,

                            warehouse_id: whId,

                            branch_id: branchId

                        });



                        // Auto-select in the triggering row

                        if (window.activeLocSelectForQuickAdd) {

                            var $sel = $(window.activeLocSelectForQuickAdd);

                            var optText = locName + (locCode ? ' (' + locCode + ')' : '');

                            var $newOpt = $('<option>', {

                                value: locName,

                                text: optText,

                                selected: true

                            });



                            var $createOpt = $sel.find('option[value="__create_new__"], option[value="__custom__"]');

                            if ($createOpt.length) {

                                $newOpt.insertBefore($createOpt);

                            } else {

                                $sel.append($newOpt);

                            }

                            $sel.val(locName).trigger('change');

                        }



                        // Close modal

                        var modalEl = document.getElementById('quickAddStorageLocationModal');

                        if (modalEl) {

                            try {

                                if (window.bootstrap && typeof bootstrap.Modal === 'function') {

                                    var inst = bootstrap.Modal.getInstance(modalEl);

                                    if (inst) inst.hide();

                                }

                            } catch(err) {}

                            $(modalEl).modal('hide');

                        }



                        if (typeof Swal !== 'undefined') {

                            Swal.fire({

                                icon: 'success',

                                title: 'Created!',

                                text: res.success || 'Storage location created and selected!',

                                timer: 1500,

                                showConfirmButton: false

                            });

                        }

                    },

                    error: function(xhr) {

                        $btn.prop('disabled', false).html(origBtnText);

                        var errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : null;

                        if (errors && errors.name) {

                            $('#quickLocNameInput').addClass('is-invalid');

                            $('#quickLocNameError').text(errors.name[0]).show();

                        } else if (errors) {

                            var firstKey = Object.keys(errors)[0];

                            alert(errors[firstKey][0]);

                        } else {

                            alert('Error creating location. Please check your input.');

                        }

                    }

                });

            });



            // 1. Tab Switching System

            const tabLinks = document.querySelectorAll('.odoo-tab-link');

            const tabPanes = document.querySelectorAll('.odoo-tab-pane');



            tabLinks.forEach(link => {

                link.addEventListener('click', function(e) {

                    e.preventDefault();

                    tabLinks.forEach(l => l.classList.remove('active'));

                    tabPanes.forEach(p => p.classList.remove('active'));



                    this.classList.add('active');

                    const targetPaneId = this.getAttribute('data-tab');

                    const targetPane = document.getElementById(targetPaneId);

                    if (targetPane) {

                        targetPane.classList.add('active');

                    }

                });

            });



            // 2. Favorite Star Toggle

            const starBtn = document.getElementById('starToggle');

            const favInput = document.getElementById('is_favorite_input');

            if (starBtn && favInput) {

                starBtn.addEventListener('click', function() {

                    const isStarred = this.classList.toggle('active');

                    const icon = this.querySelector('i');

                    if (isStarred) {

                        icon.className = 'fas fa-star';

                        favInput.value = '1';

                    } else {

                        icon.className = 'far fa-star';

                        favInput.value = '0';

                    }

                });

            }



            // 3. Track inventory toggle badge

            const trackInv = document.getElementById('track_inventory');

            const trackBadge = document.getElementById('trackInventoryBadge');

            if (trackInv && trackBadge) {

                trackInv.addEventListener('change', function() {

                    if (this.checked) {

                        trackBadge.textContent = 'Active';

                        trackBadge.className = 'badge bg-success bg-opacity-10 text-success fw-bold px-2 py-0';

                    } else {

                        trackBadge.textContent = 'Inactive';

                        trackBadge.className = 'badge bg-secondary bg-opacity-10 text-secondary fw-bold px-2 py-0';

                    }

                });

            }



            // 4. Product Image Handler with live preview, drag-and-drop, and clear

            const imgInput = document.getElementById('imageInput');

            const clr = document.getElementById('clearImageBtn');

            const avatarBox = document.getElementById('avatarBox');



            if (imgInput) {

                imgInput.addEventListener('change', function() {

                    window.handleProductImageSelect(this);

                });

            }



            if (clr) {

                clr.addEventListener('click', function(e) {

                    e.preventDefault();

                    e.stopPropagation();

                    window.removeProductAvatar(e);

                });

            }



            if (avatarBox && imgInput) {

                ['dragenter', 'dragover'].forEach(function(evt) {

                    avatarBox.addEventListener(evt, function(e) {

                        e.preventDefault();

                        e.stopPropagation();

                        avatarBox.classList.add('border-primary', 'bg-light');

                    }, false);

                });

                ['dragleave', 'drop'].forEach(function(evt) {

                    avatarBox.addEventListener(evt, function(e) {

                        e.preventDefault();

                        e.stopPropagation();

                        avatarBox.classList.remove('border-primary', 'bg-light');

                    }, false);

                });

                avatarBox.addEventListener('drop', function(e) {

                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {

                        const file = e.dataTransfer.files[0];

                        if (file.type && file.type.startsWith('image/')) {

                            const dt = new DataTransfer();

                            dt.items.add(file);

                            imgInput.files = dt.files;

                            window.handleProductImageSelect(imgInput);

                        }

                    }

                }, false);

            }



            // 5. Barcode Generator Helper

            function generateRandomBarcode() {

                return Math.floor(100000000000 + Math.random() * 900000000000).toString();

            }



            const genBarcodeBtn = document.getElementById('genBarcodeBtn');

            const barcodeInput = document.getElementById('barcode');

            if (genBarcodeBtn && barcodeInput) {

                genBarcodeBtn.addEventListener('click', function() {

                    barcodeInput.value = generateRandomBarcode();

                });

            }



            // 6. Units suffix synchronization

            function updateUnitSuffixes() {

                const sel = unitDropdown ? unitDropdown.options[unitDropdown.selectedIndex].text : 'Units';

                const sSale = document.getElementById('unitSuffixSale');

                const sCost = document.getElementById('unitSuffixCost');

                if (sSale) sSale.textContent = 'per ' + sel.split(' ')[0];

                if (sCost) sCost.textContent = 'per ' + sel.split(' ')[0];

            }



            if (unitDropdown) {

                unitDropdown.addEventListener('change', updateUnitSuffixes);

                updateUnitSuffixes();

            }



            // 7. Tax Helpers (Sales & Purchase)

            window.removeTax = function(type) {

                if (type === 'sales') {

                    document.getElementById('salesTaxBadge').classList.add('d-none');

                    document.getElementById('salesTaxSelect').classList.remove('d-none');

                } else {

                    document.getElementById('purchaseTaxBadge').classList.add('d-none');

                    document.getElementById('purchaseTaxSelect').classList.remove('d-none');

                }

            };



            window.applyTax = function(type, val) {

                if (type === 'sales') {

                    document.getElementById('sales_tax_percent').value = val;

                    document.getElementById('salesTaxText').textContent = val + '%';

                    document.getElementById('salesTaxBadge').classList.remove('d-none');

                    document.getElementById('salesTaxSelect').classList.add('d-none');

                } else {

                    document.getElementById('purchase_tax_percent').value = val;

                    document.getElementById('purchaseTaxText').textContent = val + '%';

                    document.getElementById('purchaseTaxBadge').classList.remove('d-none');

                    document.getElementById('purchaseTaxSelect').classList.add('d-none');

                }

            };



            // 8. Dependent Subcategories AJAX

            $('#category-dropdown').on('change', function() {

                var cid = $(this).val();

                if (cid) {

                    $.get('/get-subcategories/' + cid, function(d) {

                        $('#subcategory-dropdown').empty().append('<option value="">Select subcategory...</option>');

                        $.each(d, function(_, v) {

                            $('#subcategory-dropdown').append('<option value="' + v.id + '">' + v.name + '</option>');

                        });

                    });

                } else {

                    $('#subcategory-dropdown').empty().append('<option value="">Select subcategory...</option>');

                }

            });



            // 9. Quick Add Modals

            function handleQuickAdd(modalId, selectSelector) {

                $('#' + modalId + ' form').on('submit', function(e) {

                    e.preventDefault();

                    let modalForm = $(this);

                    let btn = modalForm.find('button[type="submit"]');

                    let originalText = btn.text();

                    btn.text('Saving...').prop('disabled', true);



                    $.ajax({

                        url: modalForm.attr('action'),

                        method: 'POST',

                        data: modalForm.serialize(),

                        headers: { 'X-Requested-With': 'XMLHttpRequest' },

                        success: function(res) {

                            if (res.success || res.status === 'success') {

                                const itemId = res.id || res.unit?.id || res.package_type?.id;

                                const itemName = res.name || res.unit?.name || res.package_type?.name;

                                const pieces = res.pieces_per_box || res.package_type?.pieces_per_box || null;



                                const opt = new Option(itemName, itemId, true, true);

                                if (pieces) {

                                    opt.setAttribute('data-pieces', pieces);

                                }

                                opt.setAttribute('data-name', itemName);

                                const $sel = $(selectSelector);

                                if ($sel.length) {

                                    let exists = false;

                                    $sel.find('option').each(function() {

                                        if ($(this).val() == itemId || $(this).text().trim().toLowerCase() === itemName.toLowerCase()) {

                                            $sel.val($(this).val()).trigger('change');

                                            exists = true;

                                            return false;

                                        }

                                    });

                                    if (!exists) {

                                        $sel.append(opt).val(itemId).trigger('change');

                                    }

                                }

                                if (modalId === 'unitModal' && window.QuickbooksUom && typeof window.QuickbooksUom.handleNewUnitCreated === 'function') {

                                    window.QuickbooksUom.handleNewUnitCreated(itemName, itemId, window.QuickbooksUom.lastQuickAddTarget);

                                    window.QuickbooksUom.lastQuickAddTarget = null;

                                }



                                $('#' + modalId).modal('hide');

                                modalForm[0].reset();

                                try {

                                    const modalEl = document.getElementById(modalId);

                                    if (modalEl && window.bootstrap && bootstrap.Modal) {

                                        const inst = bootstrap.Modal.getInstance(modalEl);

                                        if (inst) inst.hide();

                                    }

                                } catch(e) {}



                                const successMsg = typeof res.success === 'string' ? res.success : (res.message || 'Added successfully');

                                Swal.fire({

                                    icon: 'success', 

                                    title: 'Success!', 

                                    text: successMsg, 

                                    timer: 2000, 

                                    showConfirmButton: false

                                });

                            } else if (res.errors) {

                                let msg = Object.values(res.errors).flat().join('<br>');

                                Swal.fire({icon: 'warning', title: 'Notice', html: msg});

                            }

                        },

                        error: function(err) {

                            let msg = 'Failed to create item!';

                            if (err.responseJSON && err.responseJSON.errors) {

                                msg = Object.values(err.responseJSON.errors).flat().join('<br>');

                            } else if (err.responseJSON && err.responseJSON.message) {

                                msg = err.responseJSON.message;

                            }

                            Swal.fire({icon: 'error', title: 'Error', html: msg});

                        },

                        complete: function() {

                            btn.text(originalText).prop('disabled', false);

                        }

                    });

                });

            }



            handleQuickAdd('categoryModal', '#category-dropdown, #subcategoryModal select[name="category_id"]');

            handleQuickAdd('subcategoryModal', '#subcategory-dropdown');

            handleQuickAdd('brandModal', '#brand_id');

            handleQuickAdd('unitModal', '#general_unit_id');

            handleQuickAdd('packageTypeModal', '#package_type_id');



            // =========================================================

            // MASTER UNIT & PACKAGING ENGINE

            // =========================================================

            window.getMasterUnitName = function() {

                const generalUnitSelect = document.getElementById('general_unit_id');

                if (generalUnitSelect && generalUnitSelect.selectedIndex >= 0) {

                    const selectedOpt = generalUnitSelect.options[generalUnitSelect.selectedIndex];

                    if (selectedOpt && selectedOpt.value) {

                        return selectedOpt.getAttribute('data-name') || selectedOpt.textContent.trim();

                    }

                }

                const unitDropdown = document.getElementById('unit-dropdown');

                if (unitDropdown) {

                    const val = unitDropdown.value;

                    if (val === 'by_cartons') return 'Carton';

                    if (val === 'by_kg') return 'Kg';

                    if (val === 'by_meter') return 'Meter';

                    if (val === 'by_feet') return 'Ft';

                    if (val === 'by_gm') return 'Gm';

                }

                return 'Pcs';

            };



            window.syncMasterUnitToVariants = function() {

                const unitName = window.getMasterUnitName();

                document.querySelectorAll('.variant-unit-hidden').forEach(function(el) {

                    el.value = unitName;

                });

                const saleBadge = document.getElementById('unitSuffixSale');

                if (saleBadge) saleBadge.textContent = 'per ' + unitName;

                const costBadge = document.getElementById('unitSuffixCost');

                if (costBadge) costBadge.textContent = 'per ' + unitName;

                const customBadge = document.getElementById('customPiecesBadge');

                if (customBadge) customBadge.textContent = unitName + '/Pk';

            };



            window.getActivePackingInfo = function() {

                const isCustom = document.getElementById('packing_type_custom')?.checked;

                if (isCustom) {

                    const name = document.getElementById('custom_packing_name')?.value.trim() || 'Custom';

                    const pieces = parseInt(document.getElementById('custom_pieces_per_box')?.value, 10) || 1;

                    return { type: 'custom', name: name, pieces: Math.max(1, pieces) };

                } else {

                    const pkgSelect = document.getElementById('package_type_id');

                    let pieces = 1;

                    let name = 'Standard';

                    if (pkgSelect && pkgSelect.selectedIndex > 0) {

                        const opt = pkgSelect.options[pkgSelect.selectedIndex];

                        pieces = parseInt(opt.getAttribute('data-pieces'), 10) || 1;

                        name = opt.getAttribute('data-name') || opt.textContent.trim();

                    }

                    return { type: 'standard', name: name, pieces: Math.max(1, pieces) };

                }

            };



            window.syncPackingToVariants = function(autoUpdateValues) {

                const packing = window.getActivePackingInfo();

                const hiddenPpb = document.getElementById('pieces_per_box');

                if (hiddenPpb) hiddenPpb.value = packing.pieces;



                // Update hint text for standard packing

                const standardHint = document.getElementById('standardPackingHintText');

                if (standardHint) {

                    if (packing.type === 'standard' && packing.pieces > 1) {

                        standardHint.innerHTML = `Contains <b>${packing.pieces}</b> pieces per pack`;

                    } else {

                        standardHint.textContent = 'Choose predefined box/carton packing';

                    }

                }



                // Update matrix header

                const convHeader = document.getElementById('convFactorHeader');

                if (convHeader) {

                    convHeader.textContent = packing.pieces > 1 ? `Pcs / Pack (${packing.pieces})` : 'Pcs / Carton';

                }



                // Sync to all conv-factor-inputs in the matrix

                if (autoUpdateValues || packing.pieces > 1) {

                    document.querySelectorAll('.conv-factor-input').forEach(function(inp) {

                        inp.value = packing.pieces;

                    });

                }

            };



            // Event listeners for Master Unit

            const generalUnitElem = document.getElementById('general_unit_id');

            if (generalUnitElem) {

                generalUnitElem.addEventListener('change', function() {

                    window.syncMasterUnitToVariants();

                });

            }



            // Event listeners for Packing

            const radioStandard = document.getElementById('packing_type_standard');

            const radioCustom = document.getElementById('packing_type_custom');

            const standardSection = document.getElementById('standardPackingContainer');

            const customSection = document.getElementById('customPackingContainer');

            const packageTypeSelect = document.getElementById('package_type_id');

            const customPiecesInput = document.getElementById('custom_pieces_per_box');



            if (radioStandard && radioCustom) {

                radioStandard.addEventListener('change', function() {

                    if (this.checked) {

                        if (standardSection) standardSection.style.display = 'block';

                        if (customSection) customSection.style.display = 'none';

                        window.syncPackingToVariants(true);

                    }

                });

                radioCustom.addEventListener('change', function() {

                    if (this.checked) {

                        if (standardSection) standardSection.style.display = 'none';

                        if (customSection) customSection.style.display = 'block';

                        window.syncPackingToVariants(true);

                    }

                });

            }



            if (packageTypeSelect) {

                packageTypeSelect.addEventListener('change', function() {

                    window.syncPackingToVariants(true);

                });

            }



            if (customPiecesInput) {

                customPiecesInput.addEventListener('input', function() {

                    window.syncPackingToVariants(true);

                });

            }



            // =========================================================

            // 10. ATTRIBUTES & VALUES CONFIGURATION ENGINE (MATCHING ODOO SCREENSHOTS)

            // =========================================================

            const attributesConfigBody = document.getElementById('attributesConfigBody');

            const addAttributeLineBtn = document.getElementById('addAttributeLineBtn');

            const variantsBody = document.getElementById('variantsBody');

            const productNameInput = document.getElementById('product_name');

            const genSaleInput = document.getElementById('general_sale_price');

            const genCostInput = document.getElementById('general_cost_price');

            const matrixBadge = document.getElementById('matrixVariantCountBadge');



            // 29 Master Attributes matching Image 2 screenshot exactly with rich preset values

            let masterAttributes = [

                { name: 'Brand', display_type: 'Radio', creation: 'Instantly', default_values: ['Kent', 'Standard'] },

                { name: 'gender', display_type: 'Radio', creation: 'Instantly', default_values: ['Men', 'Women', 'Unisex', 'Kids'] },

                { name: 'manufacturer', display_type: 'Radio', creation: 'Instantly', default_values: ['Local', 'Imported'] },

                { name: 'age group', display_type: 'Radio', creation: 'Instantly', default_values: ['Adult', 'Teen', 'Kids', 'Infant'] },

                { name: 'Wictor Blue', display_type: 'Multi-checkbox', creation: 'Never', default_values: ['Default'] },

                { name: 'Shoes size', display_type: 'Pills', creation: 'Never', default_values: ['6', '7', '8', '9', '10', '11', '12'] },

                { name: 'Sale Description', display_type: 'Radio', creation: 'Dynamically', default_values: ['Standard', 'Promo', 'Clearance'] },

                { name: 'Attribute', display_type: 'Radio', creation: 'Dynamically', default_values: ['Option 1', 'Option 2', 'Option 3'] },

                { name: 'Color', display_type: 'Color', creation: 'Instantly', default_values: ['White', 'Black', 'Blue', 'Red', 'Green', 'Yellow', 'Silver', 'Gold'] },

                { name: 'Size', display_type: 'Pills', creation: 'Instantly', default_values: ['1/2', '3/4', '3/8', '1', '1 1/4', '1 1/2', '2', '2 1/2', '3'] },

                { name: 'Material', display_type: 'Select', creation: 'Instantly', default_values: ['Steel', 'Stainless Steel', 'Brass', 'Iron', 'Aluminum', 'Plastic', 'Wood'] },

                { name: 'Finish', display_type: 'Radio', creation: 'Dynamically', default_values: ['Zinc Plated', 'Black Oxide', 'Polished', 'Chrome', 'Nickel', 'Matte'] },

                { name: 'Weight', display_type: 'Radio', creation: 'Never', default_values: ['50g', '100g', '250g', '500g', '1kg', '5kg'] },

                { name: 'Dimensions', display_type: 'Radio', creation: 'Never', default_values: ['Small', 'Medium', 'Large', 'XL'] },

                { name: 'Style', display_type: 'Radio', creation: 'Dynamically', default_values: ['Standard', 'Modern', 'Classic', 'Heavy Duty'] },

                { name: 'Pattern', display_type: 'Radio', creation: 'Instantly', default_values: ['Plain', 'Striped', 'Textured'] },

                { name: 'Capacity', display_type: 'Radio', creation: 'Never', default_values: ['100ml', '250ml', '500ml', '1L', '5L'] },

                { name: 'Grade', display_type: 'Radio', creation: 'Instantly', default_values: ['Grade 2', 'Grade 5', 'Grade 8', 'Class 8.8', 'Class 10.9', 'Class 12.9', 'A2-70', 'A4-80'] },

                { name: 'Warranty', display_type: 'Radio', creation: 'Never', default_values: ['No Warranty', '6 Months', '1 Year', '2 Years', '5 Years'] },

                { name: 'Power', display_type: 'Radio', creation: 'Never', default_values: ['100W', '250W', '500W', '1000W'] },

                { name: 'Voltage', display_type: 'Radio', creation: 'Never', default_values: ['12V', '24V', '110V', '220V', '240V'] },

                { name: 'Packaging', display_type: 'Radio', creation: 'Never', default_values: ['Box', 'Packet', 'Carton', 'Bag', 'Roll'] },

                { name: 'Series', display_type: 'Radio', creation: 'Dynamically', default_values: ['Series A', 'Series B', 'Series Pro', 'Series Max'] },

                { name: 'Thickness', display_type: 'Radio', creation: 'Instantly', default_values: ['0.5mm', '1mm', '1.5mm', '2mm', '3mm', '4mm', '5mm'] },

                { name: 'Length', display_type: 'Radio', creation: 'Never', default_values: ['1/2', '3/4', '1', '1 1/4', '1 1/2', '2', '2 1/2', '3', '4'] },

                { name: 'Model Year', display_type: 'Radio', creation: 'Never', default_values: ['2022', '2023', '2024', '2025', '2026'] },

                { name: 'Fabric', display_type: 'Radio', creation: 'Instantly', default_values: ['Cotton', 'Polyester', 'Wool', 'Silk', 'Nylon'] },

                { name: 'Fit Type', display_type: 'Pills', creation: 'Instantly', default_values: ['Regular', 'Slim', 'Loose', 'Comfort'] },

                { name: 'Origin Country', display_type: 'Radio', creation: 'Never', default_values: ['Pakistan', 'China', 'Japan', 'Germany', 'USA', 'Taiwan'] }

            ];



            // Helper to fetch all known/preset values for an attribute name

            function getAttributeDefaultValues(attrName) {

                if (!attrName) return [];

                const clean = attrName.toLowerCase().trim();

                const found = masterAttributes.find(a => a.name.toLowerCase() === clean);

                if (found && Array.isArray(found.default_values) && found.default_values.length > 0) {

                    return [...found.default_values];

                }

                if (clean.includes('size')) {

                    return ['1/2', '3/4', '3/8', '1', '1 1/4', '1 1/2', '2', '2 1/2', '3'];

                }

                if (clean.includes('length')) {

                    return ['1/2', '3/4', '1', '1 1/4', '1 1/2', '2', '2 1/2', '3', '4'];

                }

                if (clean.includes('color') || clean.includes('colour')) {

                    return ['White', 'Black', 'Blue', 'Red', 'Green', 'Yellow', 'Silver', 'Gold'];

                }

                if (clean.includes('finish')) {

                    return ['Zinc Plated', 'Black Oxide', 'Polished', 'Chrome', 'Nickel', 'Matte'];

                }

                if (clean.includes('material')) {

                    return ['Steel', 'Stainless Steel', 'Brass', 'Iron', 'Aluminum', 'Plastic', 'Wood'];

                }

                if (clean.includes('grade')) {

                    return ['Grade 2', 'Grade 5', 'Grade 8', 'Class 8.8', 'Class 10.9', 'Class 12.9', 'A2-70', 'A4-80'];

                }

                if (clean.includes('thickness')) {

                    return ['0.5mm', '1mm', '1.5mm', '2mm', '3mm', '4mm', '5mm'];

                }

                return [];

            }

            window.getAttributeDefaultValues = getAttributeDefaultValues;



            // Load master attributes from MySQL Database

            async function fetchMasterAttributes() {

                try {

                    const resp = await fetch("{{ route('product.attributes.index') }}", {

                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }

                    });

                    const res = await resp.json();

                    if (res.status === 'success' && Array.isArray(res.data) && res.data.length > 0) {

                        masterAttributes = res.data;

                        if (typeof renderModalAttributes === 'function') {

                            renderModalAttributes(document.getElementById('modalAttrSearchInput')?.value || '');

                        }

                    }

                } catch (e) {

                    console.warn('Could not load master attributes from database:', e);

                }

            }

            fetchMasterAttributes();



            // Persist inline attribute value to database

            function saveAttributeValueToDb(attrName, valName) {

                if (!attrName || !valName) return;

                const cleanAttr = attrName.trim();

                const cleanVal = valName.trim();

                if (!cleanAttr || !cleanVal) return;



                let m = masterAttributes.find(a => a.name.toLowerCase() === cleanAttr.toLowerCase());

                if (m && Array.isArray(m.default_values)) {

                    if (!m.default_values.map(x => x.toLowerCase()).includes(cleanVal.toLowerCase())) {

                        m.default_values.push(cleanVal);

                    }

                }



                fetch(`/product-attributes/${encodeURIComponent(cleanAttr)}/values`, {

                    method: 'POST',

                    headers: {

                        'Content-Type': 'application/json',

                        'X-CSRF-TOKEN': '{{ csrf_token() }}',

                        'Accept': 'application/json',

                        'X-Requested-With': 'XMLHttpRequest'

                    },

                    body: JSON.stringify({ value: cleanVal, attribute_name: cleanAttr })

                }).catch(err => console.warn('Attribute value auto-save notice:', err));

            }

            window.saveAttributeValueToDb = saveAttributeValueToDb;



            let activeTargetRow = null; // Currently targeted attribute line for search / selection

            let editingMasterAttr = null; // Currently edited master attribute (null when creating new)

            let editingRowTarget = null; // Currently edited attribute row (null when editing from master modal)



            // Sleek Toast / Alert for Duplicate & System Messages

            function showSmallAlert(msg, type = 'warning') {

                if (typeof Swal !== 'undefined') {

                    const Toast = Swal.mixin({

                        toast: true,

                        position: 'top-end',

                        showConfirmButton: false,

                        timer: 2600,

                        timerProgressBar: true,

                        background: '#212530',

                        color: '#ffffff',

                        iconColor: type === 'warning' ? '#f59e0b' : (type === 'info' ? '#38bdf8' : '#10b981'),

                        didOpen: (toast) => {

                            toast.addEventListener('mouseenter', Swal.stopTimer);

                            toast.addEventListener('mouseleave', Swal.resumeTimer);

                        }

                    });

                    Toast.fire({

                        icon: type,

                        title: msg

                    });

                    return;

                }



                // Fallback floating toast banner

                let toast = document.getElementById('smallAlertToast');

                if (!toast) {

                    toast = document.createElement('div');

                    toast.id = 'smallAlertToast';

                    toast.style.cssText = 'position: fixed; top: 24px; right: 24px; z-index: 99999999; background: #212530; color: #ffffff; padding: 10px 18px; border-radius: 6px; box-shadow: 0 10px 30px rgba(0,0,0,0.55); font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; border-left: 4px solid #f59e0b; transition: opacity 0.2s, transform 0.2s;';

                    document.body.appendChild(toast);

                }

                toast.style.borderLeftColor = type === 'warning' ? '#f59e0b' : (type === 'info' ? '#38bdf8' : '#10b981');

                toast.innerHTML = `<i class="fas fa-exclamation-circle" style="color: ${type === 'warning' ? '#f59e0b' : '#38bdf8'}"></i> <span>${msg}</span>`;

                toast.style.display = 'flex';

                toast.style.opacity = '1';

                toast.style.transform = 'translateY(0)';

                setTimeout(() => {

                    toast.style.opacity = '0';

                    toast.style.transform = 'translateY(-10px)';

                    setTimeout(() => { toast.style.display = 'none'; }, 200);

                }, 2400);

            }

            window.showSmallAlert = showSmallAlert;



            // Check if attribute name is already used in another row in attributesConfigTable

            function isAttributeDuplicateInRows(attrName, currentRow = null) {

                if (!attrName) return false;

                const clean = attrName.toLowerCase().trim();

                const allRows = attributesConfigBody ? attributesConfigBody.querySelectorAll('.attr-row') : [];

                for (let r of allRows) {

                    if (currentRow && r === currentRow) continue;

                    const val = r.querySelector('.attr-name-input')?.value?.toLowerCase().trim();

                    if (val && val === clean) {

                        return true;

                    }

                }

                return false;

            }



            function renderModalAttributes(filterQuery = '') {

                const tbody = document.getElementById('modalAttrTableBody');

                const pagInfo = document.getElementById('attrPaginationInfo');

                if (!tbody) return;

                tbody.innerHTML = '';



                const q = (filterQuery || '').toLowerCase().trim();

                const filtered = masterAttributes.filter(a =>

                    !q || a.name.toLowerCase().includes(q) || a.display_type.toLowerCase().includes(q) || a.creation.toLowerCase().includes(q)

                );



                if (pagInfo) {

                    pagInfo.textContent = `1-${filtered.length} / ${masterAttributes.length}`;

                }



                if (filtered.length === 0) {

                    tbody.innerHTML = `

                        <tr>

                            <td colspan="5" class="text-center py-4" style="font-size: 13px; color: #94a3b8; background-color: #212530 !important;">

                                No attribute found matching "<b>${filterQuery}</b>". Click <b>Create New</b> to add it.

                            </td>

                        </tr>

                    `;

                    return;

                }



                filtered.forEach(attr => {

                    const tr = document.createElement('tr');

                    tr.style.cursor = 'pointer';

                    const currentVal = activeTargetRow?.querySelector('.attr-name-input')?.value?.trim() || '';

                    if (currentVal && currentVal.toLowerCase() === attr.name.toLowerCase()) {

                        tr.className = 'active-row';

                    }



                    tr.innerHTML = `

                        <td class="text-center" style="width: 42px; background: inherit !important; border-bottom: 1px solid #2a313e !important;">

                            <span class="attr-modal-grip" style="color: #64748b !important;"><i class="fas fa-grip-vertical"></i></span>

                        </td>

                        <td class="attr-col-name" style="background: inherit !important; color: #ffffff !important; font-weight: 500; font-size: 13px; border-bottom: 1px solid #2a313e !important;">${attr.name}</td>

                        <td class="attr-col-meta" style="background: inherit !important; color: #94a3b8 !important; font-size: 13px; border-bottom: 1px solid #2a313e !important;">${attr.display_type}</td>

                        <td class="attr-col-meta" style="background: inherit !important; color: #94a3b8 !important; font-size: 13px; border-bottom: 1px solid #2a313e !important;">${attr.creation}</td>

                        <td class="text-end" style="background: inherit !important; border-bottom: 1px solid #2a313e !important; padding: 6px 14px; width: 90px;">

                            <button type="button" class="btn btn-sm p-0 me-2 btn-edit-master-attr" style="background: transparent; border: none; color: #94a3b8; font-size: 13px;" title="Edit attribute"><i class="fas fa-pen"></i></button>

                            <button type="button" class="btn btn-sm p-0 btn-delete-master-attr" style="background: transparent; border: none; color: #94a3b8; font-size: 13px;" title="Delete attribute"><i class="fas fa-trash-alt"></i></button>

                        </td>

                    `;



                    // Row selection

                    tr.addEventListener('click', function(e) {

                        if (e.target.closest('.btn-edit-master-attr') || e.target.closest('.btn-delete-master-attr')) return;

                        if (isAttributeDuplicateInRows(attr.name, activeTargetRow)) {

                            showSmallAlert('attribute name exist.', 'warning');

                            return;

                        }

                        selectAttributeForActiveRow(attr.name);

                    });



                    // Edit master attribute

                    tr.querySelector('.btn-edit-master-attr').addEventListener('click', function(e) {

                        e.stopPropagation();

                        hideSearchAttrModal();

                        setTimeout(() => {

                            showCreateAttributeModal(activeTargetRow, attr);

                        }, 120);

                    });



                    // Delete master attribute

                    tr.querySelector('.btn-delete-master-attr').addEventListener('click', function(e) {

                        e.stopPropagation();

                        Swal.fire({

                            title: 'Delete Attribute?',

                            text: `Are you sure you want to delete "${attr.name}" from attributes list?`,

                            icon: 'warning',

                            showCancelButton: true,

                            confirmButtonColor: '#ef4444',

                            cancelButtonColor: '#334155',

                            confirmButtonText: 'Yes, Delete'

                        }).then((result) => {

                            if (result.isConfirmed) {

                                const deleteUrl = attr.id ? `/product-attributes/${attr.id}` : `/product-attributes/${encodeURIComponent(attr.name)}`;

                                fetch(deleteUrl, {

                                    method: 'DELETE',

                                    headers: {

                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',

                                        'Accept': 'application/json',

                                        'X-Requested-With': 'XMLHttpRequest'

                                    }

                                }).catch(e => console.warn('Attribute delete request:', e));



                                masterAttributes = masterAttributes.filter(a => a.name.toLowerCase() !== attr.name.toLowerCase());

                                renderModalAttributes(modalAttrSearchInput ? modalAttrSearchInput.value : '');

                                showSmallAlert(`Attribute "${attr.name}" deleted.`, 'info');

                            }

                        });

                    });



                    tbody.appendChild(tr);

                });

            }



            window.showSearchAttrModal = function(targetRow) {

                if (targetRow) activeTargetRow = targetRow;

                const modalEl = document.getElementById('searchAttributeModal');

                if (!modalEl) {

                    console.error('searchAttributeModal not found!');

                    return;

                }



                // Move modal to body to prevent stacking context or transform clipping

                if (modalEl.parentElement !== document.body) {

                    document.body.appendChild(modalEl);

                }



                const searchInp = document.getElementById('modalAttrSearchInput');

                const panel = document.getElementById('modalCreateAttrPanel');

                if (searchInp) searchInp.value = '';

                if (panel) panel.style.display = 'none';



                renderModalAttributes();



                let opened = false;



                // 1. Try jQuery modal (standard AdminLTE / Bootstrap 4 in Kent Hardware)

                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    try {

                        jQuery(modalEl).modal('show');

                        opened = true;

                    } catch (err) {

                        console.warn('jQuery modal show failed:', err);

                    }

                }



                // 2. Try Bootstrap 5

                if (!opened && typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                    try {

                        let inst = (typeof bootstrap.Modal.getInstance === 'function')

                            ? bootstrap.Modal.getInstance(modalEl)

                            : null;

                        if (!inst) inst = new bootstrap.Modal(modalEl);

                        inst.show();

                        opened = true;

                    } catch (err) {

                        console.warn('Bootstrap 5 modal show failed:', err);

                    }

                }



                // 3. Fallback: Pure CSS/JS Guaranteed Display (Never fails)

                if (!opened) {

                    modalEl.classList.add('show');

                    modalEl.style.display = 'block';

                    modalEl.style.opacity = '1';

                    modalEl.removeAttribute('aria-hidden');

                    modalEl.setAttribute('aria-modal', 'true');

                    document.body.classList.add('modal-open');



                    let backdrop = document.querySelector('.attr-custom-backdrop');

                    if (!backdrop) {

                        backdrop = document.createElement('div');

                        backdrop.className = 'modal-backdrop fade show attr-custom-backdrop';

                        backdrop.style.cssText = 'position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.65); z-index: 9999990 !important;';

                        document.body.appendChild(backdrop);

                        backdrop.addEventListener('click', window.hideSearchAttrModal);

                    }

                }



                setTimeout(() => {

                    const inp = document.getElementById('modalAttrSearchInput');

                    if (inp) inp.focus();

                }, 200);

            };



            window.hideSearchAttrModal = function() {

                const modalEl = document.getElementById('searchAttributeModal');

                if (!modalEl) return;



                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    try { jQuery(modalEl).modal('hide'); } catch (e) {}

                }



                if (typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                    try {

                        const inst = (typeof bootstrap.Modal.getInstance === 'function')

                            ? bootstrap.Modal.getInstance(modalEl)

                            : null;

                        if (inst) inst.hide();

                    } catch (e) {}

                }



                modalEl.classList.remove('show');

                modalEl.style.display = 'none';

                modalEl.setAttribute('aria-hidden', 'true');

                modalEl.removeAttribute('aria-modal');

                document.body.classList.remove('modal-open');



                document.querySelectorAll('.attr-custom-backdrop').forEach(b => b.remove());

                setTimeout(() => {

                    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());

                    document.body.classList.remove('modal-open');

                }, 200);

            };



            if (modalAttrSearchInput) {

                modalAttrSearchInput.addEventListener('input', function() {

                    renderModalAttributes(this.value);

                });

            }



            function selectAttributeForActiveRow(attrName) {

                if (isAttributeDuplicateInRows(attrName, activeTargetRow)) {

                    showSmallAlert('attribute name exist.', 'warning');

                    return;

                }

                if (!activeTargetRow) {

                    activeTargetRow = attributesConfigBody.querySelector('.attr-row') || createAttributeRow('', []);

                }

                if (activeTargetRow) {

                    const attrInput = activeTargetRow.querySelector('.attr-name-input');

                    const tagInput = activeTargetRow.querySelector('.tag-input-field');

                    if (attrInput) {

                        attrInput.value = attrName;

                    }

                    hideSearchAttrModal();

                    if (tagInput) {

                        setTimeout(() => tagInput.focus(), 150);

                    }

                    syncAttributesToVariants();

                }

            }



            // -------------------------------------------------------------

            // Create / Edit Attribute Modal Handlers (Image 3 exact replica)

            // -------------------------------------------------------------

            const createAttrModalEl = document.getElementById('createAttributeModal');

            const createAttrModalTitle = document.getElementById('createAttrModalTitle');

            const createAttrNameInput = document.getElementById('createAttrNameInput');

            const createAttrDisplayType = document.getElementById('createAttrDisplayType');

            const createAttrAddLineBtn = document.getElementById('createAttrAddLineBtn');

            const createAttrValuesTableBody = document.getElementById('createAttrValuesTableBody');

            const saveCreateAttrBtn = document.getElementById('saveCreateAttrBtn');

            const discardCreateAttrBtn = document.getElementById('discardCreateAttrBtn');

            const createAttrFullscreenBtn = document.getElementById('createAttrFullscreenBtn');



            function toggleCreateAttrColumns() {

                const mode = createAttrDisplayType ? createAttrDisplayType.value : 'Radio';

                const isColor = (mode === 'Color');

                const isImage = (mode === 'Image');

                const isMultiCheckbox = (mode === 'Multi-checkbox');



                // If Multi-checkbox or Image is chosen, auto-select "Never" variant creation matching Images 5 & 6

                if (isMultiCheckbox || isImage) {

                    const neverRadio = document.querySelector('input[name="createAttrVariantCreation"][value="Never"]');

                    if (neverRadio) neverRadio.checked = true;

                }



                // Header & row columns

                const freetextCols = document.querySelectorAll('#createAttributeModal .create-attr-freetext-col');

                const colorCols = document.querySelectorAll('#createAttributeModal .create-attr-color-col');

                const imageCols = document.querySelectorAll('#createAttributeModal .create-attr-image-col');



                freetextCols.forEach(col => {

                    col.style.display = isMultiCheckbox ? 'none' : 'table-cell';

                });

                colorCols.forEach(col => {

                    col.style.display = isColor ? 'table-cell' : 'none';

                });

                imageCols.forEach(col => {

                    col.style.display = (isColor || isImage) ? 'table-cell' : 'none';

                });



                // If switching to Multi-checkbox or Image and table is empty, auto-add 1 line like Images 5 & 6

                if ((isMultiCheckbox || isImage) && createAttrValuesTableBody && createAttrValuesTableBody.children.length === 0) {

                    addCreateAttrValLine();

                }

            }

            window.toggleCreateAttrColumns = toggleCreateAttrColumns;



            if (createAttrDisplayType) {

                createAttrDisplayType.addEventListener('change', function() {

                    toggleCreateAttrColumns();

                });

            }



            function addCreateAttrValLine(valName = '', isFreeText = false, colorVal = '#3b82f6', extraPrice = '0.00', inUse = false, usedCount = 0, usedProducts = []) {
                if (!createAttrValuesTableBody) return;
                const mode = createAttrDisplayType ? createAttrDisplayType.value : 'Radio';
                const isColor = (mode === 'Color');
                const isImage = (mode === 'Image');
                const isMultiCheckbox = (mode === 'Multi-checkbox');
                const tr = document.createElement('tr');
                tr.className = 'create-val-row';
                if (inUse) tr.dataset.inUse = '1';

                const lockTooltip = inUse 
                    ? `Value is currently in use by ${usedCount} product(s). Deletion is restricted.` 
                    : 'Delete line';

                tr.innerHTML = `
                    <td style="width: 34px; padding: 6px 8px; text-align: center; color: #64748b;">
                        <span class="attr-modal-grip" style="cursor: grab; display: inline-flex; align-items: center; justify-content: center;">
                            <svg width="10" height="15" viewBox="0 0 10 15" fill="#64748b" style="display:inline-block; vertical-align:middle;">
                                <circle cx="2" cy="2.5" r="1.4"/>
                                <circle cx="8" cy="2.5" r="1.4"/>
                                <circle cx="2" cy="7.5" r="1.4"/>
                                <circle cx="8" cy="7.5" r="1.4"/>
                                <circle cx="2" cy="12.5" r="1.4"/>
                                <circle cx="8" cy="12.5" r="1.4"/>
                            </svg>
                        </span>
                    </td>
                    <td class="create-attr-val-col" style="padding: 6px 14px;">
                        <div class="d-flex align-items-center gap-1">
                            <input type="text" class="form-control form-control-sm val-name-input create-attr-val-field" placeholder="" value="${escapeHtml(valName)}" autocomplete="off">
                            ${inUse ? `<span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-1 py-1" style="font-size: 10px; white-space: nowrap;" title="In use by ${usedCount} product(s)"><i class="fas fa-lock"></i> ${usedCount}</span>` : ''}
                        </div>
                    </td>
                    <td class="create-attr-freetext-col" style="padding: 6px 14px; display: ${isMultiCheckbox ? 'none' : 'table-cell'};">
                        <input type="checkbox" class="val-freetext-check" ${isFreeText ? 'checked' : ''} style="accent-color: #00a09d; width: 16px; height: 16px; cursor: pointer; border-radius: 3px;">
                    </td>
                    <td class="create-attr-color-col" style="padding: 6px 14px; display: ${isColor ? 'table-cell' : 'none'};">
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" class="val-color-input" value="${colorVal}" style="width: 26px; height: 26px; padding: 0; border: none; border-radius: 50%; cursor: pointer; background: transparent;">
                            <span class="val-color-hex" style="font-size: 11.5px; color: #94a3b8; font-family: monospace;">${colorVal}</span>
                        </div>
                    </td>
                    <td class="create-attr-image-col" style="padding: 6px 14px; display: ${(isColor || isImage) ? 'table-cell' : 'none'};">
                        <label class="val-image-tile-btn mb-0" title="Upload Image" style="width: 34px; height: 30px; background: #ffffff; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; overflow: hidden; position: relative; border: 1px solid #cbd5e1; box-shadow: 0 1px 2px rgba(0,0,0,0.15);">
                            <svg width="22" height="18" viewBox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;">
                                <path d="M4 6H7L8.5 4H15.5L17 6H20C21.1 6 22 6.9 22 8V16C22 17.1 21.1 18 20 18H4C2.9 18 2 17.1 2 16V8C2 6.9 2.9 6 4 6Z" fill="#b0b8c4"/>
                                <circle cx="12" cy="12" r="3.5" fill="#ffffff"/>
                                <circle cx="12" cy="12" r="2.2" fill="#b0b8c4"/>
                                <circle cx="18" cy="14" r="4.5" fill="#ffffff"/>
                                <circle cx="18" cy="14" r="3.8" fill="#788292"/>
                                <path d="M18 12V16M16 14H20" stroke="#ffffff" stroke-width="1.2" stroke-linecap="round"/>
                            </svg>
                            <input type="file" class="val-image-input d-none" accept="image/*">
                        </label>
                    </td>
                    <td class="create-attr-price-col" style="padding: 6px 14px; text-align: right;">
                        <input type="number" step="0.01" class="form-control form-control-sm text-end val-price-input create-attr-price-field" value="${extraPrice}">
                    </td>
                    <td style="text-align: center; width: 36px; padding: 6px 8px;">
                        <button type="button" class="btn btn-sm p-0 delete-val-row-btn" data-in-use="${inUse ? '1' : '0'}" data-val="${escapeHtml(valName)}" data-count="${usedCount}" data-products="${escapeHtml(JSON.stringify(usedProducts))}" style="background: transparent; border: none; font-size: 13px; cursor: pointer; color: ${inUse ? '#f59e0b' : '#64748b'};" title="${lockTooltip}">
                            <i class="fas ${inUse ? 'fa-lock' : 'fa-trash-alt'}"></i>
                        </button>
                    </td>
                `;

                // Live color hex update
                const colorInp = tr.querySelector('.val-color-input');
                const colorHex = tr.querySelector('.val-color-hex');
                if (colorInp && colorHex) {
                    colorInp.addEventListener('input', function() {
                        colorHex.textContent = this.value;
                    });
                }

                // Check duplicate value on blur/change
                const valInp = tr.querySelector('.val-name-input');
                if (valInp) {
                    valInp.addEventListener('change', function() {
                        const val = this.value.trim();
                        if (!val) return;
                        let duplicates = 0;
                        document.querySelectorAll('#createAttrValuesTableBody .val-name-input').forEach(input => {
                            if (input.value.trim().toLowerCase() === val.toLowerCase()) duplicates++;
                        });
                        if (duplicates > 1) {
                            showSmallAlert('attribute value exist.', 'warning');
                        }
                    });
                }

                tr.querySelector('.delete-val-row-btn').addEventListener('click', async function(e) {
                    e.preventDefault();
                    const btn = this;
                    const currentVal = tr.querySelector('.val-name-input')?.value.trim() || valName;
                    const isValInUse = btn.dataset.inUse === '1' || inUse;

                    if (isValInUse) {
                        let prods = [];
                        try { prods = JSON.parse(btn.dataset.products || '[]'); } catch(err) { prods = usedProducts; }
                        const count = btn.dataset.count || usedCount || prods.length;
                        const prodList = (prods && prods.length > 0) 
                            ? `<div style="text-align: left; max-height: 120px; overflow-y: auto; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 12px; margin-top: 8px; font-size: 12px; color: #334155;"><b>Used in Product(s):</b><br>${prods.map(p => `• ${escapeHtml(p)}`).join('<br>')}</div>` 
                            : '';

                        Swal.fire({
                            icon: 'warning',
                            title: 'Cannot Delete Attribute Value',
                            html: `The attribute value "<b>${escapeHtml(currentVal)}</b>" is currently in use by <b>${count} product(s)</b>.${prodList}<br><br><span class="text-danger fw-semibold" style="font-size: 13px;">Deleting this value is restricted because it would corrupt existing products, variants, and transactions.</span><br><br><span class="text-muted" style="font-size: 12px;">Please remove this value from the products listed above before deleting it from master attributes.</span>`,
                            confirmButtonText: 'Understood',
                            confirmButtonColor: '#3085d6'
                        });
                        return;
                    }

                    // Live check against backend if attribute has ID and wasn't flagged yet
                    if (editingMasterAttr && editingMasterAttr.id && currentVal) {
                        try {
                            const resp = await fetch(`/product-attributes/${editingMasterAttr.id}/check-value-usage?value=${encodeURIComponent(currentVal)}`);
                            const data = await resp.json();
                            if (data.status === 'success' && data.in_use) {
                                btn.dataset.inUse = '1';
                                btn.dataset.count = data.count;
                                btn.dataset.products = JSON.stringify(data.products || []);
                                btn.style.color = '#f59e0b';
                                btn.innerHTML = '<i class="fas fa-lock"></i>';
                                const prodList = (data.products && data.products.length > 0) 
                                    ? `<div style="text-align: left; max-height: 120px; overflow-y: auto; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 12px; margin-top: 8px; font-size: 12px; color: #334155;"><b>Used in Product(s):</b><br>${data.products.map(p => `• ${escapeHtml(p)}`).join('<br>')}</div>` 
                                    : '';

                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Cannot Delete Attribute Value',
                                    html: `The attribute value "<b>${escapeHtml(currentVal)}</b>" is currently in use by <b>${data.count} product(s)</b>.${prodList}<br><br><span class="text-danger fw-semibold" style="font-size: 13px;">Deleting this value is restricted because it would corrupt existing products, variants, and transactions.</span>`,
                                    confirmButtonText: 'Understood',
                                    confirmButtonColor: '#3085d6'
                                });
                                return;
                            }
                        } catch(err) {
                            console.warn('Live usage check error:', err);
                        }
                    }

                    tr.remove();
                });

                createAttrValuesTableBody.appendChild(tr);
                setTimeout(() => {
                    const inp = tr.querySelector('.val-name-input');
                    if (inp && !valName) inp.focus();
                }, 50);
            }
            window.addCreateAttrValLine = addCreateAttrValLine;



            if (createAttrAddLineBtn) {

                createAttrAddLineBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    addCreateAttrValLine();

                });

            }



            window.showCreateAttributeModal = function(targetRow = null, editAttrObj = null) {

                editingRowTarget = targetRow || null;

                editingMasterAttr = editAttrObj || null;

                if (targetRow) activeTargetRow = targetRow;



                const modalEl = document.getElementById('createAttributeModal');

                if (!modalEl) return;



                if (modalEl.parentElement !== document.body) {

                    document.body.appendChild(modalEl);

                }



                if (createAttrValuesTableBody) createAttrValuesTableBody.innerHTML = '';



                // Configure for Edit vs Create Mode

                if (editAttrObj) {

                    if (createAttrModalTitle) createAttrModalTitle.textContent = `Edit Attribute: ${editAttrObj.name}`;

                    if (saveCreateAttrBtn) saveCreateAttrBtn.textContent = 'Save Changes';

                    if (createAttrNameInput) createAttrNameInput.value = editAttrObj.name || '';

                    if (createAttrDisplayType) createAttrDisplayType.value = editAttrObj.display_type || 'Radio';



                    const creationVal = editAttrObj.creation || 'Instantly';

                    const targetRadio = document.querySelector(`input[name="createAttrVariantCreation"][value="${creationVal}"]`);

                    if (targetRadio) targetRadio.checked = true;



                    // Load values: fetch all values belonging to this attribute

                    let valuesToLoad = [];

                    // 1. Current pills in target row (if any)

                    if (targetRow) {

                        const rowPills = Array.from(targetRow.querySelectorAll('.tag-pill')).map(p => p.dataset.val.trim()).filter(v => v);

                        rowPills.forEach(v => {

                            if (!valuesToLoad.map(x => x.toLowerCase()).includes(v.toLowerCase())) {

                                valuesToLoad.push(v);

                            }

                        });

                    }

                    // 2. Default/preset values for this attribute

                    const defaultVals = getAttributeDefaultValues(editAttrObj.name);

                    defaultVals.forEach(v => {

                        if (!valuesToLoad.map(x => x.toLowerCase()).includes(v.toLowerCase())) {

                            valuesToLoad.push(v);

                        }

                    });



                    // 3. Any values from attributeConfigurations

                    const attrCfg = getAttrConfig(editAttrObj.name);

                    if (attrCfg) {

                        for (const valKey in attrCfg) {

                            if (!valuesToLoad.map(x => x.toLowerCase()).includes(valKey.toLowerCase())) {

                                valuesToLoad.push(valKey);

                            }

                        }

                    }



                    if (valuesToLoad.length > 0) {
                        const master = masterAttributes.find(a => a.name.toLowerCase() === editAttrObj.name.toLowerCase() || (editAttrObj.id && a.id === editAttrObj.id));

                        valuesToLoad.forEach(v => {
                            // Check if extra price or custom color exists
                            const valCfg = getValConfig(attrCfg, v);
                            const extraPrice = valCfg && valCfg.extra_price ? parseFloat(valCfg.extra_price).toFixed(2) : '0.00';
                            let colorHex = '#3b82f6';
                            if (editAttrObj.display_type === 'Color') {
                                const vClean = v.toLowerCase();
                                if (vClean.includes('white')) colorHex = '#ffffff';
                                else if (vClean.includes('black')) colorHex = '#000000';
                                else if (vClean.includes('red')) colorHex = '#ef4444';
                                else if (vClean.includes('blue')) colorHex = '#3b82f6';
                                else if (vClean.includes('green')) colorHex = '#10b981';
                                else if (vClean.includes('yellow')) colorHex = '#eab308';
                                else if (vClean.includes('silver')) colorHex = '#94a3b8';
                                else if (vClean.includes('gold')) colorHex = '#f59e0b';
                            }

                            let inUse = false;
                            let usedCount = 0;
                            let usedProducts = [];
                            if (master && Array.isArray(master.values_detail)) {
                                const vd = master.values_detail.find(d => d.value.toLowerCase().trim() === v.toLowerCase().trim());
                                if (vd) {
                                    inUse = !!vd.in_use;
                                    usedCount = vd.used_count || 0;
                                    usedProducts = vd.used_products || [];
                                }
                            }

                            addCreateAttrValLine(v, false, colorHex, extraPrice, inUse, usedCount, usedProducts);
                        });
                    } else {
                        addCreateAttrValLine();
                    }

                } else {

                    if (createAttrModalTitle) createAttrModalTitle.textContent = 'Create Attribute';

                    if (saveCreateAttrBtn) saveCreateAttrBtn.textContent = 'Save';

                    if (createAttrNameInput) createAttrNameInput.value = '';

                    if (createAttrDisplayType) createAttrDisplayType.value = 'Radio';

                    const instRadio = document.querySelector('input[name="createAttrVariantCreation"][value="Instantly"]');

                    if (instRadio) instRadio.checked = true;

                }



                toggleCreateAttrColumns();



                let opened = false;

                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    try {

                        jQuery(modalEl).modal('show');

                        opened = true;

                    } catch (err) {}

                }

                if (!opened && typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                    try {

                        let inst = (typeof bootstrap.Modal.getInstance === 'function')

                            ? bootstrap.Modal.getInstance(modalEl) : null;

                        if (!inst) inst = new bootstrap.Modal(modalEl);

                        inst.show();

                        opened = true;

                    } catch (err) {}

                }

                if (!opened) {

                    modalEl.classList.add('show');

                    modalEl.style.display = 'block';

                    modalEl.style.opacity = '1';

                    modalEl.removeAttribute('aria-hidden');

                    modalEl.setAttribute('aria-modal', 'true');

                    document.body.classList.add('modal-open');



                    let backdrop = document.querySelector('.attr-create-custom-backdrop');

                    if (!backdrop) {

                        backdrop = document.createElement('div');

                        backdrop.className = 'modal-backdrop fade show attr-create-custom-backdrop';

                        backdrop.style.cssText = 'position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); z-index: 9999995 !important;';

                        document.body.appendChild(backdrop);

                        backdrop.addEventListener('click', window.hideCreateAttributeModal);

                    }

                }



                setTimeout(() => {

                    if (createAttrNameInput) createAttrNameInput.focus();

                }, 150);

            };



            window.hideCreateAttributeModal = function() {

                const modalEl = document.getElementById('createAttributeModal');

                if (!modalEl) return;



                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    try { jQuery(modalEl).modal('hide'); } catch (e) {}

                }

                if (typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                    try {

                        const inst = (typeof bootstrap.Modal.getInstance === 'function')

                            ? bootstrap.Modal.getInstance(modalEl) : null;

                        if (inst) inst.hide();

                    } catch (e) {}

                }



                modalEl.classList.remove('show');

                modalEl.style.display = 'none';

                modalEl.setAttribute('aria-hidden', 'true');

                modalEl.removeAttribute('aria-modal');

                document.body.classList.remove('modal-open');



                document.querySelectorAll('.attr-create-custom-backdrop').forEach(b => b.remove());

                setTimeout(() => {

                    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());

                    document.body.classList.remove('modal-open');

                }, 200);



                editingMasterAttr = null;

                editingRowTarget = null;

            };



            // Toggle Fullscreen in Create Attribute Modal

            if (createAttrFullscreenBtn) {

                createAttrFullscreenBtn.addEventListener('click', function() {

                    const dlg = document.getElementById('createAttrModalDialog');

                    if (dlg) {

                        dlg.classList.toggle('modal-fullscreen');

                    }

                });

            }



            // Click "Create New" in Search: Attribute Modal -> opens Create Attribute Modal

            const modalCreateNewAttrBtn = document.getElementById('modalCreateNewAttrBtn');

            if (modalCreateNewAttrBtn) {

                modalCreateNewAttrBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    e.stopPropagation();

                    window.hideSearchAttrModal();

                    setTimeout(() => {

                        window.showCreateAttributeModal(activeTargetRow, null);

                    }, 120);

                });

            }



            // Click "Discard" in Create Attribute Modal -> returns to Search: Attribute Modal

            if (discardCreateAttrBtn) {

                discardCreateAttrBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    window.hideCreateAttributeModal();

                    setTimeout(() => {

                        window.showSearchAttrModal(activeTargetRow);

                    }, 120);

                });

            }



            // Click "Save" in Create/Edit Attribute Modal (Persists directly to Database)

            if (saveCreateAttrBtn) {

                saveCreateAttrBtn.addEventListener('click', async function() {

                    const name = createAttrNameInput ? createAttrNameInput.value.trim() : '';

                    if (!name) {

                        showSmallAlert('Attribute name is required!', 'warning');

                        if (createAttrNameInput) createAttrNameInput.focus();

                        return;

                    }



                    // 1. Check Duplicate Attribute Name

                    if (!editingMasterAttr) {

                        const exists = masterAttributes.some(a => a.name.toLowerCase() === name.toLowerCase());

                        if (exists) {

                            showSmallAlert('attribute name exist.', 'warning');

                            if (createAttrNameInput) createAttrNameInput.focus();

                            return;

                        }

                    } else {

                        const oldName = editingMasterAttr.name;

                        if (name.toLowerCase() !== oldName.toLowerCase()) {

                            const exists = masterAttributes.some(a => a.name.toLowerCase() === name.toLowerCase());

                            if (exists) {

                                showSmallAlert('attribute name exist.', 'warning');

                                if (createAttrNameInput) createAttrNameInput.focus();

                                return;

                            }

                        }

                    }



                    // 2. Check Duplicate Values in Table

                    const enteredVals = [];

                    let hasValDuplicate = false;

                    const rows = document.querySelectorAll('#createAttrValuesTableBody .create-val-row');

                    for (let tr of rows) {

                        const inp = tr.querySelector('.val-name-input');

                        const v = inp ? inp.value.trim() : '';

                        if (v) {

                            if (enteredVals.map(x => x.toLowerCase()).includes(v.toLowerCase())) {

                                hasValDuplicate = true;

                                if (inp) inp.focus();

                                break;

                            }

                            enteredVals.push(v);

                        }

                    }



                    if (hasValDuplicate) {

                        showSmallAlert('attribute value exist.', 'warning');

                        return;

                    }



                    const displayType = createAttrDisplayType ? createAttrDisplayType.value : 'Radio';

                    const creation = document.querySelector('input[name="createAttrVariantCreation"]:checked')?.value || 'Instantly';



                    const saveBtn = saveCreateAttrBtn;

                    const origBtnText = saveBtn.innerHTML;

                    saveBtn.disabled = true;

                    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';



                    const isEdit = !!(editingMasterAttr && (editingMasterAttr.id || masterAttributes.some(a => a.name.toLowerCase() === (editingMasterAttr.name || '').toLowerCase())));
                    const oldName = (editingMasterAttr && editingMasterAttr.name) ? editingMasterAttr.name : '';
                    let targetUrl = '{{ route("product.attributes.store") }}';
                    let reqMethod = 'POST';

                    if (editingMasterAttr && editingMasterAttr.id) {
                        targetUrl = `/product-attributes/${editingMasterAttr.id}`;
                        reqMethod = 'PUT';
                    } else if (editingMasterAttr && oldName) {
                        const foundMaster = masterAttributes.find(a => a.name.toLowerCase() === oldName.toLowerCase());
                        if (foundMaster && foundMaster.id) {
                            targetUrl = `/product-attributes/${foundMaster.id}`;
                            reqMethod = 'PUT';
                        } else {
                            targetUrl = '{{ route("product.attributes.store") }}';
                            reqMethod = 'POST';
                        }
                    }



                    try {

                        const resp = await fetch(targetUrl, {

                            method: reqMethod,

                            headers: {

                                'Content-Type': 'application/json',

                                'X-CSRF-TOKEN': '{{ csrf_token() }}',

                                'Accept': 'application/json',

                                'X-Requested-With': 'XMLHttpRequest'

                            },

                            body: JSON.stringify({

                                name: name,

                                display_type: displayType,

                                creation: creation,

                                values: enteredVals

                            })

                        });



                        const res = await resp.json().catch(() => ({}));

                        if (!resp.ok || res.status === 'error') {

                            throw new Error(res.message || 'Failed to save attribute in database.');

                        }



                        const savedAttr = res.attribute || { name, display_type: displayType, creation, default_values: enteredVals };



                        if (isEdit) {

                            // EDIT MODE: Update existing attribute

                            const idx = masterAttributes.findIndex(a => a.name.toLowerCase() === oldName.toLowerCase() || (editingMasterAttr.id && a.id === editingMasterAttr.id));

                            if (idx !== -1) {

                                masterAttributes[idx] = Object.assign(masterAttributes[idx], savedAttr);

                            }



                            if (oldName.toLowerCase() !== name.toLowerCase() && attributeConfigurations[oldName]) {

                                attributeConfigurations[name] = attributeConfigurations[oldName];

                                delete attributeConfigurations[oldName];

                            }



                            const rowToUpdate = editingRowTarget || (activeTargetRow && activeTargetRow.querySelector('.attr-name-input')?.value.toLowerCase() === oldName.toLowerCase() ? activeTargetRow : null);

                            if (rowToUpdate) {

                                const attrInput = rowToUpdate.querySelector('.attr-name-input');

                                const valuesBox = rowToUpdate.querySelector('.values-tag-box');

                                const tagInput = rowToUpdate.querySelector('.tag-input-field');



                                if (attrInput) attrInput.value = name;



                                if (valuesBox && tagInput) {

                                    valuesBox.querySelectorAll('.tag-pill').forEach(p => p.remove());

                                    enteredVals.forEach(v => {

                                        const pill = document.createElement('span');

                                        pill.className = 'tag-pill';

                                        pill.dataset.val = v;

                                        pill.innerHTML = `<span>${v}</span><span class="remove-tag">&times;</span>`;

                                        pill.querySelector('.remove-tag').addEventListener('click', function(e) {

                                            e.stopPropagation();

                                            pill.remove();

                                            syncAttributesToVariants();

                                        });

                                        valuesBox.insertBefore(pill, tagInput);

                                    });

                                    tagInput.placeholder = enteredVals.length > 0 ? '' : 'List of possible values (e.g. Blue, Green, White, ... )';

                                }

                            }



                            syncAttributesToVariants();

                            window.hideCreateAttributeModal();

                            renderModalAttributes(modalAttrSearchInput ? modalAttrSearchInput.value : '');

                            showSmallAlert(`Attribute "${name}" updated successfully in database!`, 'success');



                        } else {

                            // CREATE MODE: Add new attribute

                            masterAttributes.unshift(savedAttr);



                            if (!activeTargetRow) {

                                activeTargetRow = attributesConfigBody.querySelector('.attr-row') || createAttributeRow('', []);

                            }



                            if (activeTargetRow) {

                                if (isAttributeDuplicateInRows(name, activeTargetRow)) {

                                    showSmallAlert('attribute name exist in another row.', 'warning');

                                } else {

                                    const attrInput = activeTargetRow.querySelector('.attr-name-input');

                                    const valuesBox = activeTargetRow.querySelector('.values-tag-box');

                                    const tagInput = activeTargetRow.querySelector('.tag-input-field');



                                    if (attrInput) attrInput.value = name;



                                    if (enteredVals.length > 0 && valuesBox && tagInput) {

                                        enteredVals.forEach(v => {

                                            const currentPills = Array.from(valuesBox.querySelectorAll('.tag-pill')).map(p => (p.dataset.val || '').toLowerCase().trim());

                                            if (!currentPills.includes(v.toLowerCase().trim())) {

                                                const pill = document.createElement('span');

                                                pill.className = 'tag-pill';

                                                pill.dataset.val = v;

                                                pill.innerHTML = `<span>${v}</span><span class="remove-tag">&times;</span>`;

                                                pill.querySelector('.remove-tag').addEventListener('click', function(e) {

                                                    e.stopPropagation();

                                                    pill.remove();

                                                    syncAttributesToVariants();

                                                });

                                                valuesBox.insertBefore(pill, tagInput);

                                                tagInput.placeholder = '';

                                            }

                                        });

                                    }

                                    syncAttributesToVariants();

                                }

                            }



                            window.hideCreateAttributeModal();

                            renderModalAttributes(modalAttrSearchInput ? modalAttrSearchInput.value : '');

                            showSmallAlert(`Attribute "${name}" saved to database successfully!`, 'success');

                        }



                    } catch (err) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Cannot Save Attribute',
                            html: err.message || 'An error occurred while saving attribute.',
                            confirmButtonColor: '#3085d6'
                        });
                        if (createAttrNameInput) createAttrNameInput.focus();

                    } finally {

                        saveBtn.disabled = false;

                        saveBtn.innerHTML = origBtnText;

                    }

                });

            }



            // Dismiss modal handlers

            document.querySelectorAll('.btn-close-attr-modal, #modalCloseAttrBtn').forEach(btn => {

                btn.addEventListener('click', hideSearchAttrModal);

            });



            // Click on modal backdrop / dark background to dismiss

            const searchAttrModalEl = document.getElementById('searchAttributeModal');

            if (searchAttrModalEl) {

                searchAttrModalEl.addEventListener('click', function(e) {

                    if (e.target === searchAttrModalEl) {

                        window.hideSearchAttrModal();

                    }

                });

            }



            if (createAttrModalEl) {

                createAttrModalEl.addEventListener('click', function(e) {

                    if (e.target === createAttrModalEl) {

                        window.hideCreateAttributeModal();

                    }

                });

            }



            // Escape key dismisses modal

            document.addEventListener('keydown', function(e) {

                if (e.key === 'Escape') {

                    const c = document.getElementById('createAttributeModal');

                    if (c && (c.classList.contains('show') || c.style.display === 'block')) {

                        window.hideCreateAttributeModal();

                        return;

                    }

                    const m = document.getElementById('searchAttributeModal');

                    if (m && (m.classList.contains('show') || m.style.display === 'block')) {

                        window.hideSearchAttrModal();

                    }

                }

            });



            // Global floating dropdown attached directly to body to avoid ANY table clipping

            let globalAttrDropdown = document.getElementById('globalAttrDropdownMenu');

            if (!globalAttrDropdown) {

                globalAttrDropdown = document.createElement('ul');

                globalAttrDropdown.id = 'globalAttrDropdownMenu';

                globalAttrDropdown.className = 'attr-dropdown-menu';

                globalAttrDropdown.style.cssText = 'position: fixed !important; z-index: 999999 !important; display: none; max-height: 280px; overflow-y: auto; background: #222736 !important; border: 1px solid #384252 !important; border-radius: 4px; box-shadow: 0 14px 35px rgba(0,0,0,0.6) !important; margin: 0; padding: 4px 0; list-style: none;';

                document.body.appendChild(globalAttrDropdown);

            }



            function positionGlobalDropdown(inputEl) {

                if (!inputEl || !globalAttrDropdown) return;

                const rect = inputEl.getBoundingClientRect();

                globalAttrDropdown.style.top = (rect.bottom + 2) + 'px';

                globalAttrDropdown.style.left = rect.left + 'px';

                globalAttrDropdown.style.width = Math.max(rect.width, 280) + 'px';

            }



            function openAttrDropdown(inputEl, rowEl) {

                activeTargetRow = rowEl;

                positionGlobalDropdown(inputEl);

                buildDropdownItems(inputEl.value);

                globalAttrDropdown.style.display = 'block';

                globalAttrDropdown.classList.add('show');

            }



            function closeAttrDropdown() {

                if (globalAttrDropdown) {

                    globalAttrDropdown.style.display = 'none';

                    globalAttrDropdown.classList.remove('show');

                }

            }



            // Helper to build dropdown items in the global floating dropdown

            function buildDropdownItems(filterText = '') {

                if (!globalAttrDropdown) return;

                globalAttrDropdown.innerHTML = '';

                const q = (filterText || '').toLowerCase().trim();



                // If no filter, show top 8 popular attributes from image 1

                let listToShow = [];

                if (!q) {

                    listToShow = masterAttributes.slice(0, 8);

                } else {

                    listToShow = masterAttributes.filter(a => a.name.toLowerCase().includes(q)).slice(0, 10);

                }



                if (listToShow.length === 0) {

                    const noLi = document.createElement('li');

                    noLi.className = 'attr-dropdown-item text-muted';

                    noLi.style.cssText = 'padding: 6px 14px; font-size: 12.5px; cursor: default; color: #94a3b8;';

                    noLi.textContent = 'No matching attribute';

                    globalAttrDropdown.appendChild(noLi);

                } else {

                    listToShow.forEach(attr => {

                        const li = document.createElement('li');

                        li.className = 'attr-dropdown-item';

                        li.dataset.value = attr.name;

                        li.textContent = attr.name;

                        li.addEventListener('mousedown', function(e) {

                            e.preventDefault();

                            if (activeTargetRow) {

                                if (isAttributeDuplicateInRows(attr.name, activeTargetRow)) {

                                    showSmallAlert('attribute name exist.', 'warning');

                                    closeAttrDropdown();

                                    return;

                                }

                                const attrInput = activeTargetRow.querySelector('.attr-name-input');

                                const tagInput = activeTargetRow.querySelector('.tag-input-field');

                                if (attrInput) attrInput.value = attr.name;

                                closeAttrDropdown();

                                if (tagInput) setTimeout(() => tagInput.focus(), 60);

                                syncAttributesToVariants();

                            }

                        });

                        globalAttrDropdown.appendChild(li);

                    });

                }



                // Bottom link: Search more...

                const searchMoreLi = document.createElement('li');

                searchMoreLi.className = 'attr-dropdown-search-more';

                searchMoreLi.setAttribute('role', 'button');

                searchMoreLi.setAttribute('tabindex', '0');

                searchMoreLi.innerHTML = `<i class="fas fa-search me-1" style="font-size:11px;"></i> Search more...`;



                function handleSearchMoreClick(e) {

                    if (e) {

                        e.preventDefault();

                        e.stopPropagation();

                    }

                    const target = activeTargetRow;

                    closeAttrDropdown();

                    window.showSearchAttrModal(target);

                }



                searchMoreLi.addEventListener('mousedown', handleSearchMoreClick);

                searchMoreLi.addEventListener('click', handleSearchMoreClick);

                globalAttrDropdown.appendChild(searchMoreLi);

            }



            // Close global dropdown on outside click

            document.addEventListener('mousedown', function(e) {

                if (!e.target.closest('.attr-input-wrap') && !e.target.closest('#globalAttrDropdownMenu')) {

                    closeAttrDropdown();

                }

            });



            window.addEventListener('scroll', function() {

                if (globalAttrDropdown && globalAttrDropdown.style.display === 'block' && activeTargetRow) {

                    const attrInput = activeTargetRow.querySelector('.attr-name-input');

                    if (attrInput) positionGlobalDropdown(attrInput);

                }

            }, true);



            window.addEventListener('resize', function() {

                if (globalAttrDropdown && globalAttrDropdown.style.display === 'block' && activeTargetRow) {

                    const attrInput = activeTargetRow.querySelector('.attr-name-input');

                    if (attrInput) positionGlobalDropdown(attrInput);

                }

            });



            let attributeRowCount = 0;



            function createAttributeRow(defaultAttr = '', defaultVals = []) {

                attributeRowCount++;

                const rowId = 'attr_row_' + Date.now() + '_' + attributeRowCount;

                const tr = document.createElement('tr');

                tr.className = 'attr-row';

                tr.id = rowId;



                tr.innerHTML = `

                    <td class="text-center" style="width: 28px;">

                        <span class="attr-grip-handle" title="Drag to reorder"><i class="fas fa-grip-vertical"></i></span>

                    </td>

                    <td style="width: 210px;">

                        <div class="attr-input-wrap">

                            <input type="text" class="attr-name-input" placeholder="Attribute name (e.g. Color, Size, ... )" value="${defaultAttr}" autocomplete="off">

                            <button type="button" class="attr-caret-btn"><i class="fas fa-caret-down"></i></button>

                        </div>

                    </td>

                    <td>

                        <div class="values-tag-box">

                            <input type="text" class="tag-input-field" placeholder="List of possible values (e.g. Blue, Green, White, ... )">

                        </div>

                    </td>

                    <td class="text-end pe-2" style="width: 150px; white-space: nowrap;">

                        <button type="button" class="btn-configure-attr me-1" title="Configure variant values & prices">Configure</button>

                        <button type="button" class="btn-edit-attr me-1" title="Edit attribute"><i class="fas fa-pen"></i> Edit</button>

                        <button type="button" class="btn-delete-attr" title="Delete attribute line"><i class="fas fa-trash-alt"></i></button>

                    </td>

                `;



                attributesConfigBody.appendChild(tr);



                const attrInput = tr.querySelector('.attr-name-input');

                const caretBtn = tr.querySelector('.attr-caret-btn');

                const valuesBox = tr.querySelector('.values-tag-box');

                const tagInput = tr.querySelector('.tag-input-field');

                const configBtn = tr.querySelector('.btn-configure-attr');

                const editBtn = tr.querySelector('.btn-edit-attr');

                const deleteBtn = tr.querySelector('.btn-delete-attr');



                attrInput.addEventListener('click', (e) => { e.stopPropagation(); openAttrDropdown(attrInput, tr); });

                attrInput.addEventListener('focus', (e) => { openAttrDropdown(attrInput, tr); });

                caretBtn.addEventListener('click', (e) => {

                    e.stopPropagation();

                    if (globalAttrDropdown && globalAttrDropdown.style.display === 'block' && activeTargetRow === tr) {

                        closeAttrDropdown();

                    } else {

                        openAttrDropdown(attrInput, tr);

                    }

                });



                attrInput.addEventListener('input', function() {

                    const val = this.value.trim();

                    if (val && isAttributeDuplicateInRows(val, tr)) {

                        showSmallAlert('attribute name exist in another row.', 'warning');

                        this.value = '';

                        closeAttrDropdown();

                        syncAttributesToVariants();

                        return;

                    }

                    openAttrDropdown(attrInput, tr);

                    syncAttributesToVariants();

                });



                attrInput.addEventListener('change', function() {

                    const val = this.value.trim();

                    if (val && isAttributeDuplicateInRows(val, tr)) {

                        showSmallAlert('attribute name exist.', 'warning');

                        this.value = '';

                        syncAttributesToVariants();

                    }

                });



                // Add tag pill helper

                function addTagPill(val) {

                    val = val.trim();

                    if (!val) return;

                    // Prevent duplicate tags within the same row

                    const existing = Array.from(valuesBox.querySelectorAll('.tag-pill')).map(p => p.dataset.val.toLowerCase());

                    if (existing.includes(val.toLowerCase())) {

                        showSmallAlert('attribute value exist.', 'warning');

                        tagInput.value = '';

                        return;

                    }



                    const pill = document.createElement('span');

                    pill.className = 'tag-pill';

                    pill.dataset.val = val;

                    pill.innerHTML = `<span>${val}</span><span class="remove-tag">&times;</span>`;



                    pill.querySelector('.remove-tag').addEventListener('click', function(e) {

                        e.stopPropagation();

                        pill.remove();

                        syncAttributesToVariants();

                    });



                    valuesBox.insertBefore(pill, tagInput);

                    tagInput.value = '';

                    tagInput.placeholder = '';

                    closeValueSuggestDropdown();

                    syncAttributesToVariants();

                }



                // Initial default values if provided

                if (defaultVals && defaultVals.length > 0) {

                    defaultVals.forEach(v => addTagPill(v));

                }



                // Inline value autocomplete & Create "<value>" matching Video 03:08 - 05:10

                function showValueSuggestions() {

                    const attrName = attrInput.value.trim();

                    const typed = tagInput.value.trim();

                    const existingPills = Array.from(valuesBox.querySelectorAll('.tag-pill')).map(p => p.dataset.val.toLowerCase());



                    const presetVals = getAttributeDefaultValues(attrName);



                    const rect = tagInput.getBoundingClientRect();

                    globalValueSuggestDropdown.style.top = (rect.bottom + 4) + 'px';

                    globalValueSuggestDropdown.style.left = rect.left + 'px';

                    globalValueSuggestDropdown.style.width = Math.max(rect.width + 50, 210) + 'px';

                    globalValueSuggestDropdown.innerHTML = '';



                    let hasItems = false;



                    // 1. Create "<typed>" option if user typed something new

                    if (typed && !existingPills.includes(typed.toLowerCase())) {

                        const createLi = document.createElement('li');

                        createLi.className = 'values-suggest-item values-suggest-create';

                        createLi.innerHTML = `<span class="d-flex align-items-center gap-1 text-truncate"><i class="fas fa-plus-circle me-1 text-teal" style="color:#00a09d;"></i> Create "<strong>${typed}</strong>"</span>`;

                        createLi.addEventListener('mousedown', function(e) {

                            e.preventDefault();

                            addTagPill(typed);

                            saveAttributeValueToDb(attrInput.value.trim(), typed);

                        });

                        globalValueSuggestDropdown.appendChild(createLi);

                        hasItems = true;

                    }



                    // 2. Preset suggestions matching typed filter

                    presetVals.forEach(pv => {

                        if (existingPills.includes(pv.toLowerCase())) return;

                        if (typed && !pv.toLowerCase().includes(typed.toLowerCase())) return;



                        const li = document.createElement('li');

                        li.className = 'values-suggest-item';

                        li.textContent = pv;

                        li.addEventListener('mousedown', function(e) {

                            e.preventDefault();

                            addTagPill(pv);

                        });

                        globalValueSuggestDropdown.appendChild(li);

                        hasItems = true;

                    });



                    if (hasItems) {

                        globalValueSuggestDropdown.style.display = 'block';

                    } else {

                        closeValueSuggestDropdown();

                    }

                }



                tagInput.addEventListener('focus', showValueSuggestions);

                tagInput.addEventListener('input', showValueSuggestions);



                // Enter or Comma key adds tag

                tagInput.addEventListener('keydown', function(e) {

                    if (e.key === 'Enter' || e.key === ',') {

                        e.preventDefault();

                        const v = this.value.trim();

                        if (v) {

                            addTagPill(v);

                            saveAttributeValueToDb(attrInput.value.trim(), v);

                        }

                    } else if (e.key === 'Backspace' && !this.value) {

                        const pills = valuesBox.querySelectorAll('.tag-pill');

                        if (pills.length > 0) {

                            pills[pills.length - 1].remove();

                            syncAttributesToVariants();

                        }

                    }

                });



                tagInput.addEventListener('blur', function() {

                    setTimeout(() => closeValueSuggestDropdown(), 150);

                });



                valuesBox.addEventListener('click', (e) => {
                    if (e.target.closest('.remove-tag')) return;
                    tagInput.focus();
                    showValueSuggestions();
                });



                // Configure button: opens Configure Attribute Values Modal (Video 05:27 - 07:06)

                configBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    e.stopPropagation();

                    window.openConfigureAttributeModal(tr);

                });



                // Edit button: opens Create/Edit Attribute Modal in Edit mode

                editBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    e.stopPropagation();

                    const aName = attrInput.value.trim();

                    if (!aName) {

                        showSmallAlert('Please enter or select an attribute first.', 'info');

                        attrInput.focus();

                        return;

                    }

                    let masterAttr = masterAttributes.find(a => a.name.toLowerCase() === aName.toLowerCase());

                    if (!masterAttr) {

                        masterAttr = { name: aName, display_type: 'Radio', creation: 'Instantly' };

                    }

                    window.showCreateAttributeModal(tr, masterAttr);

                });



                // Delete attribute row with confirmation if values or name present

                deleteBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const aName = attrInput.value.trim();

                    const pills = Array.from(valuesBox.querySelectorAll('.tag-pill'));

                    const doRemove = () => {
                        tr.remove();
                        if (typeof closeValueSuggestDropdown === 'function') closeValueSuggestDropdown();
                        if (typeof syncAttributesToVariants === 'function') syncAttributesToVariants();
                    };

                    if (aName || pills.length > 0) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Remove Attribute Line?',
                                text: `Are you sure you want to remove "${aName || 'this attribute'}"? All variants using this attribute will be updated.`,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#ef4444',
                                cancelButtonColor: '#334155',
                                confirmButtonText: 'Yes, Remove'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    doRemove();
                                    if (typeof showSmallAlert === 'function') showSmallAlert('Attribute line removed.', 'info');
                                }
                            });
                        } else if (confirm(`Remove "${aName || 'this attribute'}"?`)) {
                            doRemove();
                        }
                    } else {
                        doRemove();
                    }
                });



                return tr;

            }



            // Close dropdowns on window click

            document.addEventListener('click', () => {

                document.querySelectorAll('.attr-dropdown-menu.show').forEach(m => m.classList.remove('show'));

            });



            // Add a line button

            if (addAttributeLineBtn) {

                addAttributeLineBtn.addEventListener('click', function() {

                    createAttributeRow('', []);

                });

            }



            // Toggle Attributes Config Card (Maximize Matrix Height)
            const toggleAttrConfigBtn = document.getElementById('toggleAttrConfigBtn');
            const attrConfigBody = document.getElementById('attrConfigBody');
            const toggleAttrConfigText = document.getElementById('toggleAttrConfigText');
            const toggleAttrConfigIcon = document.getElementById('toggleAttrConfigIcon');
            if (toggleAttrConfigBtn && attrConfigBody) {
                toggleAttrConfigBtn.addEventListener('click', function() {
                    if (attrConfigBody.style.display === 'none') {
                        attrConfigBody.style.display = '';
                        if (toggleAttrConfigText) toggleAttrConfigText.textContent = 'Hide Config';
                        if (toggleAttrConfigIcon) toggleAttrConfigIcon.className = 'fas fa-chevron-up';
                    } else {
                        attrConfigBody.style.display = 'none';
                        if (toggleAttrConfigText) toggleAttrConfigText.textContent = 'Show Config';
                        if (toggleAttrConfigIcon) toggleAttrConfigIcon.className = 'fas fa-chevron-down';
                    }
                });
            }

            // Toggle Matrix Display

            const toggleMatrixBtn = document.getElementById('toggleMatrixBtn');

            const matrixBodyContainer = document.getElementById('matrixBodyContainer');

            const toggleMatrixText = document.getElementById('toggleMatrixText');

            if (toggleMatrixBtn && matrixBodyContainer) {

                toggleMatrixBtn.addEventListener('click', function() {

                    if (matrixBodyContainer.style.display === 'none') {

                        matrixBodyContainer.style.display = '';

                        toggleMatrixText.textContent = 'Hide Matrix';

                    } else {

                        matrixBodyContainer.style.display = 'none';

                        toggleMatrixText.textContent = 'Show Matrix';

                    }

                });

            }



            // =========================================================

            // Top Smart Stat Button Handlers (Odoo Variants X)

            // =========================================================

            const topVariantsStatBtn = document.getElementById('topVariantsStatBtn');

            if (topVariantsStatBtn) {

                topVariantsStatBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    const tabVariantsLink = document.querySelector('.odoo-tab-link[data-tab="tab-variants"]');

                    if (tabVariantsLink) tabVariantsLink.click();

                    setTimeout(() => {

                        const card = document.getElementById('generatedVariantsCard');

                        if (card) {

                            card.scrollIntoView({ behavior: 'smooth' });

                            card.style.transition = 'box-shadow 0.3s ease';

                            card.style.boxShadow = '0 0 0 3px rgba(0, 160, 157, 0.4)';

                            setTimeout(() => { card.style.boxShadow = ''; }, 1200);

                        }

                    }, 120);

                });

            }



            // =========================================================

            // Attribute Values Configuration & Exclusions (Exclude For)

            // =========================================================

            let attributeConfigurations = {}; // { [attrName]: { [val]: { exclude_for: [], active: true, extra_price: 0 } } }

            let currentConfigAttrName = '';

            let currentConfigRow = null;



            // Global floating dropdown for Exclude For suggestions

            let globalExcludeDropdown = document.getElementById('globalExcludeDropdownMenu');

            if (!globalExcludeDropdown) {

                globalExcludeDropdown = document.createElement('ul');

                globalExcludeDropdown.id = 'globalExcludeDropdownMenu';

                globalExcludeDropdown.className = 'exclude-dropdown-menu';

                document.body.appendChild(globalExcludeDropdown);

            }



            function closeExcludeDropdown() {

                if (globalExcludeDropdown) {

                    globalExcludeDropdown.style.display = 'none';

                    globalExcludeDropdown.innerHTML = '';

                }

            }



            document.addEventListener('mousedown', function(e) {

                if (!e.target.closest('.exclude-tag-box') && !e.target.closest('#globalExcludeDropdownMenu')) {

                    closeExcludeDropdown();

                }

            });



            // Global floating dropdown for Inline Tag Values suggestion & Create "<val>"

            let globalValueSuggestDropdown = document.getElementById('globalValueSuggestDropdownMenu');

            if (!globalValueSuggestDropdown) {

                globalValueSuggestDropdown = document.createElement('ul');

                globalValueSuggestDropdown.id = 'globalValueSuggestDropdownMenu';

                globalValueSuggestDropdown.className = 'values-suggest-dropdown';

                document.body.appendChild(globalValueSuggestDropdown);

            }



            function closeValueSuggestDropdown() {

                if (globalValueSuggestDropdown) {

                    globalValueSuggestDropdown.style.display = 'none';

                    globalValueSuggestDropdown.innerHTML = '';

                }

            }



            document.addEventListener('mousedown', function(e) {

                if (!e.target.closest('.values-tag-box') && !e.target.closest('#globalValueSuggestDropdownMenu')) {

                    closeValueSuggestDropdown();

                }

            });



            window.openConfigureAttributeModal = function(rowEl) {

                if (!rowEl) return;

                currentConfigRow = rowEl;

                const attrName = rowEl.querySelector('.attr-name-input')?.value.trim();

                if (!attrName) {

                    Swal.fire({ icon: 'info', title: 'Attribute Name Missing', text: 'Please enter or select an attribute name first.' });

                    return;

                }



                const currentVals = Array.from(rowEl.querySelectorAll('.tag-pill')).map(p => p.dataset.val.trim()).filter(v => v);

                if (currentVals.length === 0) {

                    Swal.fire({ icon: 'info', title: 'Values Missing', text: 'Please add at least one value for this attribute first.' });

                    return;

                }



                currentConfigAttrName = attrName;



                // Update modal breadcrumbs

                const pName = productNameInput ? (productNameInput.value.trim() || 'Product') : 'Product';

                const bcProd = document.getElementById('configModalProductBreadcrumb');

                const bcAttr = document.getElementById('configModalAttrTitle');

                if (bcProd) bcProd.textContent = pName;

                if (bcAttr) bcAttr.textContent = attrName;



                // Gather other attributes on page for Exclude For candidates

                const otherAttributes = [];

                document.querySelectorAll('#attributesConfigBody .attr-row').forEach(otherRow => {

                    if (otherRow === rowEl) return;

                    const oName = otherRow.querySelector('.attr-name-input')?.value.trim();

                    const oVals = Array.from(otherRow.querySelectorAll('.tag-pill')).map(p => p.dataset.val.trim()).filter(v => v);

                    if (oName && oVals.length > 0) {

                        otherAttributes.push({ name: oName, values: oVals });

                    }

                });



                // Candidates list: "AttrName: ValName"

                const candidateExclusions = [];

                otherAttributes.forEach(oa => {

                    oa.values.forEach(ov => {

                        candidateExclusions.push(`${oa.name}: ${ov}`);

                    });

                });



                let currentAttrCfg = getAttrConfig(attrName);

                if (!currentAttrCfg) {

                    attributeConfigurations[attrName] = {};

                    currentAttrCfg = attributeConfigurations[attrName];

                } else {

                    attributeConfigurations[attrName] = currentAttrCfg;

                }



                const tbody = document.getElementById('configAttrValuesBody');

                if (!tbody) return;

                tbody.innerHTML = '';

                // Map manually deactivated variant rows so they also appear in Exclude For
                const manualDisabledMap = {};
                document.querySelectorAll('#variantsBody tr.variant-deactivated:not(.variant-excluded)').forEach(vRow => {
                    const pills = Array.from(vRow.querySelectorAll('.variant-combo-pill')).map(p => ({
                        attr: (p.getAttribute('title') || '').trim(),
                        val: (p.textContent || '').trim()
                    })).filter(p => p.attr && p.val);

                    const selfPill = pills.find(p => p.attr.toLowerCase() === attrName.trim().toLowerCase());
                    if (!selfPill) return;

                    const key = selfPill.val.toLowerCase();
                    if (!manualDisabledMap[key]) manualDisabledMap[key] = [];
                    pills.forEach(p => {
                        if (p.attr.toLowerCase() !== attrName.trim().toLowerCase()) {
                            manualDisabledMap[key].push(`${p.attr}: ${p.val}`);
                        }
                    });
                });

                currentVals.forEach(val => {

                    let cfg = getValConfig(currentAttrCfg, val);

                    if (!cfg) {

                        currentAttrCfg[val] = {

                            exclude_for: [],

                            active: true,

                            extra_price: 0.00

                        };

                        cfg = currentAttrCfg[val];

                    } else {

                        currentAttrCfg[val] = cfg;

                    }



                    const tr = document.createElement('tr');

                    tr.dataset.val = val;

                    tr.innerHTML = `

                        <td style="width: 36px; padding: 4px 8px; text-align: center; color: #94a3b8;">

                            <span style="cursor: grab; display: inline-flex; align-items: center; justify-content: center;" title="Drag handle">

                                <svg width="10" height="14" viewBox="0 0 10 15" fill="#94a3b8">

                                    <circle cx="2" cy="2.5" r="1.4"/><circle cx="8" cy="2.5" r="1.4"/>

                                    <circle cx="2" cy="7.5" r="1.4"/><circle cx="8" cy="7.5" r="1.4"/>

                                    <circle cx="2" cy="12.5" r="1.4"/><circle cx="8" cy="12.5" r="1.4"/>

                                </svg>

                            </span>

                        </td>

                        <td style="width: 150px; padding: 4px 10px; font-weight: 700; color: #0f172a; font-size: 13px;">

                            ${escapeHtml(val)}

                        </td>

                        <td style="padding: 4px 10px;">

                            <div class="exclude-tag-box" data-val="${escapeHtml(val)}">

                                <input type="text" class="exclude-input-field" placeholder="${candidateExclusions.length > 0 ? 'Click to exclude...' : 'No other attributes'}">

                            </div>

                        </td>

                        <td style="width: 80px; text-align: center; padding: 4px 8px;">

                            <input type="checkbox" class="config-active-check" ${cfg.active !== false ? 'checked' : ''} title="Toggle active">

                        </td>

                        <td style="width: 130px; text-align: right; padding: 4px 10px; display: none;">

                            <input type="number" step="0.01" class="form-control form-control-sm config-extra-price-input" value="${parseFloat(cfg.extra_price || 0).toFixed(2)}" placeholder="0.00">

                        </td>

                    `;



                    const exBox = tr.querySelector('.exclude-tag-box');

                    const exInput = tr.querySelector('.exclude-input-field');



                    // Helper to add exclude pill
                    function addExcludePill(exText, origin = 'direct', titleHint = '') {
                        exText = exText.trim();
                        if (!exText) return;
                        const existingPills = Array.from(exBox.querySelectorAll('.exclude-pill')).map(p => (p.dataset.ex || '').trim().toLowerCase());
                        if (existingPills.includes(exText.toLowerCase())) return;

                        const pill = document.createElement('span');
                        pill.className = 'exclude-pill';
                        pill.dataset.ex = exText;
                        pill.dataset.origin = origin;
                        if (titleHint) pill.title = titleHint;
                        pill.innerHTML = `<span>${escapeHtml(exText)}</span><span class="exclude-remove">&times;</span>`;
                        pill.querySelector('.exclude-remove').addEventListener('click', function(e) {
                            e.stopPropagation();
                            pill.remove();
                        });
                        exBox.insertBefore(pill, exInput);
                        exInput.value = '';
                    }

                    // 1. Render direct exclusions saved on this attribute value
                    if (Array.isArray(cfg.exclude_for)) {
                        cfg.exclude_for.forEach(ef => addExcludePill(ef, 'direct'));
                    }

                    // 2. Render reverse exclusions & inactive values from other attributes
                    const selfTargetLower = `${attrName.trim().toLowerCase()}: ${val.trim().toLowerCase()}`;
                    otherAttributes.forEach(oa => {
                        const oaCfg = getAttrConfig(oa.name);
                        if (!oaCfg) return;
                        oa.values.forEach(ov => {
                            const ovCfg = getValConfig(oaCfg, ov);
                            if (!ovCfg) return;
                            const otherExLabel = `${oa.name}: ${ov}`;

                            if (ovCfg.active === false) {
                                addExcludePill(otherExLabel, 'inactive', `Disabled because "${otherExLabel}" is Inactive (remove × to enable for ${val})`);
                            } else if (Array.isArray(ovCfg.exclude_for)) {
                                const hasReverse = ovCfg.exclude_for.some(rule => {
                                    const r = String(rule || '').trim().toLowerCase();
                                    return r === selfTargetLower || r === val.trim().toLowerCase();
                                });
                                if (hasReverse) {
                                    addExcludePill(otherExLabel, 'reverse', `Excluded on "${otherExLabel}" (remove × to enable)`);
                                }
                            }
                        });
                    });

                    // 3. Render manually deactivated variant combinations
                    const manualList = manualDisabledMap[val.trim().toLowerCase()] || [];
                    manualList.forEach(mEx => {
                        addExcludePill(mEx, 'manual', `Deactivated in Variants table (remove × to re-enable)`);
                    });



                    // Open exclude dropdown on click / focus

                    function openExDropdown() {

                        if (candidateExclusions.length === 0) return;

                        const rect = exBox.getBoundingClientRect();

                        globalExcludeDropdown.style.top = (rect.bottom + 2) + 'px';

                        globalExcludeDropdown.style.left = rect.left + 'px';

                        globalExcludeDropdown.style.width = Math.max(rect.width, 240) + 'px';

                        globalExcludeDropdown.innerHTML = '';



                        const currentSelected = Array.from(exBox.querySelectorAll('.exclude-pill')).map(p => p.dataset.ex);

                        const q = exInput.value.toLowerCase().trim();



                        const available = candidateExclusions.filter(c => {

                            if (currentSelected.includes(c)) return false;

                            if (q && !c.toLowerCase().includes(q)) return false;

                            return true;

                        });



                        if (available.length === 0) {

                            const li = document.createElement('li');

                            li.className = 'exclude-dropdown-item text-muted';

                            li.style.cursor = 'default';

                            li.textContent = 'No more values available';

                            globalExcludeDropdown.appendChild(li);

                        } else {

                            available.forEach(item => {

                                const li = document.createElement('li');

                                li.className = 'exclude-dropdown-item';

                                li.textContent = item;

                                li.addEventListener('mousedown', function(e) {

                                    e.preventDefault();

                                    addExcludePill(item);

                                    closeExcludeDropdown();

                                    exInput.focus();

                                });

                                globalExcludeDropdown.appendChild(li);

                            });

                        }

                        globalExcludeDropdown.style.display = 'block';

                    }



                    exInput.addEventListener('focus', openExDropdown);

                    exInput.addEventListener('input', openExDropdown);

                    exBox.addEventListener('click', (e) => {
                        if (e.target.closest('.exclude-remove')) return;
                        exInput.focus();
                        openExDropdown();
                    });



                    tbody.appendChild(tr);

                });



                // Show modal

                const modalEl = document.getElementById('configureAttributeModal');

                if (!modalEl) return;

                if (modalEl.parentElement !== document.body) {

                    document.body.appendChild(modalEl);

                }



                let opened = false;

                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    try { jQuery(modalEl).modal('show'); opened = true; } catch (e) {}

                }

                if (!opened && typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                    try {

                        let inst = bootstrap.Modal.getInstance ? bootstrap.Modal.getInstance(modalEl) : null;

                        if (!inst) inst = new bootstrap.Modal(modalEl);

                        inst.show();

                        opened = true;

                    } catch (e) {}

                }

                if (!opened) {

                    modalEl.classList.add('show');

                    modalEl.style.display = 'block';

                    modalEl.style.opacity = '1';

                    modalEl.removeAttribute('aria-hidden');

                    modalEl.setAttribute('aria-modal', 'true');

                    document.body.classList.add('modal-open');



                    let backdrop = document.querySelector('.attr-config-custom-backdrop');

                    if (!backdrop) {

                        backdrop = document.createElement('div');

                        backdrop.className = 'modal-backdrop fade show attr-config-custom-backdrop';

                        backdrop.style.cssText = 'position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); z-index: 9999995 !important;';

                        document.body.appendChild(backdrop);

                        backdrop.addEventListener('click', window.hideConfigureAttributeModal);

                    }

                }

            };



            window.hideConfigureAttributeModal = function() {

                closeExcludeDropdown();

                const modalEl = document.getElementById('configureAttributeModal');

                if (!modalEl) return;



                if (typeof jQuery !== 'undefined' && typeof jQuery(modalEl).modal === 'function') {

                    try { jQuery(modalEl).modal('hide'); } catch (e) {}

                }

                if (typeof bootstrap !== 'undefined' && typeof bootstrap.Modal === 'function') {

                    try {

                        const inst = bootstrap.Modal.getInstance ? bootstrap.Modal.getInstance(modalEl) : null;

                        if (inst) inst.hide();

                    } catch (e) {}

                }



                modalEl.classList.remove('show');

                modalEl.style.display = 'none';

                modalEl.setAttribute('aria-hidden', 'true');

                modalEl.removeAttribute('aria-modal');

                document.body.classList.remove('modal-open');

                document.querySelectorAll('.attr-config-custom-backdrop').forEach(b => b.remove());

            };



            // Save Configure Attribute Modal

            const saveConfigAttrBtn = document.getElementById('saveConfigAttrBtn');

            if (saveConfigAttrBtn) {

                saveConfigAttrBtn.addEventListener('click', function() {

                    if (!currentConfigAttrName) {

                        window.hideConfigureAttributeModal();

                        return;

                    }



                    if (!attributeConfigurations[currentConfigAttrName]) {

                        attributeConfigurations[currentConfigAttrName] = {};

                    }



                    const modalRowsData = [];

                    document.querySelectorAll('#configAttrValuesBody tr').forEach(tr => {

                        const val = tr.dataset.val;

                        if (!val) return;

                        const pillEls = Array.from(tr.querySelectorAll('.exclude-pill'));
                        const allPillEx = pillEls.map(p => (p.dataset.ex || '').trim());
                        const directExcludes = pillEls
                            .filter(p => !p.dataset.origin || p.dataset.origin === 'direct')
                            .map(p => (p.dataset.ex || '').trim());

                        const isActive = tr.querySelector('.config-active-check')?.checked ?? true;

                        const extraPrice = parseFloat(tr.querySelector('.config-extra-price-input')?.value || 0) || 0;



                        attributeConfigurations[currentConfigAttrName][val] = {

                            exclude_for: directExcludes,

                            active: isActive,

                            extra_price: extraPrice

                        };

                        modalRowsData.push({
                            val,
                            allPillExLower: new Set(allPillEx.map(x => x.toLowerCase()))
                        });

                    });

                    // Sync removals back to other attributes (reverse exclusions & inactive values)
                    const currentAttrLower = currentConfigAttrName.trim().toLowerCase();
                    document.querySelectorAll('#attributesConfigBody .attr-row').forEach(otherRow => {
                        const oName = otherRow.querySelector('.attr-name-input')?.value.trim();
                        if (!oName || oName.toLowerCase() === currentAttrLower) return;

                        const oaCfg = getAttrConfig(oName);
                        if (!oaCfg) return;

                        const oVals = Array.from(otherRow.querySelectorAll('.tag-pill')).map(p => p.dataset.val.trim()).filter(Boolean);
                        oVals.forEach(ov => {
                            const ovCfg = getValConfig(oaCfg, ov);
                            if (!ovCfg) return;

                            const otherExLower = `${oName.toLowerCase()}: ${ov.toLowerCase()}`;

                            if (ovCfg.active === false) {
                                const keptVals = [];
                                let anyRemoved = false;
                                modalRowsData.forEach(rd => {
                                    if (rd.allPillExLower.has(otherExLower)) {
                                        keptVals.push(rd.val);
                                    } else {
                                        anyRemoved = true;
                                    }
                                });

                                if (anyRemoved) {
                                    ovCfg.active = true;
                                    if (!Array.isArray(ovCfg.exclude_for)) ovCfg.exclude_for = [];
                                    keptVals.forEach(kv => {
                                        const targetRule = `${currentConfigAttrName}: ${kv}`;
                                        if (!ovCfg.exclude_for.some(r => String(r || '').trim().toLowerCase() === targetRule.toLowerCase())) {
                                            ovCfg.exclude_for.push(targetRule);
                                        }
                                    });
                                }
                            } else if (Array.isArray(ovCfg.exclude_for) && ovCfg.exclude_for.length > 0) {
                                ovCfg.exclude_for = ovCfg.exclude_for.filter(rule => {
                                    const rLower = String(rule || '').trim().toLowerCase();
                                    const matchedRow = modalRowsData.find(rd => {
                                        const selfRule = `${currentAttrLower}: ${rd.val.trim().toLowerCase()}`;
                                        return rLower === selfRule || rLower === rd.val.trim().toLowerCase();
                                    });
                                    if (!matchedRow) return true;
                                    return matchedRow.allPillExLower.has(otherExLower);
                                });
                            }
                        });
                    });

                    // Re-activate manually deactivated variant rows if their pill was removed in the modal
                    document.querySelectorAll('#variantsBody tr.variant-deactivated:not(.variant-excluded)').forEach(vRow => {
                        const vPills = Array.from(vRow.querySelectorAll('.variant-combo-pill')).map(p => ({
                            attr: (p.getAttribute('title') || '').trim(),
                            val: (p.textContent || '').trim()
                        })).filter(p => p.attr && p.val);

                        const selfPill = vPills.find(p => p.attr.toLowerCase() === currentAttrLower);
                        if (!selfPill) return;

                        const matchedModalRow = modalRowsData.find(rd => rd.val.trim().toLowerCase() === selfPill.val.toLowerCase());
                        if (!matchedModalRow) return;

                        const stillExcluded = vPills.some(p => {
                            if (p.attr.toLowerCase() === currentAttrLower) return false;
                            return matchedModalRow.allPillExLower.has(`${p.attr.toLowerCase()}: ${p.val.toLowerCase()}`);
                        });

                        if (!stillExcluded) {
                            vRow.classList.remove('variant-deactivated');
                            vRow.style.opacity = '';
                            vRow.style.background = '';
                            const flag = vRow.querySelector('.variant-deactivate-flag');
                            if (flag) flag.remove();
                            const activeInput = vRow.querySelector('.variant-is-active-input');
                            if (activeInput) activeInput.value = '1';
                            const btn = vRow.querySelector('.deactivate-var-btn');
                            if (btn) {
                                btn.innerHTML = '<i class="fas fa-ban" style="font-size:11px;"></i>';
                                btn.title = 'Deactivate Variant';
                                btn.classList.remove('btn-warning');
                                btn.classList.add('btn-outline-warning');
                            }
                        }
                    });



                    window.hideConfigureAttributeModal();

                    syncAttributesToVariants();



                    // Persist to database via AJAX if in edit mode

                    if (window.isEditMode && window.editProductId) {

                        const definedAttrs = getDefinedAttributes();

                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                        fetch(`/products/${window.editProductId}/update-attribute-configurations`, {

                            method: 'POST',

                            headers: {

                                'Content-Type': 'application/json',

                                'X-CSRF-TOKEN': csrfToken,

                                'X-Requested-With': 'XMLHttpRequest',

                                'Accept': 'application/json'

                            },

                            body: JSON.stringify({

                                attributes_data: definedAttrs

                            })

                        }).then(r => r.json()).then(res => {

                            if (res.status === 'success') {

                                window.existingProductAttributes = definedAttrs;

                            }

                        }).catch(err => {

                            console.warn('Auto-save of attribute configurations failed:', err);

                        });

                    }



                    Swal.fire({

                        icon: 'success',

                        title: 'Configuration Saved',

                        text: `Values & exclusions for "${currentConfigAttrName}" updated!`,

                        timer: 1200,

                        showConfirmButton: false

                    });

                });

            }



            // Select all variants checkbox in matrix table

            const selectAllVariantsCheck = document.getElementById('selectAllVariantsCheck');

            if (selectAllVariantsCheck) {

                selectAllVariantsCheck.addEventListener('change', function() {

                    document.querySelectorAll('.variant-row-check').forEach(chk => {

                        chk.checked = selectAllVariantsCheck.checked;

                    });

                });

            }



            // =========================================================

            // 11. DYNAMIC COMBINATIONS & VARIANTS MATRIX SYNCHRONIZER

            // =========================================================

            function getDefinedAttributes() {

                const rows = attributesConfigBody.querySelectorAll('.attr-row');

                const attrs = [];

                const seenNames = new Set();

                rows.forEach(r => {

                    const name = r.querySelector('.attr-name-input')?.value.trim();

                    if (!name) return;

                    const nameLower = name.toLowerCase();

                    if (seenNames.has(nameLower)) return;

                    seenNames.add(nameLower);



                    const valPills = Array.from(r.querySelectorAll('.tag-pill')).map(p => p.dataset.val.trim()).filter(v => v);

                    const uniqueVals = [];

                    const seenVals = new Set();

                    valPills.forEach(v => {

                        const vLower = v.toLowerCase();

                        if (!seenVals.has(vLower)) {

                            seenVals.add(vLower);

                            uniqueVals.push(v);

                        }

                    });



                    if (name && uniqueVals.length > 0) {

                        const attrObj = { name: name, values: uniqueVals };

                        const cfg = getAttrConfig(name);

                        if (cfg && Object.keys(cfg).length > 0) {

                            attrObj.configurations = cfg;

                        }

                        attrs.push(attrObj);

                    }

                });

                return attrs;

            }



            function cartesianProduct(arrays) {

                return arrays.reduce((acc, curr) => {

                    const res = [];

                    acc.forEach(a => {

                        curr.forEach(c => {

                            res.push(a.concat([c]));

                        });

                    });

                    return res;

                }, [[]]);

            }



            // Helper for case-insensitive and trimmed attribute configuration lookup

            function getAttrConfig(aName) {

                if (!aName) return null;

                const clean = aName.trim().toLowerCase();

                for (const key in attributeConfigurations) {

                    if (key.trim().toLowerCase() === clean) return attributeConfigurations[key];

                }

                return null;

            }



            function getValConfig(aCfg, vName) {

                if (!aCfg || !vName) return null;

                const clean = vName.trim().toLowerCase();

                for (const key in aCfg) {

                    if (key.trim().toLowerCase() === clean) return aCfg[key];

                }

                return null;

            }



            function getProductPrefix(pName) {

                let clean = (pName || '').trim().replace(/[^a-zA-Z0-9\s]/g, '');

                if (!clean) return 'VAR';

                let words = clean.split(/\s+/);

                if (words.length >= 2) {

                    let p = '';

                    for (let w of words) {

                        if (w) p += w[0].toUpperCase();

                        if (p.length >= 4) break;

                    }

                    return p || 'VAR';

                } else {

                    let single = words[0].toUpperCase();

                    return single.length >= 3 ? single.substring(0, 3) : single.padEnd(3, 'X');

                }

            }



            let _lastVariantsSignature = null;
            let _variantsMatrixDirty = false;
            let _variantRenderToken = 0;
            let _pendingRenderFlush = null;

            window.flushPendingVariantRender = function() {
                if (typeof _pendingRenderFlush === 'function') {
                    const fn = _pendingRenderFlush;
                    _pendingRenderFlush = null;
                    fn();
                }
            };

            function isVariantsMatrixTabActive() {
                const pane = document.getElementById('tab-variants-matrix');
                return !!(pane && pane.classList.contains('active'));
            }

            if (!window._variantsPerfHooksBound) {
                window._variantsPerfHooksBound = true;
                document.addEventListener('click', function(e) {
                    const tabBtn = e.target && e.target.closest ? e.target.closest('[data-tab="tab-variants-matrix"]') : null;
                    if (tabBtn && _variantsMatrixDirty) {
                        setTimeout(() => { syncAttributesToVariants(true); }, 0);
                    }
                });
                document.addEventListener('submit', function() {
                    if (_variantsMatrixDirty) {
                        syncAttributesToVariants('sync');
                    } else if (typeof window.flushPendingVariantRender === 'function') {
                        window.flushPendingVariantRender();
                    }
                }, true);
            }

            function syncAttributesToVariants(forceImmediate = false) {

                const attrs = getDefinedAttributes();

                const productName = productNameInput ? (productNameInput.value.trim() || 'Product') : 'Product';

                const baseSale = genSaleInput ? (parseFloat(genSaleInput.value) || 1.00) : 1.00;

                const baseCost = genCostInput ? (parseFloat(genCostInput.value) || 0.00) : 0.00;

                const baseUnitName = unitDropdown ? unitDropdown.options[unitDropdown.selectedIndex].text.split(' ')[0] : 'Pcs';

                const isCartonMode = unitDropdown && unitDropdown.value === 'by_cartons';

                const itemCodeVal = document.getElementById('reference')?.value.trim() || document.getElementById('item_code')?.value.trim() || '';

                const sig = JSON.stringify({
                    p: productName,
                    u: baseUnitName,
                    c: isCartonMode,
                    a: attrs,
                    cfg: (typeof attributeConfigs !== 'undefined') ? attributeConfigs : null
                });

                if (!forceImmediate && sig === _lastVariantsSignature && !_variantsMatrixDirty) {
                    return;
                }
                _lastVariantsSignature = sig;

                // Defer heavy DOM rebuild while user is still editing attributes on another tab
                if (!forceImmediate && !isVariantsMatrixTabActive() && attrs.length > 0) {
                    const totalEst = attrs.reduce((acc, a) => acc * Math.max(1, (a.values ? a.values.length : 0)), 1);
                    if (matrixBadge) matrixBadge.textContent = `${totalEst} Variants`;
                    const topCountEl = document.getElementById('topVariantsCount');
                    if (topCountEl) topCountEl.textContent = totalEst;
                    _variantsMatrixDirty = true;
                    return;
                }

                _variantsMatrixDirty = false;
                _pendingRenderFlush = null;
                const renderToken = ++_variantRenderToken;



                // Preserve existing prices / barcodes if previously modified

                const existingData = {};

                variantsBody.querySelectorAll('tr').forEach(tr => {

                    const vName = tr.querySelector('[name="variant_name[]"]')?.value;

                    if (vName) {

                        existingData[vName] = {

                            serial: tr.querySelector('[name="variant_serial_no[]"]')?.value,

                            serialEdited: tr.querySelector('[name="variant_serial_no[]"]')?.dataset?.manualSerial === '1',

                            ref: tr.querySelector('[name="variant_ref[]"]')?.value,

                            itemNumber: tr.querySelector('[name="variant_item_number[]"]')?.value,

                            itemNumberEdited: tr.querySelector('[name="variant_item_number[]"]')?.dataset?.manualItemNumber === '1',

                            stock: tr.querySelector('[name="variant_stock[]"]')?.value,

                            sale: tr.querySelector('[name="variant_sale_price[]"]')?.value,

                            purch: tr.querySelector('[name="variant_purchase_price[]"]')?.value,

                            wholesale: tr.querySelector('[name="variant_wholesale_price[]"]')?.value,

                            barcode: tr.querySelector('[name="variant_barcode[]"]')?.value,

                            conv: tr.querySelector('[name="variant_conv_factor[]"]')?.value,

                            unit: tr.querySelector('[name="variant_unit[]"]')?.value,

                            location: tr.querySelector('[name="variant_location[]"]')?.value,

                            locType: tr.querySelector('.row-loc-type-radio:checked')?.value || 'warehouse',

                            whId: tr.querySelector('.row-wh-select')?.value || '',

                            image: tr.querySelector('[name="variant_image[]"]')?.value || '',

                            salesDesc: tr.querySelector('[name="variant_sales_desc[]"]')?.value,

                            uomData: tr.querySelector('[name="variant_uom_data[]"]')?.value || '',

                            isManuallyDeactivated: tr.classList.contains('variant-deactivated') && !tr.classList.contains('variant-excluded'),

                        };

                    }

                });



                variantsBody.innerHTML = '';



                if (attrs.length === 0) {

                    // Standard product with single Base Variant row

                    matrixBadge.textContent = '0 Variants';

                    const topCountEl = document.getElementById('topVariantsCount');

                    if (topCountEl) topCountEl.textContent = '0';

                    addBaseVariantRow();

                    return;

                }



                // Compute Cartesian combinations

                const valueArrays = attrs.map(a => a.values.map(v => ({ attr: a.name, val: v })));

                let combos = cartesianProduct(valueArrays);



                // Apply Attribute Configurations & Exclusions (Exclude For) - keep excluded combos visible but disabled
                combos = combos.map(combo => {
                    let isExcluded = false;
                    // 1. Check if any value is inactive
                    for (const item of combo) {
                        const aCfg = getAttrConfig(item.attr);
                        const vCfg = getValConfig(aCfg, item.val);
                        if (vCfg && vCfg.active === false) {
                            isExcluded = true;
                            break;
                        }
                    }

                    // 2. Check if any value has an exclude_for rule that matches another item in this combo
                    if (!isExcluded) {
                        for (const item of combo) {
                            const aCfg = getAttrConfig(item.attr);
                            const vCfg = getValConfig(aCfg, item.val);
                            if (vCfg && Array.isArray(vCfg.exclude_for)) {
                                for (const exRule of vCfg.exclude_for) {
                                    const rule = exRule.toLowerCase().trim();
                                    for (const other of combo) {
                                        if (other === item) continue;
                                        const withAttr = `${other.attr}: ${other.val}`.toLowerCase().trim();
                                        const valOnly = other.val.toLowerCase().trim();
                                        if (rule === withAttr || rule === valOnly) {
                                            isExcluded = true;
                                            break;
                                        }
                                    }
                                    if (isExcluded) break;
                                }
                            }
                            if (isExcluded) break;
                        }
                    }

                    combo._isExcluded = isExcluded;
                    return combo;
                });

                const activeCombosCount = combos.filter(c => !c._isExcluded).length;
                let firstActiveIdx = combos.findIndex(c => !c._isExcluded);
                if (firstActiveIdx === -1) firstActiveIdx = 0;

                // Update badge and top smart stat button

                matrixBadge.textContent = activeCombosCount === combos.length ? `${combos.length} Variants` : `${activeCombosCount} Active / ${combos.length} Total`;

                const topCountEl = document.getElementById('topVariantsCount');

                if (topCountEl) topCountEl.textContent = activeCombosCount;



                // Pre-index saved variants into O(1) lookup Maps (avoids O(N^2) scan on 1k-20k variants)
                const savedVariantsArr = Array.isArray(window.existingProductVariants) ? window.existingProductVariants : [];
                const savedByName = new Map();
                const savedBySizeColor = new Map();
                let hasAnySavedVariantItemNumber = false;
                for (let si = 0; si < savedVariantsArr.length; si++) {
                    const sv = savedVariantsArr[si];
                    if (!sv) continue;
                    if (sv.name && !savedByName.has(sv.name)) savedByName.set(sv.name, sv);
                    if (sv.size && sv.color) {
                        const scKey = sv.size + '\u0000' + sv.color;
                        if (!savedBySizeColor.has(scKey)) savedBySizeColor.set(scKey, sv);
                    }
                    if (!hasAnySavedVariantItemNumber && (String(sv.item_number ?? '').trim() !== '' || String(sv.item_no ?? '').trim() !== '')) {
                        hasAnySavedVariantItemNumber = true;
                    }
                }

                const buildComboRow = (combo, idx) => {

                    const isBase = (idx === firstActiveIdx) ? 1 : 0;
                    const isExcluded = !!combo._isExcluded;

                    const comboLabels = combo.map(c => c.val).join(' / ');

                    const comboName = `${productName} (${comboLabels})`;



                    let colorVal = '-';

                    let sizeVal = '-';



                    combo.forEach(c => {

                        const an = c.attr.toLowerCase();

                        if (an.includes('color') || an.includes('colour') || an.includes('paint')) {

                            colorVal = c.val;

                        } else if (an.includes('size') || an.includes('dimension') || an.includes('measurement')) {

                            sizeVal = c.val;

                        } else {

                            if (sizeVal === '-') sizeVal = c.val;

                            else if (colorVal === '-') colorVal = c.val;

                        }

                    });



                    // Extra price calculation

                    let extraPriceTotal = 0;

                    combo.forEach(c => {

                        const aCfg = getAttrConfig(c.attr);

                        const vCfg = getValConfig(aCfg, c.val);

                        if (vCfg && vCfg.extra_price) {

                            extraPriceTotal += parseFloat(vCfg.extra_price) || 0;

                        }

                    });



                    const savedVar = savedVariantsArr.length > 0
                        ? (savedByName.get(comboName) || savedBySizeColor.get(sizeVal + '\u0000' + colorVal) || savedVariantsArr[idx] || null)
                        : null;



                    const prev = existingData[comboName] || {};

                    const vPrefix = getProductPrefix(productName);

                    const defaultSerial = (savedVar && (savedVar.serial_no || savedVar.serial)) ? (savedVar.serial_no || savedVar.serial) : `${vPrefix}-${String(idx + 1).padStart(4, '0')}`;

                    const vSerial = (prev.serial !== undefined && prev.serialEdited) ? prev.serial : defaultSerial;

                    const vRef = prev.ref !== undefined ? prev.ref : (savedVar && (savedVar.sku || savedVar.ref) ? (savedVar.sku || savedVar.ref) : (itemCodeVal ? `${itemCodeVal}-${comboLabels.replace(/\s+/g, '')}` : ''));

                    const generalItemNumber = (document.getElementById('item_number')?.value || '').trim();

                    const rawSavedItemNum = savedVar ? (savedVar.item_number ?? savedVar.item_no ?? '') : '';

                    const savedItemNum = String(rawSavedItemNum).trim();

                    const defaultItemNumber = savedItemNum !== '' ? savedItemNum : ((idx === 0 && !hasAnySavedVariantItemNumber) ? generalItemNumber : '');

                    const vItemNumber = (prev.itemNumber !== undefined && (prev.itemNumberEdited || prev.itemNumber !== '' || idx > 0 || savedItemNum !== ''))

                        ? prev.itemNumber

                        : defaultItemNumber;

                    const vStock = prev.stock !== undefined ? prev.stock : (savedVar && savedVar.stock !== undefined ? savedVar.stock : '0');

                    const vSale = prev.sale !== undefined ? prev.sale : (savedVar && savedVar.sale_price !== undefined ? parseFloat(savedVar.sale_price).toFixed(2) : (baseSale + extraPriceTotal).toFixed(2));

                    const vPurch = prev.purch !== undefined ? prev.purch : (savedVar && (savedVar.purch_price !== undefined || savedVar.purchase_price !== undefined) ? parseFloat(savedVar.purch_price || savedVar.purchase_price).toFixed(2) : baseCost.toFixed(2));

                    const vWholesale = prev.wholesale !== undefined ? prev.wholesale : (savedVar && savedVar.wholesale_price !== undefined ? parseFloat(savedVar.wholesale_price).toFixed(2) : '0.00');

                    const vBarcode = prev.barcode || (savedVar && savedVar.barcode ? savedVar.barcode : generateRandomBarcode());

                    const activePacking = window.getActivePackingInfo ? window.getActivePackingInfo() : { pieces: 1 };

                    const vConv = prev.conv !== undefined ? prev.conv : (savedVar && savedVar.conv_factor !== undefined ? savedVar.conv_factor : (activePacking.pieces > 1 ? activePacking.pieces : (isCartonMode ? '' : '1')));

                    const masterUnitName = window.getMasterUnitName ? window.getMasterUnitName() : (isCartonMode ? 'Carton' : baseUnitName);

                    const defaultLoc = document.getElementById('remarks')?.value.trim() || '';

                    const vLocation = prev.location !== undefined ? prev.location : (savedVar && savedVar.location ? savedVar.location : defaultLoc);

                    const vLocType = prev.locType || 'warehouse';

                    const vWhId = prev.whId || null;

                    const vSalesDesc = prev.salesDesc !== undefined ? prev.salesDesc : (savedVar && savedVar.sales_desc ? savedVar.sales_desc : '');

                    const savedUomJson = (savedVar && savedVar.uom_data)
                        ? (typeof savedVar.uom_data === 'string' ? savedVar.uom_data : JSON.stringify(savedVar.uom_data))
                        : '';
                    const vUomData = prev.uomData !== undefined ? prev.uomData : savedUomJson;
                    const hasCustomUom = !!(vUomData && String(vUomData).trim() !== '');

                    const rowUid = 'combo_' + idx + '_' + Date.now();



                    const hasPrevData = Object.prototype.hasOwnProperty.call(existingData, comboName);
                    const isSavedDeactivated = !hasPrevData && savedVar && (savedVar.is_active === 0 || savedVar.is_active === '0' || savedVar.is_active === false);
                    const isRowDisabled = isExcluded || (hasPrevData ? !!prev.isManuallyDeactivated : isSavedDeactivated);

                    const comboAttrsObj = {};
                    combo.forEach(c => { comboAttrsObj[c.attr] = c.val; });
                    const comboAttrsJson = JSON.stringify(comboAttrsObj);

                    const comboPillsHtml = combo.map(c => `<span class="variant-combo-pill" title="${escapeHtml(c.attr)}">${escapeHtml(c.val)}</span>`).join(' ') + (isExcluded ? ' <span class="badge bg-danger ms-1" style="font-size:9px;" title="Disabled via Exclude For rule">Disabled</span>' : '');



                    const tr = document.createElement('tr');
                    if (isExcluded) tr.classList.add('variant-excluded');

                    tr.innerHTML = `

                        <td class="text-center p-1 col-select">

                            <input type="checkbox" class="form-check-input variant-row-check">

                            <input type="hidden" name="variant_is_base[]" value="${isBase}">

                            <input type="hidden" name="variant_is_active[]" class="variant-is-active-input" value="${isRowDisabled ? '0' : '1'}">

                            <input type="hidden" name="variant_name[]" value="${escapeHtml(comboName)}">

                            <input type="hidden" name="variant_size[]" value="${escapeHtml(sizeVal)}">

                            <input type="hidden" name="variant_color[]" value="${escapeHtml(colorVal)}">

                            <input type="hidden" name="variant_attributes[]" value="${escapeHtml(comboAttrsJson)}">

                            <input type="hidden" name="variant_unit[]" class="variant-unit-hidden" value="${escapeHtml(masterUnitName)}">

                            <input type="hidden" name="variant_uom_data[]" class="variant-uom-data-input" value="${escapeHtml(vUomData)}">

                            <input type="hidden" name="variant_alert_qty[]" value="0">

                        </td>

                        <td class="p-1 col-serial text-center">

                            <input type="text" class="form-control form-control-sm text-center fw-bold text-primary font-monospace" name="variant_item_number[]" value="${escapeHtml(vItemNumber)}" placeholder="Unique Code" ${prev.itemNumberEdited ? 'data-manual-item-number="1"' : ''} style="font-size:15px; max-width:125px;">

                        </td>

                        <td class="p-1 col-ref">

                            <input type="text" class="form-control form-control-sm text-muted font-monospace" name="variant_ref[]" value="${escapeHtml(vRef)}" placeholder="Ref">

                        </td>

                        <td class="p-1 col-item-number text-center">

                            <input type="text" class="form-control form-control-sm text-center font-monospace text-primary fw-bold" name="variant_serial_no[]" value="${escapeHtml(vSerial)}" placeholder="Item #" ${prev.serialEdited ? 'data-manual-serial="1"' : ''}>

                        </td>

                        <td class="p-1 fw-semibold text-dark col-name" style="font-size: 15px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${escapeHtml(comboName)}">

                            ${productName}

                        </td>

                        <td class="p-1 col-sales-desc">

                            <input type="text" class="form-control form-control-sm variant-sales-desc-input" name="variant_sales_desc[]" value="${escapeHtml(vSalesDesc)}" placeholder="Sale Description">

                        </td>

                        <td class="p-1 col-attrs">

                            ${comboPillsHtml}

                        </td>

                        <td class="p-1 col-image text-center">

                            ${window.renderVariantImageCellHtml ? window.renderVariantImageCellHtml(prev.image !== undefined ? prev.image : (savedVar && savedVar.image ? savedVar.image : ''), comboName) : ''}

                        </td>

                        <td class="p-1 col-storage-type">

                            ${window.renderStorageTypeCellHtml ? window.renderStorageTypeCellHtml(rowUid, vLocType, vWhId) : ''}

                        </td>

                        <td class="p-1 col-location">

                            ${window.renderLocationSelectHtml ? window.renderLocationSelectHtml(vLocation, vLocType, vWhId) : `<input type="text" class="form-control form-control-sm variant-location-input" name="variant_location[]" value="${escapeHtml(vLocation)}" placeholder="Rack / Shelf">`}

                        </td>

                        <td class="p-1 col-stock">

                            <input type="number" class="form-control form-control-sm text-center fw-bold text-primary stock-input" name="variant_stock[]" step="any" value="${vStock}">

                        </td>

                        <td class="p-0 conv-col col-conv">

                            <input type="text" inputmode="decimal" class="form-control form-control-sm conv-factor-input text-center fw-bold text-success" name="variant_conv_factor[]" value="${vConv}" placeholder="1" style="border-radius:0; border:1px solid #198754; height:36px; font-size:15px;">

                        </td>

                        <td class="p-1 col-sale"><input type="number" class="form-control form-control-sm sale-price-input" name="variant_sale_price[]" step="any" value="${vSale}" required></td>

                        <td class="p-1 col-sky-pcode"><input type="text" class="form-control form-control-sm variant-sky-pcode-input font-monospace text-uppercase fw-bold bg-light" name="variant_sky_pcode[]" value="${window.encodeToPCode ? window.encodeToPCode(vSale || 0) : ''}" readonly style="font-size:15px;" title="Sky P-Code"></td>

                        <td class="p-1 col-cost"><input type="number" class="form-control form-control-sm purch-price-input" name="variant_purchase_price[]" step="any" value="${vPurch}" required></td>

                        <td class="p-1 col-wholesale"><input type="number" class="form-control form-control-sm wholesale-price-input" name="variant_wholesale_price[]" step="any" value="${vWholesale}"></td>

                        <td class="p-1 col-rot-pcode"><input type="text" class="form-control form-control-sm variant-rot-pcode-input font-monospace text-uppercase fw-bold bg-light" name="variant_rot_pcode[]" value="${window.encodeToPCode ? window.encodeToPCode(vWholesale || 0) : ''}" readonly style="font-size:15px;" title="Rot P-Code"></td>

                        <td class="p-1 col-barcode"><input type="text" class="form-control form-control-sm font-monospace" name="variant_barcode[]" value="${vBarcode}" placeholder="Barcode"></td>

                        <td class="p-1 text-center col-action" style="white-space:nowrap;">

                            <button type="button" class="btn btn-sm ${hasCustomUom ? 'btn-primary' : 'btn-outline-secondary'} btn-variant-uom p-0 px-1 me-1" title="${hasCustomUom ? 'Custom Variant UOM Set (Click to Edit)' : 'Using General UOM (Click to Override)'}" style="height:24px; font-size:10px; font-weight:700;">${hasCustomUom ? 'UOM*' : 'UOM'}</button>
                            ${isExcluded ? '<span class="badge bg-secondary px-1" style="font-size:9px;" title="Excluded in Attribute Configuration">Disabled</span>' : (isBase ? '<span class="badge bg-primary px-1" style="font-size:9px;">Base</span>' : '<button type="button" class="btn btn-sm btn-outline-warning deactivate-var-btn p-0 px-1" title="Deactivate Variant" style="height:24px;width:24px;"><i class="fas fa-ban" style="font-size:11px;"></i></button>')}

                        </td>

                    `;

                    // Restore deactivated state from exclusion or saved data
                    if (isRowDisabled) {
                        tr.classList.add('variant-deactivated');
                        tr.style.opacity = '0.45';
                        tr.style.background = '#fff3cd';
                        // Add hidden deactivate flag
                        const hiddenFlag = document.createElement('input');
                        hiddenFlag.type = 'hidden';
                        hiddenFlag.name = 'variant_deactivate_barcode[]';
                        hiddenFlag.value = tr.querySelector('input[name="variant_barcode[]"]')?.value || '';
                        hiddenFlag.className = 'variant-deactivate-flag';
                        tr.appendChild(hiddenFlag);
                        // Update button to show re-activate icon
                        const deactivateBtn = tr.querySelector('.deactivate-var-btn');
                        if (deactivateBtn) {
                            deactivateBtn.innerHTML = '<i class="fas fa-redo" style="font-size:10px;"></i>';
                            deactivateBtn.title = 'Re-activate Variant (click to undo)';
                            deactivateBtn.classList.remove('btn-outline-warning');
                            deactivateBtn.classList.add('btn-warning');
                        }
                    }

                    return tr;
                };

                const PAGE_SIZE = 30;
                const colSpanCount = (variantsBody.closest('table')?.querySelectorAll('thead th').length) || 19;

                const removeLoadMoreRow = () => {
                    const old = variantsBody.querySelector('tr.variant-load-more-row');
                    if (old) old.remove();
                };

                const renderSyncAll = () => {
                    removeLoadMoreRow();
                    const frag = document.createDocumentFragment();
                    for (let i = 0; i < combos.length; i++) {
                        frag.appendChild(buildComboRow(combos[i], i));
                    }
                    variantsBody.appendChild(frag);
                    toggleFactorColumns();
                };

                if (combos.length <= PAGE_SIZE || forceImmediate === 'sync') {
                    renderSyncAll();
                } else {
                    let cursor = 0;
                    let isLoadingBatch = false;

                    const getScrollParent = (el) => {
                        let p = el ? el.parentElement : null;
                        while (p && p !== document.body) {
                            const st = window.getComputedStyle(p);
                            if (st.overflowY === 'auto' || st.overflowY === 'scroll') return p;
                            p = p.parentElement;
                        }
                        return el?.closest('.table-responsive') || window;
                    };

                    const appendLoadMoreRow = () => {
                        removeLoadMoreRow();
                        if (cursor >= combos.length) return;
                        const remaining = combos.length - cursor;
                        const nextBatch = Math.min(PAGE_SIZE, remaining);
                        const moreTr = document.createElement('tr');
                        moreTr.className = 'variant-load-more-row';
                        moreTr.style.cssText = 'cursor:pointer; background:#eff6ff;';
                        moreTr.innerHTML = `<td colspan="${colSpanCount}" style="text-align:center; padding:12px; font-weight:700; color:#1d4ed8; font-size:13px;">
                            <i class="fas fa-arrow-down me-1"></i> Showing ${cursor} of ${combos.length} variants — scroll down or click to load next ${nextBatch}
                        </td>`;
                        moreTr.addEventListener('click', loadNextBatch);
                        variantsBody.appendChild(moreTr);
                    };

                    const loadNextBatch = () => {
                        if (isLoadingBatch || renderToken !== _variantRenderToken || cursor >= combos.length) return;
                        isLoadingBatch = true;
                        removeLoadMoreRow();
                        const frag = document.createDocumentFragment();
                        const end = Math.min(cursor + PAGE_SIZE, combos.length);
                        for (; cursor < end; cursor++) {
                            frag.appendChild(buildComboRow(combos[cursor], cursor));
                        }
                        variantsBody.appendChild(frag);
                        toggleFactorColumns();
                        if (cursor < combos.length) {
                            appendLoadMoreRow();
                        } else {
                            _pendingRenderFlush = null;
                            window._activeVariantLoadNext = null;
                        }
                        isLoadingBatch = false;
                    };

                    window._activeVariantLoadNext = loadNextBatch;
                    _pendingRenderFlush = () => {
                        if (renderToken !== _variantRenderToken) return;
                        removeLoadMoreRow();
                        const restFrag = document.createDocumentFragment();
                        for (; cursor < combos.length; cursor++) {
                            restFrag.appendChild(buildComboRow(combos[cursor], cursor));
                        }
                        variantsBody.appendChild(restFrag);
                        toggleFactorColumns();
                        window._activeVariantLoadNext = null;
                    };

                    const scrollContainer = getScrollParent(variantsBody);
                    if (!window._variantScrollTargetBound || window._variantScrollTargetBound !== scrollContainer) {
                        window._variantScrollTargetBound = scrollContainer;
                        scrollContainer.addEventListener('scroll', function() {
                            if (typeof window._activeVariantLoadNext !== 'function') return;
                            const isWin = (scrollContainer === window);
                            const scrollTop = isWin ? window.scrollY : scrollContainer.scrollTop;
                            const clientH = isWin ? window.innerHeight : scrollContainer.clientHeight;
                            const scrollH = isWin ? document.documentElement.scrollHeight : scrollContainer.scrollHeight;
                            if (scrollTop + clientH >= scrollH - 120) {
                                window._activeVariantLoadNext();
                            }
                        }, { passive: true });
                    }

                    // Render only first 30 variants immediately
                    loadNextBatch();
                }

            }



            // Sync product title with combinations

            if (productNameInput) {

                productNameInput.addEventListener('input', function() {

                    const attrs = getDefinedAttributes();

                    if (attrs.length === 0) {

                        const baseInput = document.querySelector('input.base-name-input');

                        if (baseInput) baseInput.value = this.value;

                        const vb = document.getElementById('variantsBody') || document.querySelector('#variantsTable tbody');

                        const baseItemSerialInp = vb?.querySelector('input[name="variant_serial_no[]"]');

                        const savedBaseSerial = (window.existingProductVariants && window.existingProductVariants[0])

                            ? (window.existingProductVariants[0].serial_no || window.existingProductVariants[0].serial || '')

                            : '';

                        if (baseItemSerialInp && baseItemSerialInp.dataset.manualSerial !== '1' && !savedBaseSerial) {

                            baseItemSerialInp.value = `${getProductPrefix(this.value)}-0001`;

                        }

                    } else {

                        syncAttributesToVariants();

                    }

                });

            }

            // Sync General Tab Unique Code (#item_number) <-> Matrix Serial No column (variant_item_number[])

            const generalItemNumInput = document.getElementById('item_number');

            if (generalItemNumInput) {

                generalItemNumInput.addEventListener('input', function() {

                    const vb = document.getElementById('variantsBody') || document.querySelector('#variantsTable tbody');

                    const firstUniqueInp = vb?.querySelector('input[name="variant_item_number[]"]');

                    const attrs = getDefinedAttributes();

                    if (firstUniqueInp && (attrs.length === 0 || firstUniqueInp.dataset.manualItemNumber !== '1')) {

                        firstUniqueInp.value = this.value;

                    }

                });

            }

            const variantsTbodyEl = document.getElementById('variantsBody') || document.querySelector('#variantsTable tbody');

            if (variantsTbodyEl) {

                variantsTbodyEl.addEventListener('input', function(e) {

                    if (e.target.name === 'variant_serial_no[]') {

                        e.target.dataset.manualSerial = '1';

                    }

                    if (e.target.name === 'variant_item_number[]') {

                        e.target.dataset.manualItemNumber = '1';

                        const genInp = document.getElementById('item_number');

                        if (genInp) {

                            const allUniqueInps = Array.from(variantsTbodyEl.querySelectorAll('input[name="variant_item_number[]"]'));

                            const firstVal = allUniqueInps[0] ? allUniqueInps[0].value.trim() : '';

                            const firstNonEmpty = allUniqueInps.map(el => el.value.trim()).find(v => v !== '') || '';

                            genInp.value = firstVal || firstNonEmpty;

                        }

                    }

                });

            }



            // Sync general price inputs

            if (genSaleInput) {

                genSaleInput.addEventListener('input', function() {

                    const attrs = getDefinedAttributes();

                    if (attrs.length === 0) {

                        const baseSale = document.querySelector('.base-sale-input');

                        if (baseSale) baseSale.value = this.value;

                    }

                });

            }

            if (genCostInput) {

                genCostInput.addEventListener('input', function() {

                    const attrs = getDefinedAttributes();

                    if (attrs.length === 0) {

                        const baseCost = document.querySelector('.base-purch-input');

                        if (baseCost) baseCost.value = this.value;

                    }

                });

            }



            function addBaseVariantRow() {

                const tr = document.createElement('tr');

                const productName = productNameInput ? (productNameInput.value || '') : '';

                const baseUnitName = unitDropdown ? unitDropdown.options[unitDropdown.selectedIndex].text.split(' ')[0] : 'Pcs';

                const isCartonMode = unitDropdown && unitDropdown.value === 'by_cartons';

                const masterUnitName = window.getMasterUnitName ? window.getMasterUnitName() : (isCartonMode ? 'Carton' : baseUnitName);

                const activePacking = window.getActivePackingInfo ? window.getActivePackingInfo() : { pieces: 1 };

                const savedBase = (window.existingProductVariants && window.existingProductVariants.length > 0) ? window.existingProductVariants[0] : null;

                const defaultConv = (savedBase && savedBase.conv_factor !== undefined) ? savedBase.conv_factor : (activePacking.pieces > 1 ? activePacking.pieces : (isCartonMode ? '' : '1'));

                const initSale = (savedBase && savedBase.sale_price !== undefined) ? savedBase.sale_price : (genSaleInput ? (genSaleInput.value || '1.00') : '1.00');

                const initCost = (savedBase && (savedBase.purch_price !== undefined || savedBase.purchase_price !== undefined)) ? (savedBase.purch_price || savedBase.purchase_price) : (genCostInput ? (genCostInput.value || '0.00') : '0.00');

                const baseWholesale = (savedBase && savedBase.wholesale_price !== undefined) ? savedBase.wholesale_price : '0.00';

                const baseStock = (savedBase && savedBase.stock !== undefined) ? savedBase.stock : '0';

                const baseSerial = (savedBase && (savedBase.serial_no || savedBase.serial)) ? (savedBase.serial_no || savedBase.serial) : `${getProductPrefix(productName)}-0001`;

                const baseRef = (savedBase && (savedBase.sku || savedBase.ref)) ? (savedBase.sku || savedBase.ref) : (window.existingProduct ? (window.existingProduct.item_code || '') : '');

                const rawBaseItemNum = savedBase ? (savedBase.item_number ?? savedBase.item_no ?? '') : '';

                const baseItemNumber = String(rawBaseItemNum).trim() !== '' ? String(rawBaseItemNum).trim() : (document.getElementById('item_number')?.value.trim() || '');

                const baseBarcode = (savedBase && savedBase.barcode) ? savedBase.barcode : generateRandomBarcode();

                const baseLocation = (savedBase && savedBase.location) ? savedBase.location : (document.getElementById('remarks')?.value.trim() || '');



                tr.innerHTML = `

                    <td class="text-center p-1 col-select">

                        <input type="checkbox" class="form-check-input" checked disabled>

                        <input type="hidden" name="variant_is_base[]" value="1">

                        <input type="hidden" name="variant_size[]" value="-">

                        <input type="hidden" name="variant_color[]" value="-">

                        <input type="hidden" name="variant_unit[]" class="variant-unit-hidden" value="${masterUnitName}">

                        <input type="hidden" name="variant_alert_qty[]" value="0">

                    </td>

                    <td class="p-1 col-serial text-center">

                        <input type="text" class="form-control form-control-sm text-center fw-bold text-primary font-monospace" name="variant_item_number[]" value="${escapeHtml(baseItemNumber)}" placeholder="Unique Code" style="font-size:15px; max-width:125px;">

                    </td>

                    <td class="p-1 col-ref">

                        <input type="text" class="form-control form-control-sm text-muted font-monospace" name="variant_ref[]" value="${escapeHtml(baseRef)}" placeholder="Ref">

                    </td>

                    <td class="p-1 col-item-number text-center">

                        <input type="text" class="form-control form-control-sm text-center font-monospace text-primary fw-bold" name="variant_serial_no[]" value="${escapeHtml(baseSerial)}" placeholder="Item #">

                    </td>

                    <td class="p-1 col-name">

                        <input type="text" class="form-control form-control-sm base-name-input fw-bold" name="variant_name[]" value="${productName}" placeholder="Product Name">

                    </td>

                    <td class="p-1 col-sales-desc">

                        <input type="text" class="form-control form-control-sm variant-sales-desc-input" name="variant_sales_desc[]" value="${escapeHtml((savedBase && savedBase.sales_desc) ? savedBase.sales_desc : '')}" placeholder="Sale Description">

                    </td>

                    <td class="p-1 text-muted fst-italic col-attrs" style="font-size:14px;">

                        Standard (No Attributes)

                    </td>

                    <td class="p-1 col-image text-center">

                        ${window.renderVariantImageCellHtml ? window.renderVariantImageCellHtml((savedBase && savedBase.image) ? savedBase.image : '', productName) : ''}

                    </td>

                    <td class="p-1 col-storage-type">

                        ${window.renderStorageTypeCellHtml ? window.renderStorageTypeCellHtml('base_' + Date.now(), 'warehouse', null) : ''}

                    </td>

                    <td class="p-1 col-location">

                        ${window.renderLocationSelectHtml ? window.renderLocationSelectHtml(baseLocation, 'warehouse', null) : `<input type="text" class="form-control form-control-sm variant-location-input" name="variant_location[]" value="${baseLocation}" placeholder="Rack / Shelf">`}

                    </td>

                    <td class="p-1 col-stock">

                        <input type="number" class="form-control form-control-sm text-center fw-bold text-primary stock-input" name="variant_stock[]" step="any" value="${baseStock}" placeholder="0">

                    </td>

                    <td class="p-0 conv-col col-conv">

                        <input type="number" class="form-control form-control-sm conv-factor-input text-center fw-bold ${isCartonMode || activePacking.pieces > 1 ? 'text-primary' : ''}" name="variant_conv_factor[]" step="any" value="${defaultConv}" placeholder="1" style="border-radius:0; border:1px solid #dee2e6; height:28px; background:#fff;">

                    </td>

                    

                    <td class="p-1 col-sale"><input type="number" class="form-control form-control-sm base-sale-input" name="variant_sale_price[]" step="any" value="${initSale}" placeholder="0.00" required></td>

                    <td class="p-1 col-sky-pcode"><input type="text" class="form-control form-control-sm variant-sky-pcode-input font-monospace text-uppercase fw-bold bg-light" name="variant_sky_pcode[]" value="${window.encodeToPCode ? window.encodeToPCode(initSale || 0) : ''}" readonly style="font-size:15px;" title="Sky P-Code"></td>

                    <td class="p-1 col-cost"><input type="number" class="form-control form-control-sm base-purch-input" name="variant_purchase_price[]" step="any" value="${initCost}" placeholder="0.00" required></td>

                    <td class="p-1 col-wholesale"><input type="number" class="form-control form-control-sm base-wholesale-input" name="variant_wholesale_price[]" step="any" placeholder="0.00" value="${baseWholesale}"></td>

                    <td class="p-1 col-rot-pcode"><input type="text" class="form-control form-control-sm variant-rot-pcode-input font-monospace text-uppercase fw-bold bg-light" name="variant_rot_pcode[]" value="${window.encodeToPCode ? window.encodeToPCode(baseWholesale || 0) : ''}" readonly style="font-size:15px;" title="Rot P-Code"></td>

                    <td class="p-1 col-barcode"><input type="text" class="form-control form-control-sm font-monospace" name="variant_barcode[]" value="${baseBarcode}" placeholder="Barcode"></td>

                    <td class="p-1 text-center col-action">

                        <span class="badge bg-primary px-2 py-1" style="font-size:10px;">Base</span>

                    </td>

                `;

                variantsBody.appendChild(tr);



                const baseSaleInp = tr.querySelector('.base-sale-input');

                const basePurchInp = tr.querySelector('.base-purch-input');

                if (baseSaleInp) {

                    baseSaleInp.addEventListener('input', function() {

                        if (genSaleInput) genSaleInput.value = this.value;

                    });

                }

                if (basePurchInp) {

                    basePurchInp.addEventListener('input', function() {

                        if (genCostInput) genCostInput.value = this.value;

                    });

                }

                toggleFactorColumns();

            }



            
        // =========================================================
        // Drag-and-Drop Column Reordering for Variants Table
        // =========================================================
        // =========================================================
        // Drag-and-Drop Column Reordering & Width Resizing for Variants Table
        // =========================================================
        const VAR_COL_ORDER_KEY = 'kent_variants_col_order_v3';
        const VAR_COL_WIDTHS_KEY = 'kent_variants_col_widths_v2';

        function getColKey(el) {
            if (!el) return '';
            if (el.dataset && el.dataset.colKey) return el.dataset.colKey;
            for (let c of el.classList) {
                if (c.startsWith('col-')) return c;
            }
            return '';
        }

        window.getSavedVariantColOrder = function() {
            try {
                const saved = localStorage.getItem(VAR_COL_ORDER_KEY);
                if (saved) {
                    const arr = JSON.parse(saved);
                    if (Array.isArray(arr) && arr.length > 0) return arr;
                }
            } catch(e) {}
            return null;
        };

        window.saveVariantColOrder = function(orderArray) {
            try {
                localStorage.setItem(VAR_COL_ORDER_KEY, JSON.stringify(orderArray));
            } catch(e) {}
        };

        window.getSavedVariantColWidths = function() {
            try {
                const saved = localStorage.getItem(VAR_COL_WIDTHS_KEY);
                if (saved) return JSON.parse(saved);
            } catch(e) {}
            return {};
        };

        window.saveVariantColWidths = function(widths) {
            try {
                localStorage.setItem(VAR_COL_WIDTHS_KEY, JSON.stringify(widths));
            } catch(e) {}
        };

        window.applySavedColumnOrder = function() {
            const table = document.getElementById('variantsTable');
            if (!table) return;
            const thead = table.querySelector('thead');
            if (!thead) return;
            const headerRow = thead.querySelector('tr');
            if (!headerRow) return;

            const savedOrder = window.getSavedVariantColOrder();
            if (savedOrder && savedOrder.length > 0) {
                const actionTh = headerRow.querySelector('.col-action');
                const thMap = {};
                Array.from(headerRow.children).forEach(th => {
                    const key = getColKey(th);
                    if (key && key !== 'col-select' && key !== 'col-action') {
                        thMap[key] = th;
                    }
                });

                savedOrder.forEach(key => {
                    if (thMap[key]) {
                        if (actionTh) {
                            headerRow.insertBefore(thMap[key], actionTh);
                        } else {
                            headerRow.appendChild(thMap[key]);
                        }
                    }
                });
            }

            // Sync all tbody rows to match the header row sequence
            const currentThKeys = Array.from(headerRow.children).map(th => getColKey(th)).filter(Boolean);
            const tbody = table.querySelector('tbody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('tr');
            rows.forEach(tr => {
                const tdMap = {};
                Array.from(tr.children).forEach(td => {
                    const key = getColKey(td);
                    if (key) tdMap[key] = td;
                });

                currentThKeys.forEach(key => {
                    if (key && tdMap[key]) {
                        tr.appendChild(tdMap[key]);
                    }
                });
            });
        };

        // 1. Column Reordering by Header Drag & Drop (Changes Column Position)
        window.initDraggableVariantColumns = function() {
            const table = document.getElementById('variantsTable');
            if (!table) return;
            const thead = table.querySelector('thead');
            if (!thead) return;
            const headerRow = thead.querySelector('tr');
            if (!headerRow) return;

            const ths = headerRow.querySelectorAll('th');
            ths.forEach(th => {
                const key = getColKey(th);
                if (key === 'col-select' || key === 'col-action') {
                    th.removeAttribute('draggable');
                    return;
                }

                th.setAttribute('draggable', 'true');
                th.style.cursor = 'grab';
                th.title = (th.title ? th.title.replace(/ \| Drag to reorder column/g, '') + ' | ' : '') + 'Drag to reorder column';

                if (!th.dataset.dragColBound) {
                    th.dataset.dragColBound = 'true';

                    th.addEventListener('dragstart', function(e) {
                        if (e.target.closest('.vt-col-resizer') || e.target.closest('button') || e.target.closest('input')) {
                            e.preventDefault();
                            return;
                        }
                        window.draggedVariantColTh = this;
                        this.classList.add('th-dragging');
                        e.dataTransfer.effectAllowed = 'move';
                        e.dataTransfer.setData('text/plain', getColKey(this));
                    });

                    th.addEventListener('dragend', function() {
                        this.classList.remove('th-dragging');
                        ths.forEach(t => t.classList.remove('th-drag-over-left', 'th-drag-over-right'));
                        window.draggedVariantColTh = null;
                    });

                    th.addEventListener('dragover', function(e) {
                        e.preventDefault();
                        if (!window.draggedVariantColTh || window.draggedVariantColTh === this) return;
                        e.dataTransfer.dropEffect = 'move';

                        const rect = this.getBoundingClientRect();
                        const relX = e.clientX - rect.left;
                        ths.forEach(t => t.classList.remove('th-drag-over-left', 'th-drag-over-right'));
                        if (relX < rect.width / 2) {
                            this.classList.add('th-drag-over-left');
                        } else {
                            this.classList.add('th-drag-over-right');
                        }
                    });

                    th.addEventListener('drop', function(e) {
                        e.preventDefault();
                        ths.forEach(t => t.classList.remove('th-drag-over-left', 'th-drag-over-right'));
                        const srcTh = window.draggedVariantColTh;
                        if (!srcTh || srcTh === this) return;

                        const rect = this.getBoundingClientRect();
                        const relX = e.clientX - rect.left;
                        const insertBefore = relX < rect.width / 2;

                        if (insertBefore) {
                            headerRow.insertBefore(srcTh, this);
                        } else {
                            headerRow.insertBefore(srcTh, this.nextSibling);
                        }

                        const newThOrder = Array.from(headerRow.children)
                            .map(h => getColKey(h))
                            .filter(k => k && k !== 'col-select' && k !== 'col-action');

                        window.saveVariantColOrder(newThOrder);
                        window.applySavedColumnOrder();
                        if (window.initVariantColResizers) window.initVariantColResizers();
                    });
                }
            });
        };

        // 2. Column Width Resizing (Changes Column Portion / Width by Dragging Edge)
        window.initVariantColResizers = function() {
            const table = document.getElementById('variantsTable');
            if (!table) return;
            const savedWidths = window.getSavedVariantColWidths();

            const ths = table.querySelectorAll('thead th');
            ths.forEach(th => {
                const colKey = getColKey(th);
                if (!colKey || colKey === 'col-select') return;

                // Apply saved width if available
                if (savedWidths[colKey]) {
                    const w = parseInt(savedWidths[colKey], 10);
                    if (w > 35) {
                        th.style.width = w + 'px';
                        th.style.minWidth = w + 'px';
                    }
                }

                // Remove existing resizer if present to avoid duplicate handlers
                const existing = th.querySelector('.vt-col-resizer');
                if (existing) existing.remove();

                const resizer = document.createElement('div');
                resizer.className = 'vt-col-resizer';
                resizer.title = 'Drag to adjust column portion / width (Double-click to reset)';
                th.appendChild(resizer);

                resizer.addEventListener('mousedown', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const startX = e.pageX;
                    const startW = th.offsetWidth;
                    let hasMoved = false;

                    resizer.classList.add('is-resizing');
                    document.body.classList.add('vt-col-resizing');

                    function onMouseMove(moveEvent) {
                        const diff = moveEvent.pageX - startX;
                        if (Math.abs(diff) > 2) hasMoved = true;

                        const minW = 50;
                        const newW = Math.max(minW, Math.round(startW + diff));

                        th.style.width = newW + 'px';
                        th.style.minWidth = newW + 'px';
                    }

                    function onMouseUp() {
                        document.removeEventListener('mousemove', onMouseMove);
                        document.removeEventListener('mouseup', onMouseUp);

                        resizer.classList.remove('is-resizing');
                        document.body.classList.remove('vt-col-resizing');

                        if (hasMoved) {
                            const curWidths = window.getSavedVariantColWidths();
                            curWidths[colKey] = th.offsetWidth;
                            window.saveVariantColWidths(curWidths);
                        }
                    }

                    document.addEventListener('mousemove', onMouseMove);
                    document.addEventListener('mouseup', onMouseUp);
                });

                // Double click to reset width
                resizer.addEventListener('dblclick', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    th.style.width = '';
                    th.style.minWidth = '';
                    const curWidths = window.getSavedVariantColWidths();
                    delete curWidths[colKey];
                    window.saveVariantColWidths(curWidths);
                });
            });
        };

        function toggleFactorColumns() {

                if (window.applySavedColumnOrder) window.applySavedColumnOrder();
                if (window.initDraggableVariantColumns) window.initDraggableVariantColumns();
                if (window.initVariantColResizers) window.initVariantColResizers();

                if (!unitDropdown) return;

                const mode = unitDropdown.value;

                const isWeight = (mode === 'by_kg' || mode === 'by_gm' || mode === 'by_ton');

                const isCarton = (mode === 'by_cartons');



                const headerEl = document.getElementById('convFactorHeader');

                if (headerEl) {

                    if (isCarton) headerEl.textContent = 'Pcs / Carton';

                    else if (isWeight) headerEl.textContent = 'Conv Factor';

                    else headerEl.textContent = 'Conv / Pack';

                }



                document.querySelectorAll('.conv-col').forEach(el => {

                    el.style.display = (isCarton || isWeight) ? '' : 'none';

                });

                if (typeof applyVariantColVisibility === 'function') {

                    applyVariantColVisibility();

                }

            }



            if (unitDropdown) {

                $(unitDropdown).on('change', function() {

                    toggleFactorColumns();

                });

                toggleFactorColumns();

            }



            // Deactivate variant button from matrix (Edit mode - does NOT delete, marks as inactive)

            variantsBody.addEventListener('click', function(e) {

                const deactivateBtn = e.target.closest('.deactivate-var-btn');

                if (deactivateBtn) {

                    const row = deactivateBtn.closest('tr');

                    if (!row) return;

                    // Check if already deactivated
                    const alreadyDeactivated = row.classList.contains('variant-deactivated');

                    if (alreadyDeactivated) {
                        // Re-activate: remove deactivated state
                        row.classList.remove('variant-deactivated');
                        row.style.opacity = '';
                        row.style.background = '';
                        // Remove hidden is_active=0 input
                        const hiddenInput = row.querySelector('.variant-deactivate-flag');
                        if (hiddenInput) hiddenInput.remove();
                        const activeInput = row.querySelector('.variant-is-active-input');
                        if (activeInput) activeInput.value = '1';
                        // Update button icon back
                        deactivateBtn.innerHTML = '<i class="fas fa-ban" style="font-size:11px;"></i>';
                        deactivateBtn.title = 'Deactivate Variant';
                        deactivateBtn.classList.remove('btn-warning');
                        deactivateBtn.classList.add('btn-outline-warning');
                        return;
                    }

                    // Show SweetAlert2 confirmation modal
                    Swal.fire({
                        title: 'Deactivate Variant?',
                        html: `<div class="text-start">
                            <p class="mb-2">Are you sure you want to <strong>deactivate</strong> this variant?</p>
                            <p class="text-muted small mb-0">After deactivating, this variant will be inactive in the system. You can re-activate it later.</p>
                        </div>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f59e0b',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fas fa-ban me-1"></i> Yes, Deactivate',
                        cancelButtonText: '<i class="fas fa-times me-1"></i> No, Cancel',
                        reverseButtons: true,
                        focusCancel: true,
                    }).then((result) => {

                        if (result.isConfirmed) {

                            // Mark row as deactivated visually
                            row.classList.add('variant-deactivated');
                            row.style.opacity = '0.45';
                            row.style.background = '#fff3cd';

                            // Add hidden input so backend knows this variant is inactive
                            // We use the barcode or index to match variants on save
                            const barcodeInput = row.querySelector('input[name="variant_barcode[]"]');
                            const barcode = barcodeInput ? barcodeInput.value : '';

                            // Add a hidden flag for deactivation
                            const activeInput = row.querySelector('.variant-is-active-input');
                            if (activeInput) activeInput.value = '0';
                            if (!row.querySelector('.variant-deactivate-flag')) {
                                const hiddenInput = document.createElement('input');
                                hiddenInput.type = 'hidden';
                                hiddenInput.name = 'variant_deactivate_barcode[]';
                                hiddenInput.value = barcode;
                                hiddenInput.className = 'variant-deactivate-flag';
                                row.appendChild(hiddenInput);
                            }

                            // Update button to show activated state (click again to re-activate)
                            deactivateBtn.innerHTML = '<i class="fas fa-redo" style="font-size:10px;"></i>';
                            deactivateBtn.title = 'Re-activate Variant (click to undo)';
                            deactivateBtn.classList.remove('btn-outline-warning');
                            deactivateBtn.classList.add('btn-warning');

                            // Update badge count (deactivated ones are still in DOM)
                            const remaining = variantsBody.querySelectorAll('tr:not(.variant-deactivated)').length;
                            if (matrixBadge) matrixBadge.textContent = `${remaining} Active Variants`;
                            const topCountEl = document.getElementById('topVariantsCount');
                            if (topCountEl) topCountEl.textContent = remaining;

                        }

                    });

                }

            });



            // Add Custom Row button in Matrix

            const enableVariantsBtn = document.getElementById('enableVariantsBtn');

            if (enableVariantsBtn) {

                enableVariantsBtn.addEventListener('click', function() {

                    const tr = document.createElement('tr');

                    const pName = productNameInput ? (productNameInput.value.trim() || 'Product') : 'Product';

                    const isCarton = unitDropdown && unitDropdown.value === 'by_cartons';

                    const masterUnitName = window.getMasterUnitName ? window.getMasterUnitName() : (isCarton ? 'Carton' : 'Pcs');

                    const activePacking = window.getActivePackingInfo ? window.getActivePackingInfo() : { pieces: 1 };

                    const defaultConv = activePacking.pieces > 1 ? activePacking.pieces : (isCarton ? '6' : '1');

                    const customVb = document.getElementById('variantsBody') || document.querySelector('#variantsTable tbody');

                    const prefixSourceName = document.getElementById('product_name')?.value || (window.existingProduct?.item_name || 'Item');

                    const prefix = getProductPrefix(prefixSourceName);

                    const existingSerials = new Set(Array.from((customVb || document).querySelectorAll('input[name="variant_serial_no[]"]')).map(el => el.value.trim()));

                    let nextNum = (customVb ? customVb.querySelectorAll('tr').length : 0) + 1;

                    let nextItemSerial = `${prefix}-${String(nextNum).padStart(4, '0')}`;

                    while (existingSerials.has(nextItemSerial)) {

                        nextNum++;

                        nextItemSerial = `${prefix}-${String(nextNum).padStart(4, '0')}`;

                    }

                    tr.innerHTML = `

                        <td class="text-center p-1 col-select">

                            <input type="checkbox" class="form-check-input variant-row-check">

                            <input type="hidden" name="variant_is_base[]" value="0">

                            <input type="hidden" name="variant_unit[]" class="variant-unit-hidden" value="${masterUnitName}">

                            <input type="hidden" name="variant_alert_qty[]" value="0">

                        </td>

                        <td class="p-1 col-serial text-center">

                            <input type="text" class="form-control form-control-sm text-center fw-bold text-primary font-monospace" name="variant_item_number[]" value="" placeholder="Unique Code" style="font-size:15px; max-width:125px;">

                        </td>

                        <td class="p-1 col-ref">

                            <input type="text" class="form-control form-control-sm text-muted font-monospace" name="variant_ref[]" value="" placeholder="Ref">

                        </td>

                        <td class="p-1 col-item-number text-center">

                            <input type="text" class="form-control form-control-sm text-center font-monospace text-primary fw-bold" name="variant_serial_no[]" value="${escapeHtml(nextItemSerial)}" placeholder="Item #">

                        </td>

                        <td class="p-1 col-name">

                            <input type="text" class="form-control form-control-sm" name="variant_name[]" value="${pName} - New Variant">

                        </td>

                        <td class="p-1 col-sales-desc">

                            <input type="text" class="form-control form-control-sm variant-sales-desc-input" name="variant_sales_desc[]" value="" placeholder="Sale Description">

                        </td>

                        <td class="p-1 col-attrs">

                            <div class="d-flex gap-1">

                                <input type="text" class="form-control form-control-sm" name="variant_size[]" placeholder="Size" style="width:50%;font-size:14px;height:36px;">

                                <input type="text" class="form-control form-control-sm" name="variant_color[]" placeholder="Color" style="width:50%;font-size:14px;height:36px;">

                            </div>

                        </td>

                        <td class="p-1 col-image text-center">

                            ${window.renderVariantImageCellHtml ? window.renderVariantImageCellHtml('', productName) : ''}

                        </td>

                        <td class="p-1 col-storage-type">

                            ${window.renderStorageTypeCellHtml ? window.renderStorageTypeCellHtml('custom_' + Date.now() + '_' + Math.floor(Math.random() * 1000), 'warehouse', null) : ''}

                        </td>

                        <td class="p-1 col-location">

                            ${window.renderLocationSelectHtml ? window.renderLocationSelectHtml(document.getElementById('remarks')?.value.trim() || '', 'warehouse', null) : `<input type="text" class="form-control form-control-sm variant-location-input" name="variant_location[]" placeholder="Rack / Shelf">`}

                        </td>

                        <td class="p-1 col-stock"><input type="number" class="form-control form-control-sm text-center fw-bold text-primary stock-input" name="variant_stock[]" value="0"></td>

                        <td class="p-0 conv-col col-conv"><input type="text" class="form-control form-control-sm text-center fw-bold text-success" name="variant_conv_factor[]" value="${defaultConv}" style="border-radius:0; border:1px solid #198754; height:36px; font-size:15px;"></td>

                        <td class="p-1 col-sale"><input type="number" class="form-control form-control-sm sale-price-input" name="variant_sale_price[]" value="${genSaleInput?.value || '1.00'}" required></td>

                        <td class="p-1 col-sky-pcode"><input type="text" class="form-control form-control-sm variant-sky-pcode-input font-monospace text-uppercase fw-bold bg-light" name="variant_sky_pcode[]" value="${window.encodeToPCode ? window.encodeToPCode(genSaleInput?.value || 1.00) : ''}" readonly style="font-size:15px;" title="Sky P-Code"></td>

                        <td class="p-1 col-cost"><input type="number" class="form-control form-control-sm purch-price-input" name="variant_purchase_price[]" value="${genCostInput?.value || '0.00'}" required></td>

                        <td class="p-1 col-wholesale"><input type="number" class="form-control form-control-sm wholesale-price-input" name="variant_wholesale_price[]" value="0.00"></td>

                        <td class="p-1 col-rot-pcode"><input type="text" class="form-control form-control-sm variant-rot-pcode-input font-monospace text-uppercase fw-bold bg-light" name="variant_rot_pcode[]" value="${window.encodeToPCode ? window.encodeToPCode(0) : ''}" readonly style="font-size:15px;" title="Rot P-Code"></td>

                        <td class="p-1 col-barcode"><input type="text" class="form-control form-control-sm font-monospace" name="variant_barcode[]" value="${generateRandomBarcode()}" placeholder="Barcode"></td>

                        <td class="p-1 text-center col-action"><button type="button" class="btn btn-sm btn-outline-warning deactivate-var-btn p-0 px-1" title="Deactivate Variant" style="height:24px;width:24px;"><i class="fas fa-ban" style="font-size:11px;"></i></button></td>

                    `;

                    variantsBody.appendChild(tr);

                    toggleFactorColumns();

                });

            }



            // Mobile Add Variant helper

            window.mobileAddVariant = function() {

                if (enableVariantsBtn) enableVariantsBtn.click();

            };



            // Close floating dropdowns on window scroll

            window.addEventListener('scroll', function() {

                closeValueSuggestDropdown();

                closeExcludeDropdown();

            }, { passive: true });



            // Initialize Attributes & Variants on page load
            let existingSavedAttrs = window.existingProductAttributes;
            if (typeof existingSavedAttrs === 'string') {
                try { existingSavedAttrs = JSON.parse(existingSavedAttrs); } catch(e) {}
            }
            if (typeof existingSavedAttrs === 'string') {
                try { existingSavedAttrs = JSON.parse(existingSavedAttrs); } catch(e) {}
            }

            if (window.isEditMode && existingSavedAttrs && Array.isArray(existingSavedAttrs) && existingSavedAttrs.length > 0) {

                existingSavedAttrs.forEach(a => {

                    if (a.name && Array.isArray(a.values) && a.values.length > 0) {

                        createAttributeRow(a.name, a.values);

                        if (a.configurations && typeof a.configurations === 'object') {

                            attributeConfigurations[a.name] = a.configurations;

                        }

                    }

                });

                syncAttributesToVariants();

            } else if (window.isEditMode && window.existingProductVariants && window.existingProductVariants.length > 0) {

                const rawVars = window.existingProductVariants;

                const isMultiVariant = rawVars.length > 1 || (rawVars[0] && ((rawVars[0].size && rawVars[0].size !== '-' && rawVars[0].size !== '') || (rawVars[0].color && rawVars[0].color !== '-' && rawVars[0].color !== '')));

                

                if (isMultiVariant) {

                    const firstVar = rawVars[0];

                    const match = firstVar.name ? firstVar.name.match(/\((.*?)\)$/) : null;

                    

                    if (match && match[1]) {

                        const parts = match[1].split(' / ').map(s => s.trim());

                        const attrPositions = [];

                        for (let i = 0; i < parts.length; i++) {

                            attrPositions.push(new Set());

                        }

                        rawVars.forEach(v => {

                            const m = v.name ? v.name.match(/\((.*?)\)$/) : null;

                            if (m && m[1]) {

                                const p = m[1].split(' / ').map(s => s.trim());

                                p.forEach((val, idx) => {

                                    if (attrPositions[idx] && val) attrPositions[idx].add(val);

                                });

                            }

                        });

                        

                        const attrNames = [];

                        attrPositions.forEach((set, idx) => {

                            const arr = Array.from(set);

                            if (arr.includes(firstVar.size) && !attrNames.includes('Size')) {

                                attrNames.push('Size');

                            } else if (arr.includes(firstVar.color) && !attrNames.includes('Color')) {

                                attrNames.push('Color');

                            } else if (idx === 0 && !attrNames.includes('Brand')) {

                                attrNames.push('Brand');

                            } else {

                                attrNames.push('Attribute ' + (idx + 1));

                            }

                        });



                        attrPositions.forEach((set, idx) => {

                            createAttributeRow(attrNames[idx], Array.from(set));

                        });

                    } else {

                        const uniqueSizes = [...new Set(rawVars.map(v => v.size).filter(s => s && s !== '-'))];

                        const uniqueColors = [...new Set(rawVars.map(v => v.color).filter(c => c && c !== '-'))];

                        

                        if (uniqueSizes.length > 0) {

                            createAttributeRow('Size', uniqueSizes);

                        }

                        if (uniqueColors.length > 0) {

                            createAttributeRow('Color', uniqueColors);

                        }

                        if (uniqueSizes.length === 0 && uniqueColors.length === 0) {

                            createAttributeRow('', []);

                        }

                    }

                    

                    syncAttributesToVariants();

                } else {

                    createAttributeRow('', []);

                    addBaseVariantRow();

                }

            } else {

                createAttributeRow('', []);

                addBaseVariantRow();

            }



            // =========================================================

            // 12. FORM SUBMISSION & BACKEND SYNCHRONIZATION

            // =========================================================

            function submitProductForm(e) {

                if (e && typeof e.preventDefault === 'function') {

                    e.preventDefault();

                }



                // 1. Validate Product Name

                const pNameInput = document.getElementById('product_name');

                const pNameVal = pNameInput ? pNameInput.value.trim() : '';

                if (!pNameVal) {

                    if (pNameInput) {

                        pNameInput.focus();

                        pNameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });

                        pNameInput.style.border = '2px solid #ef4444';

                        setTimeout(() => { pNameInput.style.border = ''; }, 3000);

                    }

                    Swal.fire({

                        icon: 'warning',

                        title: 'Product Name Required',

                        text: 'Please enter a product title / name before saving.'

                    });

                    return;

                }



                // 2. Validate Category

                const catEl = document.getElementById('category-dropdown');

                const catVal = catEl ? catEl.value : '';

                if (!catVal) {

                    // Automatically switch to General Information tab so user can see Category field!

                    const genTabLink = document.querySelector('.odoo-tab-link[data-tab="tab-general"]');

                    if (genTabLink) genTabLink.click();



                    setTimeout(() => {

                        if (catEl) {

                            catEl.focus();

                            catEl.scrollIntoView({ behavior: 'smooth', block: 'center' });

                            catEl.style.border = '2px solid #ef4444';

                            catEl.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.25)';

                            setTimeout(() => {

                                catEl.style.border = '';

                                catEl.style.boxShadow = '';

                            }, 3500);

                        }

                    }, 120);



                    Swal.fire({

                        icon: 'warning',

                        title: 'Category Required',

                        text: 'Please select a Category under the General Information tab before saving!'

                    });

                    return;

                }



                const gSale = parseFloat(genSaleInput ? genSaleInput.value : 0) || 0;

                const gCost = parseFloat(genCostInput ? genCostInput.value : 0) || 0;



                // Sync Variants data to hidden main fields for backend validation compatibility

                const vStocks = document.querySelectorAll('input[name="variant_stock[]"]');

                const vSale = document.querySelectorAll('input[name="variant_sale_price[]"]');

                const vWholesale = document.querySelectorAll('input[name="variant_wholesale_price[]"]');

                const vWeight = document.querySelectorAll('input[name="variant_weight_per_piece[]"]');

                const vPurch = document.querySelectorAll('input[name="variant_purchase_price[]"]');

                const vAlert = document.querySelectorAll('input[name="variant_alert_qty[]"]');

                const vConvFactors = document.querySelectorAll('input[name="variant_conv_factor[]"]');



                let totalStock = 0;

                vStocks.forEach(el => totalStock += (parseFloat(el.value) || 0));



                let firstSale = vSale.length > 0 ? (parseFloat(vSale[0].value) || gSale) : gSale;

                let firstWholesale = vWholesale.length > 0 ? (parseFloat(vWholesale[0].value) || 0) : 0;

                let firstWeight = vWeight.length > 0 ? (parseFloat(vWeight[0].value) || 0) : 0;

                let firstPurch = vPurch.length > 0 ? (parseFloat(vPurch[0].value) || gCost) : gCost;

                let firstAlert = vAlert.length > 0 ? (parseFloat(vAlert[0].value) || 0) : 0;

                let firstConv = vConvFactors.length > 0 ? (parseFloat(vConvFactors[0].value) || 0) : 0;



                const mode = unitDropdown ? unitDropdown.value : 'by_pieces';

                if (mode === 'by_cartons') {

                    let ppb = firstConv > 0 ? firstConv : 1;

                    const bq = document.getElementById('boxes_quantity');

                    const ppbEl = document.getElementById('pieces_per_box');

                    const lp = document.getElementById('loose_pieces');

                    const pq = document.getElementById('piece_quantity');

                    if (bq) bq.value = totalStock;

                    if (ppbEl) ppbEl.value = ppb;

                    if (lp) lp.value = 0;

                    if (pq) pq.value = 0;

                } else {

                    const pq = document.getElementById('piece_quantity');

                    const bq = document.getElementById('boxes_quantity');

                    const ppbEl = document.getElementById('pieces_per_box');

                    if (pq) pq.value = totalStock;

                    if (bq) bq.value = 0;

                    if (ppbEl) ppbEl.value = 1;

                }



                const spb = document.getElementById('sale_price_per_box');

                const wp = document.getElementById('wholesale_price');

                const wpp = document.getElementById('weight_per_piece');

                const pppp = document.getElementById('purchase_price_per_piece');

                const acq = document.getElementById('alert_carton_quantity');



                if (spb) spb.value = firstSale;

                if (wp) wp.value = firstWholesale;

                if (wpp) wpp.value = firstWeight;

                if (pppp) pppp.value = firstPurch;

                if (acq) acq.value = firstAlert;



                const pCodeEl = document.getElementById('p_code');

                const skyPCodeEl = document.getElementById('sky_p_code');

                const rotPCodeEl = document.getElementById('rot_p_code');

                if (window.encodeToPCode) {

                    const skyEnc = window.encodeToPCode(firstSale);

                    const rotEnc = window.encodeToPCode(firstWholesale);

                    if (pCodeEl) pCodeEl.value = skyEnc;

                    if (skyPCodeEl) skyPCodeEl.value = skyEnc;

                    if (rotPCodeEl) rotPCodeEl.value = rotEnc;

                }



                // Submit Button Spinner on ALL save buttons

                const allSaveBtns = document.querySelectorAll('#topSaveProductBtn, #desktopSubmitBtn, #mobileSubmitBtn, button[type="submit"]');

                allSaveBtns.forEach(btn => {

                    btn.dataset.origHtml = btn.innerHTML;

                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';

                    btn.disabled = true;

                });



                const formEl = document.getElementById('productForm') || (typeof form !== 'undefined' ? form : null);

                const formData = new FormData(formEl);

                const fileInp = document.getElementById('imageInput');

                if (fileInp && fileInp.files && fileInp.files[0]) {

                    formData.set('image', fileInp.files[0]);

                }

                const definedAttrs = getDefinedAttributes();

                formData.set('attributes_data', JSON.stringify(definedAttrs));
                formData.set('can_be_sold', document.getElementById('can_be_sold') && document.getElementById('can_be_sold').checked ? 1 : 0);
                formData.set('can_be_purchased', document.getElementById('can_be_purchased') && document.getElementById('can_be_purchased').checked ? 1 : 0);

                const remInp = document.getElementById('removeImageInput');

                if (remInp) {

                    formData.set('remove_image', remInp.value);

                }

                // Pack all non-file variant_*[] arrays into a single JSON field to avoid 413 / max_input_vars limits
                const variantsPayload = {};
                const variantKeysToDelete = [];
                for (const [key, val] of formData.entries()) {
                    if (key.startsWith('variant_') && key.endsWith('[]')) {
                        if (val instanceof File) continue;
                        const baseKey = key.slice(0, -2);
                        if (!variantsPayload[baseKey]) variantsPayload[baseKey] = [];
                        variantsPayload[baseKey].push(val);
                        if (!variantKeysToDelete.includes(key)) variantKeysToDelete.push(key);
                    }
                }
                variantKeysToDelete.forEach(k => formData.delete(k));
                const rawVarFiles = formData.getAll('variant_image_file[]');
                formData.delete('variant_image_file[]');
                const BATCH_SIZE = 80;
                const totalVariants = Array.isArray(variantsPayload['variant_name']) ? variantsPayload['variant_name'].length : 0;
                const variantChunks = [];
                if (totalVariants > BATCH_SIZE) {
                    for (let start = 0; start < totalVariants; start += BATCH_SIZE) {
                        const chunkObj = {};
                        for (const [k, arr] of Object.entries(variantsPayload)) {
                            chunkObj[k] = (k === 'variant_deactivate_barcode') ? arr : (Array.isArray(arr) ? arr.slice(start, start + BATCH_SIZE) : arr);
                        }
                        variantChunks.push(chunkObj);
                    }
                    formData.set('variants_payload_json', JSON.stringify(variantChunks[0]));
                    rawVarFiles.slice(0, BATCH_SIZE).forEach((f, idx) => {
                        if (f instanceof File && f.size > 0) {
                            formData.append(`variant_image_file[${idx}]`, f);
                        }
                    });
                } else {
                    if (Object.keys(variantsPayload).length > 0) {
                        formData.set('variants_payload_json', JSON.stringify(variantsPayload));
                    }
                    rawVarFiles.forEach((f, idx) => {
                        if (f instanceof File && f.size > 0) {
                            formData.append(`variant_image_file[${idx}]`, f);
                        }
                    });
                }

                fetch(formEl.action, {

                    method: 'POST',

                    headers: {

                        'X-Requested-With': 'XMLHttpRequest',

                        'Accept': 'application/json'

                    },

                    body: formData

                })

                .then(async response => {

                    let data;

                    try {

                        data = await response.json();

                    } catch(e) {

                        data = { message: 'Server status: ' + response.status };

                    }

                    return { status: response.status, body: data };

                })

                .then(async ({ status, body }) => {

                    if (status === 200 || body.status === 'success') {
                        if (variantChunks.length > 1 && body.product_id) {
                            const csrfToken = formEl.querySelector('input[name="_token"]')?.value || '';
                            for (let c = 1; c < variantChunks.length; c++) {
                                if (submitBtn) {
                                    const doneCount = Math.min((c + 1) * BATCH_SIZE, totalVariants);
                                    submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin me-1"></i> Saving (${doneCount}/${totalVariants})...`;
                                }
                                const batchFd = new FormData();
                                batchFd.append('_token', csrfToken);
                                batchFd.append('variants_payload_json', JSON.stringify(variantChunks[c]));
                                const cStart = c * BATCH_SIZE;
                                rawVarFiles.slice(cStart, cStart + BATCH_SIZE).forEach((f, idx) => {
                                    if (f instanceof File && f.size > 0) {
                                        batchFd.append(`variant_image_file[${idx}]`, f);
                                    }
                                });
                                const bResp = await fetch(`{{ url('/products') }}/${body.product_id}/variants-batch`, {
                                    method: 'POST',
                                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                                    body: batchFd
                                });
                                if (!bResp.ok) {
                                    throw new Error('Batch ' + (c + 1) + ' failed (status ' + bResp.status + ')');
                                }
                            }
                        }

                        Swal.fire({

                            icon: 'success', 

                            title: 'Saved!',

                            text: (window.isEditMode ? 'Product updated successfully' : 'Product created successfully'), 

                            timer: 1500, 

                            showConfirmButton: false

                        }).then(() => window.location.href = "{{ route('product') }}");

                    } else {

                        let errorMsg = 'Error occurred while saving product.';

                        if (body.errors) {

                            errorMsg = Object.values(body.errors).flat().join('<br>');

                        } else if (body.message) {

                            errorMsg = body.message;

                        }

                        Swal.fire({

                            icon: 'error',

                            title: 'Validation Error',

                            html: errorMsg

                        });

                    }

                })

                .catch(err => {

                    console.error('Save error:', err);

                    Swal.fire({

                        icon: 'error',

                        title: 'Server Error',

                        text: (err && err.message) ? err.message : 'An error occurred while saving product. Please check connection and try again.'

                    });

                })

                .finally(() => {

                    allSaveBtns.forEach(btn => {

                        btn.innerHTML = btn.dataset.origHtml || '<i class="fas fa-save"></i> Update Product';

                        btn.disabled = false;

                    });

                });

            }



            const mainProductForm = document.getElementById('productForm') || (typeof form !== 'undefined' ? form : null);

            if (mainProductForm) {

                mainProductForm.addEventListener('submit', submitProductForm);

            }



            const topSaveBtn = document.getElementById('topSaveProductBtn');

            if (topSaveBtn) {

                topSaveBtn.addEventListener('click', submitProductForm);

            }



            const desktopSubmitBtn = document.getElementById('desktopSubmitBtn');

            if (desktopSubmitBtn) {

                desktopSubmitBtn.addEventListener('click', submitProductForm);

            }



            const mobileSubmitBtn = document.getElementById('mobileSubmitBtn');

            if (mobileSubmitBtn) {

                mobileSubmitBtn.addEventListener('click', submitProductForm);

            }



            // Live P-Code conversion:

            // Sky Price -> Sky P-Code

            // Rot Price (Wholesale) -> Rot P-Code

            document.addEventListener('input', function(e) {

                if (!e.target) return;



                // Sky Price typing -> updates Sky P-Code

                if (e.target.classList.contains('sale-price-input') || e.target.classList.contains('base-sale-input') || e.target.name === 'variant_sale_price[]') {

                    const tr = e.target.closest('tr');

                    if (tr) {

                        const skyPcodeInput = tr.querySelector('.variant-sky-pcode-input');

                        if (skyPcodeInput && window.encodeToPCode) {

                            skyPcodeInput.value = window.encodeToPCode(e.target.value);

                        }

                    }

                }



                // Rot Price typing -> updates Rot P-Code

                if (e.target.classList.contains('wholesale-price-input') || e.target.classList.contains('base-wholesale-input') || e.target.name === 'variant_wholesale_price[]') {

                    const tr = e.target.closest('tr');

                    if (tr) {

                        const rotPcodeInput = tr.querySelector('.variant-rot-pcode-input');

                        if (rotPcodeInput && window.encodeToPCode) {

                            rotPcodeInput.value = window.encodeToPCode(e.target.value);

                        }

                    }

                }

            });



            // =========================================================

            // 13. QUICKBOOKS POS DESKTOP STYLE: CUSTOMIZE MATRIX COLUMNS EVENT LISTENERS

            // =========================================================

            const customizeVariantsModalEl = document.getElementById('customizeVariantsModal');



            // Trigger button in header

            const customizeBtn = document.getElementById('customizeVariantColumnsBtn');

            if (customizeBtn) {

                customizeBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    showCustomizeVariantsModal();

                });

            }



            if (customizeVariantsModalEl) {

                customizeVariantsModalEl.addEventListener('show.bs.modal', function() {

                    renderVariantColumnsChecklist();

                });

                customizeVariantsModalEl.addEventListener('shown.bs.modal', function() {

                    renderVariantColumnsChecklist();

                });

                if (typeof jQuery !== 'undefined') {

                    jQuery(customizeVariantsModalEl).on('show.bs.modal shown.bs.modal', function() {

                        renderVariantColumnsChecklist();

                    });

                }

            }



            const varColSelectAllBtn = document.getElementById('varColSelectAll');

            if (varColSelectAllBtn) {

                varColSelectAllBtn.onclick = function(e) {

                    e.preventDefault();

                    const prefs = {};

                    VARIANT_COLUMNS.forEach(c => {

                        prefs[c.key] = true;

                        updateCardUI(c.key, true);

                    });

                    saveVariantColPrefs(prefs);

                    applyVariantColVisibility(prefs);

                };

            }



            const varColResetDefaultBtn = document.getElementById('varColResetDefault');

            if (varColResetDefaultBtn) {

                varColResetDefaultBtn.onclick = function(e) {

                    e.preventDefault();

                    const prefs = {};

                    VARIANT_COLUMNS.forEach(c => {

                        prefs[c.key] = c.default;

                        updateCardUI(c.key, c.default);

                    });

                    saveVariantColPrefs(prefs);

                    applyVariantColVisibility(prefs);

                };

            }



            // =========================================================

            // Right-click Context Menu (QuickBooks POS Desktop style)

            // =========================================================

            const qbContextMenu = document.getElementById('qbVariantsContextMenu');

            let contextMenuOpenedTime = 0;



            if (qbContextMenu && qbContextMenu.parentElement !== document.body) {

                document.body.appendChild(qbContextMenu);

            }



            function hideVariantsContextMenu() {

                if (!qbContextMenu) return;

                // Guard: ignore dismiss attempts within 250ms of opening (prevents premature dismissal from mouseup/click/scroll)

                if (Date.now() - contextMenuOpenedTime < 250) {

                    return;

                }

                qbContextMenu.style.setProperty('display', 'none', 'important');

            }



            function showVariantsContextMenu(clientX, clientY) {

                if (!qbContextMenu) return;

                if (qbContextMenu.parentElement !== document.body) {

                    document.body.appendChild(qbContextMenu);

                }



                // Show temporarily hidden to measure dimensions

                qbContextMenu.style.setProperty('visibility', 'hidden', 'important');

                qbContextMenu.style.setProperty('display', 'block', 'important');

                qbContextMenu.style.setProperty('opacity', '0', 'important');

                qbContextMenu.style.setProperty('z-index', '2147483647', 'important');



                const menuWidth = qbContextMenu.offsetWidth || 215;

                const menuHeight = qbContextMenu.offsetHeight || 110;



                let posX = clientX;

                let posY = clientY;



                if (posX + menuWidth > window.innerWidth - 10) {

                    posX = window.innerWidth - menuWidth - 10;

                }

                if (posY + menuHeight > window.innerHeight - 10) {

                    posY = window.innerHeight - menuHeight - 10;

                }



                posX = Math.max(10, posX);

                posY = Math.max(10, posY);



                qbContextMenu.style.setProperty('left', posX + 'px', 'important');

                qbContextMenu.style.setProperty('top', posY + 'px', 'important');

                qbContextMenu.style.setProperty('visibility', 'visible', 'important');

                qbContextMenu.style.setProperty('opacity', '1', 'important');



                contextMenuOpenedTime = Date.now();

            }



            window.showVariantsContextMenu = showVariantsContextMenu;

            window.hideVariantsContextMenu = hideVariantsContextMenu;



            const handleVariantsContextMenu = function(e) {

                const target = e.target;

                if (!target) return;



                // Match any row, cell, header, input, or container in the Generated Variants Matrix

                const isVariantsArea = target.closest('#variantsTable, #variantsContainer, #matrixBodyContainer, #generatedVariantsCard');

                if (isVariantsArea) {

                    e.preventDefault();

                    e.stopPropagation();

                    showVariantsContextMenu(e.clientX, e.clientY);

                }

            };



            // CAPTURE phase on document guarantees catching right-click before any input or library suppresses it

            document.addEventListener('contextmenu', handleVariantsContextMenu, true);



            // Also attach directly to table & container elements in bubble phase

            const variantsTableEl = document.getElementById('variantsTable');

            if (variantsTableEl) {

                variantsTableEl.addEventListener('contextmenu', handleVariantsContextMenu);

            }

            const variantsContainerEl = document.getElementById('variantsContainer');

            if (variantsContainerEl) {

                variantsContainerEl.addEventListener('contextmenu', handleVariantsContextMenu);

            }

            const genCardEl = document.getElementById('generatedVariantsCard');

            if (genCardEl) {

                genCardEl.addEventListener('contextmenu', handleVariantsContextMenu);

            }



            // Dismiss on window scroll or resize

            window.addEventListener('scroll', function() {

                if (qbContextMenu && qbContextMenu.style.display !== 'none') {

                    hideVariantsContextMenu();

                }

            }, { passive: true });



            window.addEventListener('resize', function() {

                if (qbContextMenu && qbContextMenu.style.display !== 'none') {

                    hideVariantsContextMenu();

                }

            }, { passive: true });



            // Dismiss on click outside (capture phase so it detects clicks reliably)

            document.addEventListener('click', function(e) {

                if (qbContextMenu && qbContextMenu.style.display !== 'none') {

                    if (!qbContextMenu.contains(e.target)) {

                        hideVariantsContextMenu();

                    }

                }

            }, true);



            // Dismiss on mousedown with left click outside

            document.addEventListener('mousedown', function(e) {

                if (e.button === 0 && qbContextMenu && qbContextMenu.style.display !== 'none') {

                    if (!qbContextMenu.contains(e.target)) {

                        hideVariantsContextMenu();

                    }

                }

            }, true);



            // Dismiss on Esc key

            document.addEventListener('keydown', function(e) {

                if (e.key === 'Escape') {

                    if (qbContextMenu) qbContextMenu.style.setProperty('display', 'none', 'important');

                }

            });



            // Context Menu Items Handlers

            const qbCtxCustomizeBtn = document.getElementById('qbCtxCustomizeVariantsBtn');

            if (qbCtxCustomizeBtn) {

                qbCtxCustomizeBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    e.stopPropagation();

                    if (qbContextMenu) qbContextMenu.style.setProperty('display', 'none', 'important');

                    showCustomizeVariantsModal();

                });

            }



            const qbCtxResetBtn = document.getElementById('qbCtxResetVariantsBtn');

            if (qbCtxResetBtn) {

                qbCtxResetBtn.addEventListener('click', function(e) {

                    e.preventDefault();

                    e.stopPropagation();

                    if (qbContextMenu) qbContextMenu.style.setProperty('display', 'none', 'important');

                    if (varColResetDefaultBtn) varColResetDefaultBtn.click();

                });

            }



            // =========================================================

            // VARIANT STORAGE LOCATIONS & BULK ASSIGNMENT LOGIC

            // =========================================================

            // 1. "Apply to All" button in Inventory Tab

            const btnApplyLocationToAll = document.getElementById('btnApplyLocationToAllVariants');

            if (btnApplyLocationToAll) {

                btnApplyLocationToAll.addEventListener('click', function(e) {

                    e.preventDefault();

                    const defaultLoc = document.getElementById('remarks')?.value.trim();

                    if (!defaultLoc) {

                        Swal.fire({

                            icon: 'info',

                            title: 'Location Blank',

                            text: 'Please select or enter a location in the "Default Rack / Shelf Location" field first.'

                        });

                        return;

                    }

                    const inputs = document.querySelectorAll('#variantsTable .variant-location-input');

                    if (inputs.length === 0) {

                        Swal.fire({ icon: 'warning', title: 'No Variants', text: 'No variants available in the matrix table.' });

                        return;

                    }

                    inputs.forEach(inp => {

                        inp.value = defaultLoc;

                    });

                    showSmallAlert(`Location "${defaultLoc}" applied to all ${inputs.length} variants!`, 'success');

                });

            }



            // 2. Open Variant Locations Modal Button Handler

            const btnOpenVariantLoc = document.getElementById('btnOpenVariantLocationsModal');

            if (btnOpenVariantLoc) {

                btnOpenVariantLoc.addEventListener('click', function(e) {

                    e.preventDefault();

                    window.openVariantLocationsModal();

                });

            }



            // Select all in modal table

            const modalSelectAllLocCheck = document.getElementById('modalSelectAllLocCheck');

            if (modalSelectAllLocCheck) {

                modalSelectAllLocCheck.addEventListener('change', function() {

                    document.querySelectorAll('.modal-loc-check').forEach(chk => {

                        chk.checked = modalSelectAllLocCheck.checked;

                    });

                });

            }



            // Modal: Bulk Apply to ALL

            const btnModalApplyToAll = document.getElementById('btnModalApplyToAll');

            if (btnModalApplyToAll) {

                btnModalApplyToAll.addEventListener('click', function() {

                    const val = document.getElementById('modalBulkLocationInput')?.value.trim();

                    if (!val) {

                        Swal.fire({ icon: 'info', title: 'Location Blank', text: 'Please enter a Rack or Shelf location in the bulk location box first.' });

                        return;

                    }

                    const inputs = document.querySelectorAll('#modalVariantLocationsBody .modal-row-loc-input');

                    inputs.forEach(inp => inp.value = val);

                    showSmallAlert(`All ${inputs.length} variants updated to "${val}"!`, 'success');

                });

            }



            // Modal: Bulk Apply to SELECTED

            const btnModalApplyToSelected = document.getElementById('btnModalApplyToSelected');

            if (btnModalApplyToSelected) {

                btnModalApplyToSelected.addEventListener('click', function() {

                    const val = document.getElementById('modalBulkLocationInput')?.value.trim();

                    if (!val) {

                        Swal.fire({ icon: 'info', title: 'Location Blank', text: 'Please enter a Rack or Shelf location in the bulk location box first.' });

                        return;

                    }

                    let count = 0;

                    document.querySelectorAll('#modalVariantLocationsBody tr').forEach(row => {

                        const chk = row.querySelector('.modal-loc-check');

                        if (chk && chk.checked) {

                            const inp = row.querySelector('.modal-row-loc-input');

                            if (inp) {

                                inp.value = val;

                                count++;

                            }

                        }

                    });

                    if (count === 0) {

                        Swal.fire({ icon: 'warning', title: 'No Variants Selected', text: 'Please select at least one variant checkbox from the table.' });

                    } else {

                        showSmallAlert(`Selected ${count} variants updated to "${val}"!`, 'success');

                    }

                });

            }



            // Modal: Save & Apply Locations back to matrix table

            const btnSaveVariantLocationsModal = document.getElementById('btnSaveVariantLocationsModal');

            if (btnSaveVariantLocationsModal) {

                btnSaveVariantLocationsModal.addEventListener('click', function() {

                    const matrixRows = document.querySelectorAll('#variantsTable #variantsBody tr');

                    const modalRows = document.querySelectorAll('#modalVariantLocationsBody tr');



                    modalRows.forEach(row => {

                        const idx = row.dataset.matrixIndex;

                        if (idx !== undefined && matrixRows[idx]) {

                            const newLoc = row.querySelector('.modal-row-loc-input')?.value.trim() || '';

                            const matrixInp = matrixRows[idx].querySelector('.variant-location-input');

                            if (matrixInp) {

                                matrixInp.value = newLoc;

                            }

                        }

                    });



                    // Hide modal safely

                    window.hideVariantLocationsModal();



                    Swal.fire({

                        icon: 'success',

                        title: 'Locations Saved!',

                        text: 'All variant locations have been successfully updated in the matrix table.',

                        timer: 2000,

                        showConfirmButton: false

                    });

                });

            }



            // CRITICAL: Render checklist and apply column visibility immediately on page load!

            renderVariantColumnsChecklist();

            applyVariantColVisibility(getVariantColPrefs());

        });



        // Fail-safe: Also ensure rendered once full window loads

        window.addEventListener('load', function() {

            if (typeof renderVariantColumnsChecklist === 'function') {

                renderVariantColumnsChecklist();

            }

            if (typeof applyVariantColVisibility === 'function') {

                applyVariantColVisibility();

            }

            if (window.applySavedColumnOrder) window.applySavedColumnOrder();
            if (window.initDraggableVariantColumns) window.initDraggableVariantColumns();
            if (window.initVariantColResizers) window.initVariantColResizers();

            // Vertical Tab navigation: Tab moves to same column in next row, Shift+Tab to previous row
            const variantsTableEl = document.getElementById('variantsTable');
            if (variantsTableEl && !variantsTableEl.dataset.verticalTabBound) {
                variantsTableEl.dataset.verticalTabBound = '1';
                variantsTableEl.addEventListener('keydown', function(e) {
                    if (e.key !== 'Tab' || e.ctrlKey || e.altKey || e.metaKey) return;
                    const el = e.target;
                    if (!el || !el.matches('input:not([type="hidden"]), select, textarea')) return;
                    const td = el.closest('td');
                    const tr = el.closest('tr');
                    const tbody = tr && tr.closest('tbody');
                    if (!td || !tr || !tbody) return;

                    const colIdx = Array.from(tr.children).indexOf(td);
                    const focusableSel = 'input:not([type="hidden"]):not([disabled]):not([readonly]), select:not([disabled]), textarea:not([disabled]):not([readonly])';
                    const tdFocusables = Array.from(td.querySelectorAll(focusableSel)).filter(f => f.offsetParent !== null);
                    const elemIdx = Math.max(0, tdFocusables.indexOf(el));

                    const rows = Array.from(tbody.children).filter(r => r.tagName === 'TR' && r.offsetParent !== null);
                    const rowIdx = rows.indexOf(tr);
                    if (rowIdx === -1) return;

                    const dir = e.shiftKey ? -1 : 1;
                    for (let i = rowIdx + dir; i >= 0 && i < rows.length; i += dir) {
                        const targetTd = rows[i].children[colIdx];
                        if (!targetTd) continue;
                        const targetFocusables = Array.from(targetTd.querySelectorAll(focusableSel)).filter(f => f.offsetParent !== null);
                        const targetEl = targetFocusables[elemIdx] || targetFocusables[0];
                        if (targetEl) {
                            e.preventDefault();
                            targetEl.focus();
                            if (targetEl.tagName === 'INPUT' && typeof targetEl.select === 'function') {
                                targetEl.select();
                            }
                            return;
                        }
                    }
                });
            }

        });

    </script>

    {{-- QuickBooks Unit of Measure Scripts --}}

    <script>

        window.initialProductStock = {{ (float) ($product->warehouseStocks ? $product->warehouseStocks->sum('total_pieces') : 0) }};

        window.baseUrl = "{{ url('/') }}";

        window.allUnitsList = {!! json_encode(isset($units) ? $units->pluck('name')->values()->all() : [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};

        window.allUomSets = {!! json_encode(isset($units) ? $units->toArray() : [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};

    </script>

    <script src="{{ asset('assets/js/quickbooks_uom.js') . '?v=' . time() }}"></script>
    <script>
        if (typeof window.QuickbooksUom === 'undefined') {
            document.write('<script src="{{ url('/assets/js/quickbooks_uom.js') }}"><\/script>');
        }
    </script>

    {{-- Per-Variant Unit of Measure (UoM) Modal --}}
    <div id="variantUomModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.58); z-index:4500; align-items:center; justify-content:center; padding:16px;">
        <div style="width:100%; max-width:680px; background:#fff; border-radius:14px; box-shadow:0 24px 60px rgba(15,23,42,0.3); overflow:hidden;">
            <div style="padding:14px 18px; background:linear-gradient(135deg,#1b4273 0%,#123055 100%); color:#fff; display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <h5 style="margin:0; font-size:1rem; font-weight:800;"><i class="fas fa-layer-group me-2"></i>Variant Unit of Measure</h5>
                    <div id="vuomVariantLabel" style="font-size:0.8rem; color:#cbd5e1; margin-top:2px;">-</div>
                </div>
                <button type="button" id="vuomCloseBtn" style="background:rgba(255,255,255,0.16); border:1px solid rgba(255,255,255,0.3); color:#fff; border-radius:6px; width:30px; height:30px; font-size:1.25rem; line-height:1; cursor:pointer;">&times;</button>
            </div>
            <div style="padding:16px 18px; max-height:72vh; overflow-y:auto;">
                <div id="vuomErrorBox" style="display:none; background:#fef2f2; border:1px solid #fca5a5; color:#b91c1c; border-radius:8px; padding:8px 12px; font-size:0.82rem; font-weight:600; margin-bottom:12px;"></div>
                <div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:10px; padding:12px; margin-bottom:14px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span style="font-size:0.8rem; font-weight:800; color:#1e3a8a; text-transform:uppercase;">Base Unit (1x)</span>
                        <span style="font-size:0.78rem; font-weight:700; color:#b45309; background:#fffbeb; border:1px solid #fcd34d; border-radius:6px; padding:2px 8px;">Root Price Boundary: Rs. <span id="vuomRootPriceBadge">0.00</span></span>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label mb-1" style="font-size:0.75rem; font-weight:700;">Base Unit Name</label>
                            <input type="text" id="vuomBaseName" class="form-control form-control-sm" placeholder="e.g. Pcs">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1" style="font-size:0.75rem; font-weight:700;">Regular Sale Price (&ge; Root)</label>
                            <input type="number" step="any" min="0" id="vuomBasePrice" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1" style="font-size:0.75rem; font-weight:700;">Cost Price</label>
                            <input type="number" step="any" min="0" id="vuomBaseCost" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <span style="font-size:0.8rem; font-weight:800; color:#334155; text-transform:uppercase;">Additional Units (Conversions)</span>
                    <button type="button" id="vuomAddUnitBtn" class="btn btn-sm btn-outline-primary fw-bold"><i class="fas fa-plus me-1"></i> Add Unit</button>
                </div>
                <table class="table table-sm table-bordered align-middle mb-1">
                    <thead class="table-light">
                        <tr style="font-size:0.74rem; text-transform:uppercase;">
                            <th>Unit Name</th>
                            <th style="width:105px;">Ratio (x Base)</th>
                            <th style="width:125px;">Sale Price</th>
                            <th style="width:115px;">Cost Price</th>
                            <th style="width:48px;"></th>
                        </tr>
                    </thead>
                    <tbody id="vuomUnitsBody"></tbody>
                </table>
                <div style="font-size:0.76rem; color:#64748b;">Leave custom UoM reset to automatically inherit the General Information Unit of Measure.</div>
            </div>
            <div style="padding:12px 18px; background:#f8fafc; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
                <button type="button" id="vuomResetBtn" class="btn btn-sm btn-outline-danger fw-bold"><i class="fas fa-undo me-1"></i> Reset to General Default</button>
                <div style="display:flex; gap:8px;">
                    <button type="button" id="vuomCancelBtn" class="btn btn-sm btn-outline-secondary fw-semibold px-3">Cancel</button>
                    <button type="button" id="vuomSaveBtn" class="btn btn-sm btn-primary fw-bold px-4"><i class="fas fa-check me-1"></i> Save Variant UOM</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        var activeRow = null;
        var activeRootPrice = 0;
        var modal = document.getElementById('variantUomModal');
        var errBox = document.getElementById('vuomErrorBox');
        var tbody = document.getElementById('vuomUnitsBody');

        function esc(s) {
            return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }
        function showErr(msg) {
            errBox.textContent = msg;
            errBox.style.display = msg ? 'block' : 'none';
        }
        function closeModal() {
            modal.style.display = 'none';
            activeRow = null;
            showErr('');
        }
        function addSecRow(u) {
            u = u || {};
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td><input type="text" class="form-control form-control-sm vuom-u-name" placeholder="e.g. Dozen, Box" value="' + esc(u.name || '') + '"></td>' +
                '<td><input type="number" step="any" min="0.0001" class="form-control form-control-sm vuom-u-ratio" placeholder="12" value="' + esc(u.ratio !== undefined ? u.ratio : '') + '"></td>' +
                '<td><input type="number" step="any" min="0" class="form-control form-control-sm vuom-u-price" placeholder="0.00" value="' + esc(u.price !== undefined ? u.price : '') + '"></td>' +
                '<td><input type="number" step="any" min="0" class="form-control form-control-sm vuom-u-cost" placeholder="0.00" value="' + esc(u.cost !== undefined ? u.cost : '') + '"></td>' +
                '<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger vuom-u-del p-0 px-1">&times;</button></td>';
            tbody.appendChild(tr);
        }
        function openForRow(tr) {
            activeRow = tr;
            showErr('');
            var vName = tr.querySelector('[name="variant_name[]"]')?.value || 'Variant';
            var unitName = tr.querySelector('[name="variant_unit[]"]')?.value || 'Pcs';
            var saleVal = parseFloat(tr.querySelector('[name="variant_sale_price[]"]')?.value || 0) || 0;
            var costVal = parseFloat(tr.querySelector('[name="variant_purchase_price[]"]')?.value || 0) || 0;
            activeRootPrice = parseFloat(tr.querySelector('[name="variant_wholesale_price[]"]')?.value || 0) || 0;

            document.getElementById('vuomVariantLabel').textContent = vName;
            document.getElementById('vuomRootPriceBadge').textContent = activeRootPrice.toFixed(2);

            var rawUom = tr.querySelector('[name="variant_uom_data[]"]')?.value || '';
            var parsed = null;
            if (rawUom) {
                try { parsed = JSON.parse(rawUom); } catch (e) {}
            }

            if (parsed && parsed.base_unit) {
                document.getElementById('vuomBaseName').value = parsed.base_unit.name || unitName;
                document.getElementById('vuomBasePrice').value = parsed.base_unit.price !== undefined ? parsed.base_unit.price : saleVal;
                document.getElementById('vuomBaseCost').value = parsed.base_unit.cost !== undefined ? parsed.base_unit.cost : costVal;
            } else {
                document.getElementById('vuomBaseName').value = unitName;
                document.getElementById('vuomBasePrice').value = saleVal;
                document.getElementById('vuomBaseCost').value = costVal;
            }

            tbody.innerHTML = '';
            if (parsed && Array.isArray(parsed.units) && parsed.units.length) {
                parsed.units.forEach(function(u) {
                    if (u && !u.is_base) addSecRow(u);
                });
            }
            modal.style.display = 'flex';
        }
        function updateRowBtn(tr, hasCustom) {
            var btn = tr.querySelector('.btn-variant-uom');
            if (!btn) return;
            btn.classList.toggle('btn-primary', hasCustom);
            btn.classList.toggle('btn-outline-secondary', !hasCustom);
            btn.textContent = hasCustom ? 'UOM*' : 'UOM';
            btn.title = hasCustom ? 'Custom Variant UOM Set (Click to Edit)' : 'Using General UOM (Click to Override)';
        }

        document.addEventListener('click', function(e) {
            var btn = e.target && e.target.closest ? e.target.closest('.btn-variant-uom') : null;
            if (btn) {
                var tr = btn.closest('tr');
                if (tr) openForRow(tr);
            }
            var del = e.target && e.target.closest ? e.target.closest('.vuom-u-del') : null;
            if (del) {
                var r = del.closest('tr');
                if (r) r.remove();
            }
        });

        document.getElementById('vuomAddUnitBtn').addEventListener('click', function() { addSecRow({}); });
        document.getElementById('vuomCloseBtn').addEventListener('click', closeModal);
        document.getElementById('vuomCancelBtn').addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) { if (e.target === modal) closeModal(); });

        document.getElementById('vuomResetBtn').addEventListener('click', function() {
            if (!activeRow) return;
            var inp = activeRow.querySelector('[name="variant_uom_data[]"]');
            if (inp) inp.value = '';
            updateRowBtn(activeRow, false);
            closeModal();
        });

        document.getElementById('vuomSaveBtn').addEventListener('click', function() {
            if (!activeRow) return;
            showErr('');
            var baseName = (document.getElementById('vuomBaseName').value || '').trim() || 'Pcs';
            var basePrice = parseFloat(document.getElementById('vuomBasePrice').value) || 0;
            var baseCost = parseFloat(document.getElementById('vuomBaseCost').value) || 0;

            if (activeRootPrice > 0 && basePrice < activeRootPrice) {
                showErr('Base unit Regular Sale Price cannot be lower than Root Price (Rs. ' + activeRootPrice.toFixed(2) + ').');
                return;
            }

            var secUnits = [];
            var secRows = tbody.querySelectorAll('tr');
            for (var i = 0; i < secRows.length; i++) {
                var sr = secRows[i];
                var uName = (sr.querySelector('.vuom-u-name')?.value || '').trim();
                var uRatio = parseFloat(sr.querySelector('.vuom-u-ratio')?.value || 0);
                var uPrice = parseFloat(sr.querySelector('.vuom-u-price')?.value || 0) || 0;
                var uCost = parseFloat(sr.querySelector('.vuom-u-cost')?.value || 0) || 0;
                if (!uName) continue;
                if (!uRatio || uRatio <= 0) {
                    showErr('Ratio must be greater than 0 for unit "' + uName + '".');
                    return;
                }
                var minUnitPrice = +(activeRootPrice * uRatio).toFixed(2);
                if (activeRootPrice > 0 && uPrice > 0 && uPrice < minUnitPrice) {
                    showErr('Unit "' + uName + '" Sale Price cannot be lower than Root Price boundary (Rs. ' + minUnitPrice.toFixed(2) + ').');
                    return;
                }
                secUnits.push({
                    name: uName,
                    ratio: uRatio,
                    price: uPrice > 0 ? uPrice : +(basePrice * uRatio).toFixed(2),
                    cost: uCost > 0 ? uCost : +(baseCost * uRatio).toFixed(2),
                    wholesale: +(activeRootPrice * uRatio).toFixed(4),
                    is_base: false
                });
            }

            var payload = {
                base_unit: { name: baseName, price: basePrice, cost: baseCost, wholesale: activeRootPrice },
                sell_unit: baseName,
                order_unit: baseName,
                units: secUnits
            };

            var inp = activeRow.querySelector('[name="variant_uom_data[]"]');
            if (inp) inp.value = JSON.stringify(payload);
            var saleInp = activeRow.querySelector('[name="variant_sale_price[]"]');
            if (saleInp && basePrice > 0) saleInp.value = basePrice.toFixed(2);
            updateRowBtn(activeRow, true);
            closeModal();
        });
    })();
    </script>

@endsection

