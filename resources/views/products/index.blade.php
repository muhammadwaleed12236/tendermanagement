<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + PRODUCT & ITEM CATALOG MODULE
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .pic-shell {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 40px;
            color: #0b2863;
            overflow-x: clip;
        }
        .pic-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .pic-shell *::before,
        .pic-shell *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .pic-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Breadcrumb Bar */
        .pic-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            padding-left: 2px;
        }
        .pic-breadcrumb a {
            color: #0866D9;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .pic-breadcrumb a:hover { text-decoration: underline; }

        /* Lock PDF Master Header Banner */
        .pic-master-banner {
            width: 100%;
            min-height: 86px;
            padding: 14px 22px;
            border-radius: 14px;
            border: 2px solid #ffffff;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .pic-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .pic-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) {
            .pic-banner-secretariat { display: block; }
        }
        .pic-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }
        .pic-header-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #FF9800;
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
            font-size: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .pic-banner-divider {
            width: 2px;
            height: 38px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }
        .pic-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
        }
        .pic-subtitle {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }
        .pic-header-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }
        .pic-banner-btn {
            height: 39px;
            padding: 0 15px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, box-shadow 0.15s ease;
            white-space: nowrap;
        }
        .pic-banner-btn:hover { transform: translateY(-1px); }
        .pic-btn-add {
            background: linear-gradient(180deg, #FF9800 0%, #F57C00 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(0, 35, 85, 0.22);
        }
        .pic-btn-import {
            background: linear-gradient(180deg, #10B981 0%, #059669 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(0, 35, 85, 0.20);
        }
        .pic-btn-export {
            background: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            color: #0b2863;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }

        /* Lock PDF Gradient-Wave KPI Cards (14px Labels, 2-Digit Numbers, FA Icons) */
        .pic-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }
        @media (max-width: 960px) {
            .pic-stats-grid { grid-template-columns: 1fr; }
        }
        .pic-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            border: 2px solid #1565C0;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF2FD 100%);
            padding: 15px 16px 22px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
        }
        .pic-kpi-card.is-navy {
            border-color: #0B2863;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAEFF7 100%);
        }
        .pic-kpi-card.is-green {
            border-color: #059669;
            background: linear-gradient(180deg, #FFFFFF 0%, #E7F8F1 100%);
        }
        .pic-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 22px;
            pointer-events: none;
            z-index: 1;
        }
        .pic-kpi-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .pic-kpi-label {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.01em;
            color: #173870;
            line-height: 1.25;
        }
        .pic-kpi-card.is-green .pic-kpi-label { color: #065F46; }
        .pic-kpi-val {
            font-size: 27px;
            font-weight: 900;
            color: #0B2863;
            line-height: 1.15;
            margin: 4px 0 3px;
        }
        .pic-kpi-card.is-green .pic-kpi-val {
            font-size: 22px;
            color: #064E3B;
        }
        .pic-kpi-sub {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .pic-kpi-icon {
            order: -1;
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #1565C0;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid #07255e;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(21, 101, 192, 0.35);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .pic-kpi-card:hover .pic-kpi-icon {
            transform: scale(1.08) rotate(-4deg);
        }
        .pic-kpi-card.is-navy .pic-kpi-icon {
            background: #0B2863;
            border-bottom-color: #041333;
            box-shadow: 0 8px 18px rgba(11, 40, 99, 0.35);
        }
        .pic-kpi-card.is-green .pic-kpi-icon {
            background: #059669;
            border-bottom-color: #064e3b;
            box-shadow: 0 8px 18px rgba(5, 150, 105, 0.35);
        }

        /* Lock PDF Curved-Tab Directory Section Card */
        .pic-directory-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(21, 101, 192, 0.11);
            overflow: visible;
        }
        .pic-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            border-radius: 12px 12px 0 0;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            min-height: 44px;
        }
        .pic-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 18px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 800;
            white-space: nowrap;
        }
        .pic-section-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
            gap: 12px;
            padding: 6px 16px;
            flex-wrap: wrap;
        }
        .pic-section-help {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .pic-showing-pill {
            font-size: 12px;
            font-weight: 800;
            color: #0052B4;
            background: #E3F2FD;
            border: 1px solid #BFD9F8;
            border-radius: 999px;
            padding: 4px 12px;
            white-space: nowrap;
        }

        /* Filter Toolbar */
        .pic-controls-bar {
            padding: 13px 16px;
            border-bottom: 1.5px solid #E3F2FD;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
        }
        .pic-search-wrap {
            position: relative;
            flex: 1 1 240px;
            min-width: 220px;
        }
        .pic-search-ico {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 13px;
            pointer-events: none;
            line-height: 1;
            z-index: 2;
        }
        .pic-search-input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 38px !important;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
            outline: none;
        }
        .pic-search-input:focus {
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }
        .pic-select {
            height: 38px;
            padding: 0 28px 0 11px;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0B2863;
            background: #FFFFFF;
            outline: none;
        }
        .pic-select:focus {
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }
        .pic-btn-search {
            height: 38px;
            padding: 0 16px;
            border-radius: 9px;
            background: #0866D9;
            border: 1.5px solid #0052B4;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .pic-btn-search:hover { background: #0052B4; }
        .pic-btn-reset-top {
            height: 38px;
            padding: 0 14px;
            border-radius: 9px;
            background: #FFF1F2;
            border: 1.5px solid #FECDD3;
            color: #BE123C;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        /* Lock PDF Separated #E3F2FD Rounded Table (Centered Content) */
        .pic-table-outer {
            padding: 12px 14px 14px;
        }
        .tr-table-wrap {
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            overflow-x: auto;
            background: #FFFFFF;
        }
        .pic-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            text-align: center;
            min-width: 980px;
        }
        .pic-table th {
            background: #E3F2FD;
            padding: 9px 8px;
            font-size: 12px;
            font-weight: 700;
            color: #111827;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            white-space: nowrap;
            text-align: center;
            vertical-align: middle;
        }
        .pic-table td {
            background: #FFFFFF;
            padding: 9px 8px;
            font-size: 12.5px;
            font-weight: 500;
            color: #111827;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
            text-align: center;
        }
        .pic-table tbody tr:hover td { background: #F5F9FF; }
        .pic-th-inner {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .pic-col-sort-link {
            color: #475569;
            background: transparent;
            border: none;
            padding: 2px;
            cursor: pointer;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
        }
        .pic-col-sort-link:hover,
        .pic-col-sort-link.is-active {
            color: #0866D9;
        }
        .pic-col-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 5px;
            border: 1px solid #BFD9F8;
            background: #FFFFFF;
            color: #475569;
            cursor: pointer;
            font-size: 10px;
            transition: all 0.15s ease;
        }
        .pic-col-filter-btn:hover,
        .pic-col-filter-btn.is-filtered {
            background: #0866D9;
            border-color: #0052B4;
            color: #FFFFFF;
        }

        /* Pastel Circular Action Icons */
        .tr-act-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease;
        }
        .tr-act-btn:hover { transform: scale(1.09); }
        .tr-act-copy { background: #E0E7FF; color: #4338CA; }
        .tr-act-edit { background: #FEF9C3; color: #B45309; }
        .tr-act-delete { background: #FEE2E2; color: #DC2626; }

        /* Lock PDF Pagination Footer */
        .pic-table-footer {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            background: #F8FBFF;
            border: 1.5px solid #E3F2FD;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
        }
        .tr-pg-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #C5DDF7;
            background: #FFFFFF;
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
        }
        .tr-pg-btn.active { background: #0866D9; border-color: #0052B4; color: #FFFFFF; }
        .tr-pg-btn.disabled { opacity: 0.45; pointer-events: none; }

        /* Column Filter Popover */
        .pic-filter-popover {
            position: fixed;
            z-index: 90;
            width: 260px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 12px;
            box-shadow: 0 14px 32px rgba(11, 40, 99, 0.22);
            color: #0B2863;
            padding: 11px;
        }
        .pic-sort-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 7px;
            border: none;
            background: transparent;
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
        }
        .pic-sort-btn:hover { background: #EFF6FF; color: #0866D9; }
        .pic-pop-list {
            max-height: 175px;
            overflow-y: auto;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 6px;
            margin: 8px 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
            background: #F8FAFD;
        }
        .pic-pop-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #1E293B;
            padding: 3px 4px;
            border-radius: 5px;
            cursor: pointer;
        }
        .pic-pop-item:hover { background: #E3F2FD; }

        /* Modals */
        .pic-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 80;
            background: rgba(11, 40, 99, 0.56);
            backdrop-filter: blur(2.5px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .pic-modal-card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 24px 50px rgba(11, 40, 99, 0.28);
            width: 100%;
            overflow: hidden;
            border: 2px solid #FFFFFF;
        }
        .pic-modal-head-blue {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            padding: 16px 22px;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .pic-modal-head-green {
            background: linear-gradient(90deg, #065F46 0%, #059669 100%);
            padding: 16px 22px;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .pic-modal-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .pic-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .pic-modal-close:hover { background: rgba(255, 255, 255, 0.24); }
        .pic-form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 800;
            color: #0B2863;
            margin-bottom: 5px;
        }
        .pic-form-control,
        .pic-form-select,
        .pic-form-textarea {
            width: 100%;
            background: #FFFFFF;
            border: 1.5px solid #C5DDF7;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            padding: 8px 12px;
            outline: none;
        }
        .pic-form-control,
        .pic-form-select { height: 40px; }
        .pic-form-control:focus,
        .pic-form-select:focus,
        .pic-form-textarea:focus {
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }
        .pic-modal-footer {
            background: #F8FBFF;
            border-top: 1.5px solid #E3F2FD;
            padding: 14px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        /* Bulk Import Dropzone & Tabs */
        .pic-import-tabs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
            background: #EFF5FD;
            border: 1px solid #C5DDF7;
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 16px;
        }
        .pic-import-tab-btn {
            height: 36px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .pic-import-tab-btn.is-active {
            background: #D1FAE5;
            color: #065F46;
            box-shadow: 0 1px 4px rgba(5, 150, 105, 0.16);
        }
        .pic-import-tab-btn:not(.is-active) {
            background: transparent;
            color: #475569;
        }
        .pic-dropzone {
            border: 1.5px dashed #34D399;
            border-radius: 12px;
            background: #FAFFFD;
            padding: 24px 18px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: all 0.15s ease;
        }
        .pic-dropzone.is-dragover {
            border-color: #059669;
            background: #ECFDF5;
        }

        .pic-toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 98;
            background: #0B2863;
            color: #FFFFFF;
            padding: 11px 18px;
            border-radius: 10px;
            border: 1.5px solid #9DC0EC;
            font-size: 12.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 12px 26px rgba(11, 40, 99, 0.28);
        }
        [x-cloak] { display: none !important; }
    </style>

    @php
        $exportCatalogUrl = route('products.export', request()->query());
        $canManageCatalog = Auth::user()->isAdmin() || Auth::user()->hasPermission('products.manage') || Auth::user()->hasPermission('billing.manage');
    @endphp

    <div class="pic-shell"
         x-data="productCatalogApp({
             distinctOptions: @js($distinctOptions),
             activeColFilters: @js($colFilters),
             sortBy: @js($sortBy),
             sortDir: @js($sortDir),
             headAccounts: @js($headAccountMap),
             allAccountHeads: @js($allAccountHeads->values()),
             allHeadDescriptions: @js($allHeadDescriptions->values())
         })">
        <div class="pic-container">

            <!-- Breadcrumb Navigation -->
            <div class="pic-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
                <span class="text-slate-400">/</span>
                <span>Master Data Management</span>
                <span class="text-slate-400">/</span>
                <span class="text-[#0B2863]">Product Catalog</span>
            </div>

            <!-- Lock PDF Master Header Banner -->
            <div class="pic-master-banner">
                <svg class="pic-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="pic-banner-secretariat" aria-hidden="true">
                    <svg width="200" height="74" viewBox="0 0 240 86" fill="none">
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="pic-header-left">
                    <div class="pic-header-icon"><x-master-icon type="products" /></div>
                    <div class="pic-banner-divider"></div>
                    <div>
                        <h1 class="pic-title">Product &amp; Item Catalog</h1>
                        <p class="pic-subtitle">Manage Standardized Procurement Products, Categories, Account Heads &amp; Unit Rates</p>
                    </div>
                </div>

                <div class="pic-header-right">
                    <button type="button" @click="openAddModal()" class="pic-banner-btn pic-btn-add">
                        <i class="fa-solid fa-plus"></i>
                        <span>Add Product</span>
                    </button>
                    <button type="button" @click="openBulkImportModal()" class="pic-banner-btn pic-btn-import">
                        <i class="fa-solid fa-file-arrow-up"></i>
                        <span>Bulk Import</span>
                    </button>
                    <a href="{{ $exportCatalogUrl }}" id="btn_export_catalog_excel" class="pic-banner-btn pic-btn-export">
                        <i class="fa-solid fa-file-excel text-emerald-700"></i>
                        <span>Export Catalog (Excel)</span>
                    </a>
                </div>
            </div>

            <!-- Flash Messages & Validation Alerts -->
            @if(session('success'))
                <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-600 text-sm"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 space-y-1">
                    @foreach($errors->all() as $err)
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                            <span>{{ $err }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- 3 Lock PDF Gradient-Wave KPI Cards (14px Labels, 2-Digit Counts, FA Icons) -->
            <div class="pic-stats-grid">
                <!-- Card 1: Total Catalog Items -->
                <div class="pic-kpi-card">
                    <div class="pic-kpi-body">
                        <div class="pic-kpi-label">Total Catalog Items</div>
                        <div class="pic-kpi-val">{{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="pic-kpi-sub">Active Standardized Products &amp; Rates</div>
                    </div>
                    <div class="pic-kpi-icon">
                        <i class="fa-solid fa-cube"></i>
                    </div>
                    <svg class="pic-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.95"/>
                    </svg>
                </div>

                <!-- Card 2: Active Account Heads -->
                <div class="pic-kpi-card is-navy">
                    <div class="pic-kpi-body">
                        <div class="pic-kpi-label">Active Account Heads</div>
                        <div class="pic-kpi-val">{{ str_pad((string) $activeHeadsCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="pic-kpi-sub">Mapped Object Heads &amp; {{ str_pad((string) $categories->count(), 2, '0', STR_PAD_LEFT) }} Categories</div>
                    </div>
                    <div class="pic-kpi-icon">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <svg class="pic-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#CBD5E1" fill-opacity="0.55"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#CBD5E1" fill-opacity="0.85"/>
                    </svg>
                </div>

                <!-- Card 3: Last Bulk Import -->
                <div class="pic-kpi-card is-green">
                    <div class="pic-kpi-body">
                        <div class="pic-kpi-label">Last Bulk Import</div>
                        <div class="pic-kpi-val">{{ $lastImportDate ? $lastImportDate->format('M d, Y') : 'Not Imported' }}</div>
                        <div class="pic-kpi-sub">{{ $lastImportSub }}</div>
                    </div>
                    <div class="pic-kpi-icon">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <svg class="pic-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.95"/>
                    </svg>
                </div>
            </div>

            <!-- S-01: Catalog Items Directory Card (Lock PDF Curved-Tab + Separated Rounded Table) -->
            <div class="pic-directory-card">
                <div class="pic-section-bar">
                    <div class="flex items-stretch">
                        <div class="pic-curved-tab">
                            <i class="fa-solid fa-list-check text-sm"></i>
                            <span>Catalog Items Directory</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>

                    <div class="pic-section-meta">
                        <span class="pic-section-help">Search, filter by column, or copy complete catalog rows.</span>
                        <span class="pic-showing-pill">
                            Showing {{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }} of {{ number_format($products->total()) }} items
                        </span>
                    </div>
                </div>

                <!-- Search & Toolbar Filters -->
                <form id="catalog-filter-form" method="GET" action="{{ route('products.index') }}" class="pic-controls-bar">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <input type="hidden" name="sort_by" :value="sortBy">
                    <input type="hidden" name="sort_dir" :value="sortDir">

                    <template x-for="(vals, field) in activeColFilters" :key="field">
                        <div>
                            <template x-for="val in vals" :key="val">
                                <input type="hidden" :name="'col_filter[' + field + '][]'" :value="val">
                            </template>
                        </div>
                    </template>

                    <div class="pic-search-wrap">
                        <i class="fa-solid fa-magnifying-glass pic-search-ico" aria-hidden="true"></i>
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Search product, account head, description..."
                               class="pic-search-input">
                    </div>

                    <select name="head_of_account" onchange="this.form.submit()" class="pic-select">
                        <option value="">All Account Heads</option>
                        @foreach($allAccountHeads as $pHead)
                            <option value="{{ $pHead }}" {{ $selectedHead === $pHead ? 'selected' : '' }}>{{ $pHead }}</option>
                        @endforeach
                    </select>

                    @if($categories->isNotEmpty())
                        <select name="category_id" onchange="this.form.submit()" class="pic-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) $selectedCategory === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    @endif

                    <select name="unit" onchange="this.form.submit()" class="pic-select">
                        <option value="">Unit: All</option>
                        @foreach($allUnits as $uVal)
                            <option value="{{ $uVal }}" {{ $selectedUnit === $uVal ? 'selected' : '' }}>{{ $uVal }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="pic-btn-search">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Search</span>
                    </button>

                    @if((Auth::user()?->isAdmin() || Auth::user()?->hasPermission('products.manage')) && $products->count() > 0)
                        <button type="button"
                                class="erp-bulk-del-btn"
                                style="height:38px;"
                                data-erp-bulk-btn
                                data-target="#picCatalogTable"
                                data-action="{{ route('products.bulk-destroy') }}"
                                data-label="product(s)">
                            <i class="fa-solid fa-trash-can"></i>
                            <span class="erp-bulk-btn-label">Bulk Delete</span>
                        </button>
                    @endif

                    @if($search !== '' || $selectedHead !== '' || $selectedCategory !== '' || $selectedUnit !== '' || !empty($colFilters) || $sortBy !== '')
                        <a href="{{ route('products.index') }}" class="pic-btn-reset-top">
                            <i class="fa-solid fa-rotate-left text-xs"></i>
                            <span>Clear</span>
                        </a>
                    @endif
                </form>

                <!-- Separated Rounded Catalog Table -->
                <div class="pic-table-outer">
                    <div class="tr-table-wrap">
                        <table id="picCatalogTable" class="pic-table">
                            <thead>
                                <tr>
                                    @if((Auth::user()?->isAdmin() || Auth::user()?->hasPermission('products.manage')) && $products->count() > 0)
                                        <th class="erp-bulk-cell" style="display:none;width:40px;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                        </th>
                                    @endif
                                    <th style="width: 72px; white-space: nowrap;">Sr. No.</th>
                                    @php
                                        $catCols = [
                                            ['key' => 'head_of_account', 'label' => 'Head of Account'],
                                            ['key' => 'head_description', 'label' => 'Head Description'],
                                            ['key' => 'description', 'label' => 'Product Description'],
                                            ['key' => 'quantity', 'label' => 'Qty'],
                                            ['key' => 'default_price', 'label' => 'Rate (PKR)'],
                                            ['key' => 'unit', 'label' => 'Unit'],
                                        ];
                                    @endphp
                                    @foreach($catCols as $col)
                                        <th>
                                            <span class="pic-th-inner">
                                                <button type="button"
                                                        @click="toggleColumnSort('{{ $col['key'] }}')"
                                                        class="inline-flex items-center gap-1 bg-transparent border-none p-0 text-inherit font-bold cursor-pointer"
                                                        title="Sort by {{ $col['label'] }}">
                                                    <span>{{ $col['label'] }}</span>
                                                    <i class="fa-solid {{ $sortBy === $col['key'] ? ($sortDir === 'desc' ? 'fa-arrow-down-wide-short text-[#0866D9]' : 'fa-arrow-up-short-wide text-[#0866D9]') : 'fa-arrows-up-down text-slate-400' }} text-[10px]"></i>
                                                </button>
                                                <button type="button"
                                                        @click.stop="openColumnFilter('{{ $col['key'] }}', '{{ $col['label'] }}', $event)"
                                                        :class="isColFiltered('{{ $col['key'] }}') ? 'is-filtered' : ''"
                                                        class="pic-col-filter-btn"
                                                        title="Filter {{ $col['label'] }}">
                                                    <i class="fa-solid fa-filter"></i>
                                                </button>
                                            </span>
                                        </th>
                                    @endforeach
                                    <th style="width: 122px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $idx => $prod)
                                    @php
                                        $sno = ($products->currentPage() - 1) * $products->perPage() + $idx + 1;
                                        $qtyRaw = (float) ($prod->quantity ?? 1);
                                        $qtyFormatted = fmod($qtyRaw, 1) != 0 ? number_format($qtyRaw, 2, '.', '') : number_format($qtyRaw, 0, '.', '');
                                        $rateRaw = (float) ($prod->default_price ?? 0);
                                        $rateFormatted = fmod($rateRaw, 1) != 0 ? number_format($rateRaw, 2) : number_format($rateRaw, 0);
                                        $unitFormatted = $prod->unit ?: 'Nos';
                                    @endphp
                                    <tr>
                                        @if((Auth::user()?->isAdmin() || Auth::user()?->hasPermission('products.manage')) && $products->count() > 0)
                                            <td class="erp-bulk-cell" style="display:none;">
                                                <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $prod->id }}">
                                            </td>
                                        @endif
                                        <td class="font-bold text-slate-600 whitespace-nowrap">{{ str_pad((string) $sno, 2, '0', STR_PAD_LEFT) }}</td>

                                        <td>
                                            @if($prod->head_of_account)
                                                <span class="inline-block px-2.5 py-0.5 rounded-md bg-blue-50 border border-blue-200 text-[#0866D9] font-extrabold text-[11.5px]">
                                                    {{ $prod->head_of_account }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 font-bold">-</span>
                                            @endif
                                        </td>

                                        <td class="text-slate-700">
                                            {{ $prod->head_description ?: ($prod->category?->name ?: '-') }}
                                        </td>

                                        <td class="font-bold text-[#0B2863]">
                                            {{ $prod->description }}
                                        </td>

                                        <td class="font-bold text-[#0B2863]">
                                            {{ $qtyFormatted }}
                                        </td>

                                        <td class="font-extrabold text-[#0B2863]">
                                            {{ $rateFormatted }}
                                        </td>

                                        <td class="font-semibold text-slate-700">
                                            {{ $unitFormatted }}
                                        </td>

                                        <td>
                                            <div class="inline-flex items-center justify-center gap-1.5">
                                                <button type="button"
                                                        @click="copyEntireProductRow({{ Js::from([
                                                            'head_of_account' => $prod->head_of_account ?: '-',
                                                            'head_description' => $prod->head_description ?: ($prod->category?->name ?: '-'),
                                                            'description' => $prod->description,
                                                            'quantity' => $qtyFormatted,
                                                            'rate' => number_format($rateRaw, 2, '.', ''),
                                                            'unit' => $unitFormatted,
                                                        ]) }})"
                                                        class="tr-act-btn tr-act-copy"
                                                        data-action="copy-product-row"
                                                        title="Copy Complete Row">
                                                    <i class="fa-solid fa-copy text-[12px]"></i>
                                                </button>

                                                <button type="button"
                                                        @click="openEditModal({{ Js::from($prod) }})"
                                                        class="tr-act-btn tr-act-edit"
                                                        title="Edit Product">
                                                    <i class="fa-solid fa-pen text-[11px]"></i>
                                                </button>

                                                <form method="POST"
                                                      action="{{ route('products.destroy', $prod) }}"
                                                      onsubmit="return window.confirmDelete(this, 'Are you sure you want to delete {{ addslashes($prod->description) }}?')"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tr-act-btn tr-act-delete" title="Delete Product">
                                                        <i class="fa-solid fa-trash-can text-[12px]"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td data-base-colspan="8" colspan="8" style="padding: 36px 16px; color: #64748b;">
                                            <i class="fa-solid fa-box-open text-2xl text-slate-300 mb-2 block"></i>
                                            <div class="font-bold text-slate-600">No catalog products found.</div>
                                            <div class="text-xs text-slate-500 mt-1">Click "+ Add Product" or "Bulk Import" above to populate the catalog.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Lock PDF Pagination Footer (Exact Tender Register Match) -->
                    <div class="mt-3">
                        <x-erp-pagination :paginator="$products" label="entries" />
                    </div>
                </div>
            </div>

        </div>

        <!-- Excel-Style Column Filter Dropdown Popover -->
        <div x-show="filterPopover.open"
             x-cloak
             @click.outside="filterPopover.open = false"
             class="pic-filter-popover"
             :style="{ top: filterPopover.top + 'px', left: filterPopover.left + 'px' }">
            <div class="text-[12px] font-extrabold text-[#0B2863] pb-1.5 mb-1.5 border-b border-slate-200 flex items-center gap-1.5">
                <i class="fa-solid fa-filter text-[#0866D9]"></i>
                <span x-text="'Filter & Sort: ' + filterPopover.label"></span>
            </div>

            <button type="button" class="pic-sort-btn" @click="applySort(filterPopover.field, 'asc')">
                <i class="fa-solid fa-arrow-up-a-z text-[#0866D9]"></i>
                <span>Sort Ascending (A &rarr; Z)</span>
            </button>
            <button type="button" class="pic-sort-btn" @click="applySort(filterPopover.field, 'desc')">
                <i class="fa-solid fa-arrow-down-z-a text-[#0866D9]"></i>
                <span>Sort Descending (Z &rarr; A)</span>
            </button>

            <div class="mt-1.5">
                <input type="text"
                       x-model="filterPopover.search"
                       placeholder="Search values..."
                       class="w-full h-8 px-2.5 border border-[#C5DDF7] rounded-lg text-xs font-semibold outline-none focus:border-[#0866D9]">
            </div>

            <div class="pic-pop-list">
                <label class="pic-pop-item font-extrabold border-b border-slate-200 pb-1">
                    <input type="checkbox"
                           :checked="allPopoverSelected"
                           @change="togglePopoverSelectAll($event.target.checked)"
                           class="accent-[#0866D9]">
                    <span>(Select All)</span>
                </label>

                <template x-for="opt in filteredPopoverValues" :key="opt">
                    <label class="pic-pop-item">
                        <input type="checkbox"
                               :value="opt"
                               x-model="filterPopover.selected"
                               class="accent-[#0866D9]">
                        <span class="truncate" x-text="opt"></span>
                    </label>
                </template>
            </div>

            <div class="flex items-center justify-between gap-2 pt-1">
                <button type="button" @click="clearColumnFilter()" class="text-xs font-bold text-rose-600 bg-transparent border-none cursor-pointer">
                    Clear Filter
                </button>
                <div class="flex items-center gap-1.5">
                    <button type="button" @click="filterPopover.open = false" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-700 cursor-pointer">Cancel</button>
                    <button type="button" @click="applyColumnFilter()" class="px-3 py-1 rounded-lg border border-[#0052B4] bg-[#0866D9] text-xs font-bold text-white cursor-pointer">Apply</button>
                </div>
            </div>
        </div>

        <!-- ================================================================
             S-02: ADD / EDIT PRODUCT MODAL (Image 2 Layout + Spec Rules)
             ================================================================ -->
        <div x-show="productModalOpen" x-cloak class="pic-modal-backdrop">
            <div @click.outside="closeProductModal()" class="pic-modal-card" style="max-width: 640px;">
                <div class="pic-modal-head-blue">
                    <div class="flex items-center gap-3">
                        <div class="pic-modal-icon-box">
                            <i class="fa-solid fa-cube"></i>
                        </div>
                        <div>
                            <h3 class="text-[17px] font-extrabold m-0 leading-tight"
                                x-text="productModalMode === 'edit' ? 'Edit Product' : 'Add Product'"></h3>
                            <p class="text-[12px] text-[#DCEEFF] m-0 mt-0.5 font-medium"
                               x-text="productModalMode === 'edit' ? 'Update catalog item account head, description, quantity and rate.' : 'Create a new catalog item with account head, description, quantity and rate.'"></p>
                        </div>
                    </div>
                    <button type="button" @click="closeProductModal()" class="pic-modal-close" title="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form :action="productModalMode === 'edit' ? ('{{ url('/products') }}/' + formProd.id) : '{{ route('products.store') }}'"
                      method="POST">
                    @csrf
                    <template x-if="productModalMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="p-5 space-y-4">
                        <!-- Row 1: Head of Account + Head Description -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="modal_head_of_account" class="pic-form-label !mb-0">
                                        Head of Account <span class="text-rose-600">*</span>
                                    </label>
                                    <button type="button"
                                            x-show="customHeadMode && allAccountHeads.length > 0"
                                            @click="customHeadMode = false; formProd.head_of_account = ''"
                                            class="text-[11px] font-bold text-[#0866D9] bg-transparent border-none cursor-pointer">
                                        Use List
                                    </button>
                                </div>

                                <template x-if="!customHeadMode && allAccountHeads.length > 0">
                                    <select id="modal_head_of_account"
                                            name="head_of_account"
                                            required
                                            class="pic-form-select"
                                            @change="handleHeadAccountSelect($event.target.value)"
                                            x-model="formProd.head_of_account">
                                        <option value="">Select Head of Account</option>
                                        <template x-for="hCode in allAccountHeads" :key="hCode">
                                            <option :value="hCode" x-text="hCode"></option>
                                        </template>
                                        <option value="__CUSTOM__">+ Enter Custom Head of Account...</option>
                                    </select>
                                </template>

                                <template x-if="customHeadMode || allAccountHeads.length === 0">
                                    <input type="text"
                                           id="modal_head_of_account_custom"
                                           name="head_of_account"
                                           required
                                           x-model="formProd.head_of_account"
                                           @input="formDirty = true; autoFillDescFromCode($event.target.value)"
                                           placeholder="e.g. A03901"
                                           class="pic-form-control">
                                </template>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="modal_head_description" class="pic-form-label !mb-0">
                                        Head Description <span class="text-rose-600">*</span>
                                    </label>
                                    <button type="button"
                                            x-show="customDescMode && allHeadDescriptions.length > 0"
                                            @click="customDescMode = false; formProd.head_description = ''"
                                            class="text-[11px] font-bold text-[#0866D9] bg-transparent border-none cursor-pointer">
                                        Use List
                                    </button>
                                </div>

                                <template x-if="!customDescMode && allHeadDescriptions.length > 0">
                                    <select id="modal_head_description"
                                            name="head_description"
                                            required
                                            class="pic-form-select"
                                            @change="handleHeadDescriptionSelect($event.target.value)"
                                            x-model="formProd.head_description">
                                        <option value="">Select Head Description</option>
                                        <template x-for="hDesc in allHeadDescriptions" :key="hDesc">
                                            <option :value="hDesc" x-text="hDesc"></option>
                                        </template>
                                        <option value="__CUSTOM__">+ Enter Custom Description...</option>
                                    </select>
                                </template>

                                <template x-if="customDescMode || allHeadDescriptions.length === 0">
                                    <input type="text"
                                           id="modal_head_description_custom"
                                           name="head_description"
                                           required
                                           x-model="formProd.head_description"
                                           @input="formDirty = true"
                                           placeholder="e.g. Stationery"
                                           class="pic-form-control">
                                </template>
                            </div>
                        </div>

                        @if($categories->isNotEmpty())
                            <div>
                                <label for="modal_category_id" class="pic-form-label">Category (Optional)</label>
                                <select id="modal_category_id" name="category_id" x-model="formProd.category_id" @change="formDirty = true" class="pic-form-select">
                                    <option value="">Select Category (Optional)</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}{{ $cat->head_of_account ? ' (' . $cat->head_of_account . ')' : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <!-- Row 2: Product Description -->
                        <div>
                            <label for="modal_product_description" class="pic-form-label">
                                Product Description <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="modal_product_description"
                                      name="description"
                                      rows="3"
                                      required
                                      x-model="formProd.description"
                                      @input="formDirty = true"
                                      placeholder="Enter item / product description&#10;(e.g. A4 Offset Printing Paper 80gsm - Ream)"
                                      class="pic-form-textarea resize-y"></textarea>
                        </div>

                        <!-- Row 3: Qty | Rate (PKR) | Unit -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="modal_quantity" class="pic-form-label">
                                    Qty <span class="text-rose-600">*</span>
                                </label>
                                <input type="number"
                                       id="modal_quantity"
                                       name="quantity"
                                       step="0.01"
                                       min="0.01"
                                       required
                                       x-model="formProd.quantity"
                                       @input="formDirty = true"
                                       class="pic-form-control text-center">
                            </div>

                            <div>
                                <label for="modal_rate" class="pic-form-label">
                                    Rate (PKR) <span class="text-rose-600">*</span>
                                </label>
                                <input type="number"
                                       id="modal_rate"
                                       name="default_price"
                                       step="0.01"
                                       min="0"
                                       required
                                       x-model="formProd.default_price"
                                       @input="formDirty = true"
                                       class="pic-form-control text-right font-bold">
                            </div>

                            <div>
                                <label for="modal_unit" class="pic-form-label">
                                    Unit <span class="text-rose-600">*</span>
                                </label>
                                <select id="modal_unit"
                                        name="unit"
                                        required
                                        x-model="formProd.unit"
                                        @change="formDirty = true"
                                        class="pic-form-select">
                                    <option value="">Select Unit</option>
                                    @foreach($standardUnits as $uOpt)
                                        <option value="{{ $uOpt }}">{{ $uOpt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="pic-modal-footer">
                        <button type="button"
                                @click="resetProductForm()"
                                class="h-10 px-4 rounded-xl border border-[#C5DDF7] bg-white text-[#0B2863] text-[13px] font-bold inline-flex items-center gap-2 cursor-pointer hover:bg-slate-50">
                            <i class="fa-solid fa-rotate-left text-xs"></i>
                            <span>Reset</span>
                        </button>

                        <button type="submit"
                                class="h-10 px-6 rounded-xl border border-[#0052B4] bg-[#0866D9] text-white text-[13px] font-bold inline-flex items-center gap-2 cursor-pointer shadow-md hover:bg-[#0052B4]">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span x-text="productModalMode === 'edit' ? 'Update Product' : 'Save Product'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================================================================
             S-03: BULK IMPORT PRODUCTS MODAL (Image 3 Layout + Spec Rules)
             ================================================================ -->
        <div x-show="bulkModalOpen" x-cloak class="pic-modal-backdrop">
            <div @click.outside="bulkModalOpen = false" class="pic-modal-card" style="max-width: 780px;">
                <div class="pic-modal-head-green">
                    <div class="flex items-center gap-3">
                        <div class="pic-modal-icon-box">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </div>
                        <div>
                            <h3 class="text-[17px] font-extrabold m-0 leading-tight">Bulk Import Products</h3>
                            <p class="text-[12px] text-emerald-100 m-0 mt-0.5 font-medium">Upload catalog items in bulk using CSV / Excel or paste data.</p>
                        </div>
                    </div>
                    <button type="button" @click="bulkModalOpen = false" class="pic-modal-close" title="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form method="POST"
                      action="{{ route('products.import') }}"
                      enctype="multipart/form-data"
                      @submit="validateBulkSubmit($event)">
                    @csrf

                    <div class="p-5">
                        <!-- Segmented Tabs: File Upload | Paste Text -->
                        <div class="pic-import-tabs">
                            <button type="button"
                                    @click="importTab = 'file'"
                                    :class="importTab === 'file' ? 'is-active' : ''"
                                    class="pic-import-tab-btn">
                                <i class="fa-solid fa-file-arrow-up"></i>
                                <span>File Upload</span>
                            </button>
                            <button type="button"
                                    @click="importTab = 'paste'"
                                    :class="importTab === 'paste' ? 'is-active' : ''"
                                    class="pic-import-tab-btn">
                                <i class="fa-solid fa-bars-staggered"></i>
                                <span>Paste Text</span>
                            </button>
                        </div>

                        <!-- Tab 1: File Upload (2-Column Grid matching Image 3) -->
                        <div x-show="importTab === 'file'" class="grid grid-cols-1 md:grid-cols-2 gap-4 items-stretch">
                            <!-- Left: Drop Zone -->
                            <div class="pic-dropzone"
                                 :class="isDraggingFile ? 'is-dragover' : ''"
                                 @dragover.prevent="isDraggingFile = true"
                                 @dragleave.prevent="isDraggingFile = false"
                                 @drop.prevent="handleFileDrop($event)">
                                <div class="w-16 h-16 rounded-full bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-600 text-2xl">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>

                                <div class="text-[15px] font-extrabold text-[#0B2863]"
                                     x-text="selectedFileName ? selectedFileName : 'Choose File to Upload'"></div>
                                <div class="text-[12px] font-medium text-slate-600"
                                     x-text="selectedFileSizeLabel ? ('Ready to upload (' + selectedFileSizeLabel + ')') : 'Drag & drop your file here, or click to browse'"></div>

                                <input type="file"
                                       x-ref="bulkFileInput"
                                       name="file"
                                       accept=".csv,.xls,.xlsx,.txt"
                                       class="hidden"
                                       @change="handleFileChosen($event)">

                                <button type="button"
                                        @click="$refs.bulkFileInput.click()"
                                        class="mt-1 h-9 px-4 rounded-lg border-2 border-emerald-600 bg-emerald-50 text-emerald-800 text-[12.5px] font-bold inline-flex items-center gap-2 cursor-pointer hover:bg-emerald-100">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <span>Choose File</span>
                                </button>

                                <div class="text-[11px] font-semibold text-slate-500 mt-1">
                                    Supported formats: CSV, XLS, XLSX &nbsp;|&nbsp; Max file size: 5 MB
                                </div>

                                <div x-show="fileError" class="text-[11.5px] font-bold text-rose-600" x-text="fileError"></div>
                            </div>

                            <!-- Right: File Format & Guidelines -->
                            <div class="rounded-xl border border-slate-300 bg-white p-4 flex flex-col justify-between gap-3">
                                <div class="space-y-2.5">
                                    <div class="flex items-center gap-2 text-[14px] font-extrabold text-[#0B2863]">
                                        <i class="fa-solid fa-circle-info text-emerald-600 text-base"></i>
                                        <span>File Format &amp; Guidelines</span>
                                    </div>

                                    <ul class="space-y-2 text-[12px] font-medium text-slate-700 list-none p-0 m-0">
                                        <li class="flex items-start gap-2">
                                            <i class="fa-solid fa-check text-emerald-600 mt-0.5"></i>
                                            <span>Upload CSV, XLS or XLSX file.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fa-solid fa-check text-emerald-600 mt-0.5"></i>
                                            <div class="space-y-1.5">
                                                <span>File must contain the following columns:</span>
                                                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-2.5 py-2 text-[11px] font-bold text-emerald-900 leading-relaxed">
                                                    Head of Account | Head Description | Product Description | Qty | Rate (PKR) | Unit
                                                </div>
                                            </div>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fa-solid fa-check text-emerald-600 mt-0.5"></i>
                                            <span>First row should be column headers.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fa-solid fa-check text-emerald-600 mt-0.5"></i>
                                            <span>Use correct data format (e.g. numbers for Qty &amp; Rate).</span>
                                        </li>
                                    </ul>
                                </div>

                                <a href="{{ route('products.sample-excel') }}"
                                   class="w-full h-9 rounded-lg border-2 border-emerald-600 bg-white text-emerald-800 text-[12.5px] font-bold inline-flex items-center justify-center gap-2 no-underline hover:bg-emerald-50">
                                    <i class="fa-solid fa-download"></i>
                                    <span>Download Sample Template (Excel)</span>
                                </a>
                            </div>
                        </div>

                        <!-- Tab 2: Paste Text -->
                        <div x-show="importTab === 'paste'" class="space-y-3">
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-[12px] font-semibold text-emerald-900 flex flex-wrap items-center justify-between gap-2">
                                <span>
                                    <i class="fa-solid fa-circle-info text-emerald-700 mr-1"></i>
                                    Paste rows separated by <strong>Tab</strong>, <strong>Comma (,)</strong> or <strong>Pipe (|)</strong> in order:
                                    <code class="font-bold">Head of Account | Head Description | Product Description | Qty | Rate (PKR) | Unit</code>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-white border border-emerald-300 text-emerald-800 font-extrabold text-[11px]"
                                      x-text="pastedLineCount + ' row(s) detected'"></span>
                            </div>

                            <div>
                                <label for="bulk_paste_text" class="pic-form-label">Paste Product Rows</label>
                                <textarea id="bulk_paste_text"
                                          name="paste_text"
                                          rows="6"
                                          x-model="pasteText"
                                          placeholder="A03901&#9;Stationery&#9;A4 Offset Printing Paper 80gsm - Ream&#9;1&#9;1450&#9;Ream&#10;A03919&#9;IT Equipment&#9;HP LaserJet Toner 26A&#9;1&#9;2400&#9;Nos"
                                          class="pic-form-textarea font-mono text-[12px]"></textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="bulk_default_unit" class="pic-form-label">Default Unit (If Omitted)</label>
                                    <select id="bulk_default_unit" name="default_unit" class="pic-form-select">
                                        @foreach($standardUnits as $uOpt)
                                            <option value="{{ $uOpt }}">{{ $uOpt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pic-modal-footer">
                        <button type="button"
                                @click="resetBulkImport()"
                                class="h-10 px-4 rounded-xl border border-[#C5DDF7] bg-white text-[#0B2863] text-[13px] font-bold inline-flex items-center gap-2 cursor-pointer hover:bg-slate-50">
                            <i class="fa-solid fa-rotate-left text-xs"></i>
                            <span>Reset</span>
                        </button>

                        <div class="flex items-center gap-2.5">
                            <button type="button"
                                    @click="bulkModalOpen = false"
                                    class="h-10 px-4 rounded-xl border border-slate-300 bg-white text-slate-700 text-[13px] font-bold cursor-pointer hover:bg-slate-50">
                                Cancel
                            </button>

                            <button type="submit"
                                    :disabled="!canSubmitBulk"
                                    :class="canSubmitBulk ? 'bg-[#059669] hover:bg-[#047857] border-[#065F46] cursor-pointer shadow-md' : 'bg-emerald-300 border-emerald-300 cursor-not-allowed opacity-70'"
                                    class="h-10 px-5 rounded-xl border text-white text-[13px] font-bold inline-flex items-center gap-2">
                                <i class="fa-solid fa-file-arrow-up"></i>
                                <span>Import Products</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Copy Row Toast -->
        <div x-show="toastMessage !== ''" x-cloak x-transition class="pic-toast" id="catalog-copy-toast">
            <i class="fa-solid fa-circle-check text-emerald-400"></i>
            <span x-text="toastMessage"></span>
        </div>
    </div>

    <script>
        function productCatalogApp(config) {
            return {
                distinctOptions: config.distinctOptions || {},
                activeColFilters: config.activeColFilters || {},
                sortBy: config.sortBy || '',
                sortDir: config.sortDir || 'asc',
                headAccounts: config.headAccounts || {},
                allAccountHeads: config.allAccountHeads || [],
                allHeadDescriptions: config.allHeadDescriptions || [],

                /* S-02 Add / Edit Product Modal State */
                productModalOpen: false,
                productModalMode: 'create',
                customHeadMode: false,
                customDescMode: false,
                formDirty: false,
                editSnapshot: null,
                formProd: {
                    id: null,
                    head_of_account: '',
                    head_description: '',
                    category_id: '',
                    description: '',
                    quantity: 1,
                    default_price: '0.00',
                    unit: 'Nos'
                },

                /* S-03 Bulk Import Modal State */
                bulkModalOpen: false,
                importTab: 'file',
                isDraggingFile: false,
                selectedFileName: '',
                selectedFileSizeLabel: '',
                hasChosenFile: false,
                fileError: '',
                pasteText: '',

                /* Column Filter Popover */
                filterPopover: {
                    open: false,
                    field: '',
                    label: '',
                    top: 120,
                    left: 40,
                    search: '',
                    allValues: [],
                    selected: []
                },

                toastMessage: '',
                toastTimer: null,

                get pastedLineCount() {
                    return (this.pasteText || '')
                        .split(/\r\n|\r|\n/)
                        .map(l => l.trim())
                        .filter(l => l !== '').length;
                },

                get canSubmitBulk() {
                    if (this.importTab === 'file') {
                        return this.hasChosenFile && !this.fileError;
                    }
                    return this.pastedLineCount > 0;
                },

                get filteredPopoverValues() {
                    const q = (this.filterPopover.search || '').toLowerCase().trim();
                    if (!q) return this.filterPopover.allValues;
                    return this.filterPopover.allValues.filter(v => String(v).toLowerCase().includes(q));
                },

                get allPopoverSelected() {
                    const visible = this.filteredPopoverValues;
                    return visible.length > 0 && visible.every(v => this.filterPopover.selected.includes(v));
                },

                openAddModal() {
                    this.productModalMode = 'create';
                    this.customHeadMode = this.allAccountHeads.length === 0;
                    this.customDescMode = this.allHeadDescriptions.length === 0;
                    this.formDirty = false;
                    this.editSnapshot = null;
                    this.formProd = {
                        id: null,
                        head_of_account: '',
                        head_description: '',
                        category_id: '',
                        description: '',
                        quantity: 1,
                        default_price: '0.00',
                        unit: ''
                    };
                    this.productModalOpen = true;
                },

                openEditModal(prod) {
                    this.productModalMode = 'edit';
                    const headVal = (prod.head_of_account || '').trim();
                    const descVal = (prod.head_description || '').trim();
                    this.customHeadMode = headVal !== '' ? !this.allAccountHeads.includes(headVal) : (this.allAccountHeads.length === 0);
                    this.customDescMode = descVal !== '' ? !this.allHeadDescriptions.includes(descVal) : (this.allHeadDescriptions.length === 0);
                    this.formDirty = false;

                    const initial = {
                        id: prod.id,
                        head_of_account: headVal,
                        head_description: descVal,
                        category_id: prod.category_id ? String(prod.category_id) : '',
                        description: prod.description || '',
                        quantity: prod.quantity || 1,
                        default_price: prod.default_price !== undefined && prod.default_price !== null ? Number(prod.default_price).toFixed(2) : '0.00',
                        unit: prod.unit || 'Nos'
                    };
                    this.editSnapshot = { ...initial };
                    this.formProd = { ...initial };
                    this.productModalOpen = true;
                },

                closeProductModal() {
                    if (!this.formDirty) {
                        this.productModalOpen = false;
                        return;
                    }
                    window.erpPopup.warning('Discard unsaved product changes?', {
                        showCancel: true,
                        confirmText: 'Discard',
                        cancelText: 'Stay',
                        onConfirm: () => { this.productModalOpen = false; }
                    });
                },

                resetProductForm() {
                    if (this.productModalMode === 'edit' && this.editSnapshot) {
                        this.formProd = { ...this.editSnapshot };
                    } else {
                        this.formProd = {
                            id: null,
                            head_of_account: '',
                            head_description: '',
                            category_id: '',
                            description: '',
                            quantity: 1,
                            default_price: '0.00',
                            unit: ''
                        };
                    }
                    this.formDirty = false;
                },

                handleHeadAccountSelect(val) {
                    this.formDirty = true;
                    if (val === '__CUSTOM__') {
                        this.customHeadMode = true;
                        this.formProd.head_of_account = '';
                        return;
                    }
                    this.autoFillDescFromCode(val);
                },

                handleHeadDescriptionSelect(val) {
                    this.formDirty = true;
                    if (val === '__CUSTOM__') {
                        this.customDescMode = true;
                        this.formProd.head_description = '';
                    }
                },

                autoFillDescFromCode(codeVal) {
                    const key = (codeVal || '').trim().toUpperCase();
                    const mapped = key ? this.headAccounts[key] : null;
                    if (!mapped) return;
                    if (mapped.head_description) {
                        this.formProd.head_description = mapped.head_description;
                        if (!this.allHeadDescriptions.includes(mapped.head_description)) {
                            this.customDescMode = true;
                        }
                    }
                    if (mapped.category_id) {
                        this.formProd.category_id = String(mapped.category_id);
                    }
                },

                openBulkImportModal() {
                    this.resetBulkImport();
                    this.importTab = 'file';
                    this.bulkModalOpen = true;
                },

                handleFileChosen(event) {
                    const file = event.target.files && event.target.files[0];
                    this.setSelectedFile(file);
                },

                handleFileDrop(event) {
                    this.isDraggingFile = false;
                    const file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
                    if (!file || !this.$refs.bulkFileInput) return;
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        this.$refs.bulkFileInput.files = dt.files;
                    } catch (e) {}
                    this.setSelectedFile(file);
                },

                setSelectedFile(file) {
                    this.fileError = '';
                    if (!file) {
                        this.selectedFileName = '';
                        this.selectedFileSizeLabel = '';
                        this.hasChosenFile = false;
                        return;
                    }
                    const ext = (file.name.split('.').pop() || '').toLowerCase();
                    if (!['csv', 'xls', 'xlsx', 'txt'].includes(ext)) {
                        this.fileError = 'Unsupported format. Please select CSV, XLS or XLSX.';
                        this.hasChosenFile = false;
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        this.fileError = 'File exceeds 5 MB limit.';
                        this.hasChosenFile = false;
                        return;
                    }
                    this.selectedFileName = file.name;
                    this.selectedFileSizeLabel = file.size >= 1024 * 1024
                        ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                        : Math.max(1, Math.round(file.size / 1024)) + ' KB';
                    this.hasChosenFile = true;
                },

                resetBulkImport() {
                    this.selectedFileName = '';
                    this.selectedFileSizeLabel = '';
                    this.hasChosenFile = false;
                    this.fileError = '';
                    this.pasteText = '';
                    if (this.$refs.bulkFileInput) {
                        this.$refs.bulkFileInput.value = '';
                    }
                },

                validateBulkSubmit(event) {
                    if (!this.canSubmitBulk) {
                        event.preventDefault();
                        return false;
                    }
                    if (this.importTab === 'file') {
                        this.pasteText = '';
                    } else if (this.$refs.bulkFileInput) {
                        this.$refs.bulkFileInput.value = '';
                    }
                    return true;
                },

                toggleColumnSort(field) {
                    if (this.sortBy === field) {
                        this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.sortBy = field;
                        this.sortDir = 'asc';
                    }
                    this.$nextTick(() => document.getElementById('catalog-filter-form').submit());
                },

                isColFiltered(field) {
                    const f = this.activeColFilters[field];
                    return (Array.isArray(f) && f.length > 0) || this.sortBy === field;
                },

                openColumnFilter(field, label, event) {
                    const rect = event.currentTarget.getBoundingClientRect();
                    const values = (this.distinctOptions[field] || []).map(v => String(v));
                    const current = this.activeColFilters[field];
                    this.filterPopover.field = field;
                    this.filterPopover.label = label;
                    this.filterPopover.allValues = values;
                    this.filterPopover.selected = (Array.isArray(current) && current.length > 0) ? [...current] : [...values];
                    this.filterPopover.search = '';
                    this.filterPopover.top = Math.min(window.innerHeight - 360, rect.bottom + 6);
                    this.filterPopover.left = Math.min(window.innerWidth - 275, Math.max(12, rect.left - 110));
                    this.filterPopover.open = true;
                },

                togglePopoverSelectAll(checked) {
                    const visible = this.filteredPopoverValues;
                    if (checked) {
                        this.filterPopover.selected = Array.from(new Set([...this.filterPopover.selected, ...visible]));
                    } else {
                        this.filterPopover.selected = this.filterPopover.selected.filter(v => !visible.includes(v));
                    }
                },

                applySort(field, dir) {
                    this.sortBy = field;
                    this.sortDir = dir;
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('catalog-filter-form').submit());
                },

                applyColumnFilter() {
                    const field = this.filterPopover.field;
                    if (this.filterPopover.selected.length === this.filterPopover.allValues.length || this.filterPopover.selected.length === 0) {
                        delete this.activeColFilters[field];
                    } else {
                        this.activeColFilters[field] = [...this.filterPopover.selected];
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('catalog-filter-form').submit());
                },

                clearColumnFilter() {
                    const field = this.filterPopover.field;
                    delete this.activeColFilters[field];
                    if (this.sortBy === field) {
                        this.sortBy = '';
                        this.sortDir = 'asc';
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('catalog-filter-form').submit());
                },

                copyEntireProductRow(row) {
                    const tsv = [
                        row.head_of_account ?? '-',
                        row.head_description ?? '-',
                        row.description ?? '',
                        row.quantity ?? '1',
                        row.rate ?? '0.00',
                        row.unit ?? 'Nos'
                    ].join('\t');

                    window.__lastCopiedProductRow = tsv;

                    const showNotice = () => {
                        this.toastMessage = 'Product row copied successfully.';
                        if (this.toastTimer) clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => { this.toastMessage = ''; }, 2600);
                    };

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(tsv).then(showNotice).catch(() => {
                            this.fallbackCopy(tsv);
                            showNotice();
                        });
                    } else {
                        this.fallbackCopy(tsv);
                        showNotice();
                    }
                },

                fallbackCopy(text) {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(ta);
                }
            };
        }
    </script>
</x-app-layout>
