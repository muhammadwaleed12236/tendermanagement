<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + DEPARTMENT BILLING LEDGER REPORT
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .dbl-shell {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 40px;
            color: #0b2863;
            overflow-x: clip;
        }
        .dbl-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .dbl-shell *::before,
        .dbl-shell *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .dbl-container {
            max-width: 1460px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Breadcrumb Navigation */
        .dbl-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            padding-left: 2px;
        }
        .dbl-breadcrumb a {
            color: #0866D9;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .dbl-breadcrumb a:hover { text-decoration: underline; }

        /* Lock PDF Master Header Banner */
        .dbl-master-banner {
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
        .dbl-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .dbl-banner-secretariat {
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
            .dbl-banner-secretariat { display: block; }
        }
        .dbl-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }
        .dbl-header-icon {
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
        .dbl-banner-divider {
            width: 2px;
            height: 38px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }
        .dbl-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
        }
        .dbl-subtitle {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }
        .dbl-header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }
        .dbl-btn-export {
            height: 39px;
            padding: 0 16px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            color: #0B2863;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
            white-space: nowrap;
        }
        .dbl-btn-export:hover {
            background: #F8FAFC;
            transform: translateY(-1px);
        }

        /* Lock PDF Gradient-Wave KPI Cards (14px Labels, 2-Digit Numbers, FA Icons) */
        .dbl-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }
        @media (max-width: 960px) {
            .dbl-stats-grid { grid-template-columns: 1fr; }
        }
        .dbl-kpi-card {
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
        .dbl-kpi-card.is-navy {
            border-color: #0B2863;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAEFF7 100%);
        }
        .dbl-kpi-card.is-teal {
            border-color: #0D9488;
            background: linear-gradient(180deg, #FFFFFF 0%, #E6F7F5 100%);
        }
        .dbl-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 22px;
            pointer-events: none;
            z-index: 1;
        }
        .dbl-kpi-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .dbl-kpi-label {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.01em;
            color: #173870;
            line-height: 1.25;
        }
        .dbl-kpi-card.is-teal .dbl-kpi-label { color: #115E59; }
        .dbl-kpi-val {
            font-size: 27px;
            font-weight: 900;
            color: #0B2863;
            line-height: 1.15;
            margin: 4px 0 3px;
        }
        .dbl-kpi-card.is-teal .dbl-kpi-val { color: #134E4A; }
        .dbl-kpi-sub {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .dbl-kpi-icon {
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
        .dbl-kpi-card:hover .dbl-kpi-icon {
            transform: scale(1.08) rotate(-4deg);
        }
        .dbl-kpi-card.is-navy .dbl-kpi-icon {
            background: #0B2863;
            border-bottom-color: #041333;
            box-shadow: 0 8px 18px rgba(11, 40, 99, 0.35);
        }
        .dbl-kpi-card.is-teal .dbl-kpi-icon {
            background: #0D9488;
            border-bottom-color: #064e3b;
            box-shadow: 0 8px 18px rgba(13, 148, 136, 0.35);
        }

        /* Lock PDF Curved-Tab Ledger Report Card */
        .dbl-report-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(21, 101, 192, 0.11);
            overflow: visible;
        }
        .dbl-section-bar {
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
        .dbl-curved-tab {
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
        .dbl-section-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
            gap: 12px;
            padding: 6px 16px;
            flex-wrap: wrap;
        }
        .dbl-showing-pill {
            font-size: 12px;
            font-weight: 800;
            color: #0052B4;
            background: #E3F2FD;
            border: 1px solid #BFD9F8;
            border-radius: 999px;
            padding: 4px 12px;
            white-space: nowrap;
        }

        /* 5-Filter + Search Toolbar */
        .dbl-controls-bar {
            padding: 12px 14px;
            border-bottom: 1.5px solid #E3F2FD;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 8px;
            background: #FFFFFF;
        }
        .dbl-filter-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 0 0 auto;
        }
        .dbl-filter-group.is-sm {
            width: 88px;
        }
        .dbl-filter-group.is-sm:nth-of-type(3) {
            width: 104px;
        }
        .dbl-filter-group.is-md {
            width: 124px;
        }
        .dbl-filter-group.is-lg {
            width: 128px;
        }
        @media (max-width: 1280px) {
            .dbl-filter-group.is-sm { width: 84px; }
            .dbl-filter-group.is-sm:nth-of-type(3) { width: 100px; }
            .dbl-filter-group.is-md { width: 116px; }
            .dbl-filter-group.is-lg { width: 118px; }
        }
        .dbl-filter-caption {
            font-size: 11px;
            font-weight: 800;
            color: #0B2863;
            padding-left: 2px;
        }
        .dbl-search-wrap {
            position: relative;
            flex: 1 1 250px;
            min-width: 225px;
        }
        .dbl-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 12.5px;
            line-height: 1;
            pointer-events: none;
            z-index: 2;
        }
        .dbl-search-input {
            box-sizing: border-box;
            width: 100%;
            height: 38px;
            padding: 0 12px 0 34px;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
            outline: none;
        }
        .dbl-search-input:focus {
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }
        .dbl-select {
            box-sizing: border-box;
            width: 100%;
            height: 38px;
            padding: 0 22px 0 9px;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            color: #0B2863;
            background: #FFFFFF;
            outline: none;
        }
        .dbl-select:focus {
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.14);
        }
        .dbl-btn-search {
            height: 38px;
            padding: 0 13px;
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
            flex-shrink: 0;
        }
        .dbl-btn-search:hover { background: #0052B4; }
        .dbl-btn-reset {
            height: 38px;
            padding: 0 11px;
            border-radius: 9px;
            background: #F8FAFC;
            border: 1.5px solid #CBD5E1;
            color: #0B2863;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .dbl-btn-reset:hover {
            background: #EFF6FF;
            border-color: #9DC0EC;
            color: #0866D9;
        }

        /* Lock PDF Separated #E3F2FD Rounded Table (Centered Content) */
        .dbl-table-outer {
            padding: 12px 14px 14px;
        }
        .tr-table-wrap {
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            overflow-x: auto;
            background: #FFFFFF;
        }
        .dbl-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 2px 3px;
            text-align: center;
            table-layout: auto;
        }
        .dbl-table th {
            background: #E3F2FD;
            padding: 7px 5px;
            font-size: 11px;
            font-weight: 700;
            color: #111827;
            border: 1px solid #C5DDF7;
            border-radius: 6px;
            white-space: normal;
            line-height: 1.2;
            text-align: center;
            vertical-align: middle;
        }
        .dbl-table td {
            background: #FFFFFF;
            padding: 6px 5px;
            font-size: 11.5px;
            font-weight: 500;
            color: #111827;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
            text-align: center;
        }
        .dbl-table tbody tr:hover td { background: #F5F9FF; }
        .dbl-th-inner {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 3px;
        }
        .dbl-col-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 1px solid #BFD9F8;
            background: #FFFFFF;
            color: #475569;
            cursor: pointer;
            font-size: 8.5px;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .dbl-col-filter-btn:hover,
        .dbl-col-filter-btn.is-filtered {
            background: #0866D9;
            border-color: #0052B4;
            color: #FFFFFF;
        }
        .dbl-table td.dbl-desc-cell {
            text-align: justify !important;
            text-align-last: left !important;
            white-space: pre-line;
            line-height: 1.45;
            padding: 8px 8px !important;
            min-width: 135px;
            max-width: 210px;
            word-break: break-word;
            font-weight: 600;
            color: #0B2863;
        }
        .dbl-bulk-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }
        .dbl-bulk-btn-select {
            height: 34px;
            padding: 0 13px;
            border-radius: 8px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0052B4;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .dbl-bulk-btn-delete {
            height: 34px;
            padding: 0 13px;
            border-radius: 8px;
            background: linear-gradient(180deg, #EF4444 0%, #DC2626 100%);
            border: 1px solid #B91C1C;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .dbl-bulk-btn-delete:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }
        .dbl-act-btn {
            height: 28px;
            padding: 0 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .dbl-act-edit { background: #1D75F0; border-color: #0C52C9; color: #FFFFFF; }
        .dbl-act-edit:hover { background: #0C52C9; }
        .dbl-act-del { background: #DC2626; border-color: #B91C1C; color: #FFFFFF; }
        .dbl-act-del:hover { background: #B91C1C; }
        .dbl-act-save { background: #16A34A; border-color: #15803D; color: #FFFFFF; }
        .dbl-act-save:hover { background: #15803D; }
        .dbl-act-cancel { background: #F1F5F9; border-color: #CBD5E1; color: #334155; }
        .dbl-inline-input,
        .dbl-inline-textarea {
            width: 100%;
            min-width: 68px;
            padding: 5px 7px;
            border: 1.5px solid #0866D9;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
            box-sizing: border-box;
        }
        .dbl-inline-textarea {
            min-width: 230px;
            line-height: 1.45;
            resize: vertical;
        }

        /* Lock PDF Pagination Footer */
        .dbl-table-footer {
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
        .dbl-filter-popover {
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
        .dbl-sort-btn {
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
        .dbl-sort-btn:hover { background: #EFF6FF; color: #0866D9; }
        .dbl-pop-list {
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
        .dbl-pop-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #1E293B;
            padding: 3px 4px;
            border-radius: 5px;
            cursor: pointer;
        }
        .dbl-pop-item:hover { background: #E3F2FD; }

        [x-cloak] { display: none !important; }
    </style>

    @php
        $exportUrl = route('department-billing-ledger.export', request()->query());
    @endphp

    <div class="dbl-shell"
         x-data="departmentBillingLedger({
             distinctOptions: @js($distinctOptions),
             activeColFilters: @js($colFilters),
             sortBy: @js($sortBy),
             sortDir: @js($sortDir)
         })">
        <div class="dbl-container">

            <!-- Breadcrumb -->
            <div class="dbl-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a>
                <span class="text-slate-400">/</span>
                <span>Reports</span>
                <span class="text-slate-400">/</span>
                <span class="text-[#0B2863]">Department Billing Ledger</span>
            </div>

            <!-- Lock PDF Master Header Banner -->
            <div class="dbl-master-banner">
                <svg class="dbl-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="dbl-banner-secretariat" aria-hidden="true">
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

                <div class="dbl-header-left">
                    <div class="dbl-header-icon"><x-master-icon type="billing_ledger" /></div>
                    <div class="dbl-banner-divider"></div>
                    <div>
                        <h1 class="dbl-title">Department Billing Ledger</h1>
                        <p class="dbl-subtitle">View &amp; Analyze Departmental Billing Records By Financial Year, Quarter, Cost Centre, Account Head, Vendor &amp; Tax</p>
                    </div>
                </div>

                <div class="dbl-header-right" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;position:relative;z-index:3;">
                    <button type="button"
                            id="btn_open_ledger_import"
                            @click="importModalOpen = true"
                            class="dbl-btn-export"
                            style="background:#ECFDF5;border-color:#86EFAC;color:#065F46;cursor:pointer;">
                        <i class="fa-solid fa-file-import text-emerald-700 text-sm"></i>
                        <span>+ Import</span>
                    </button>
                    <a href="{{ $exportUrl }}" id="btn_export_ledger_excel" class="dbl-btn-export">
                        <i class="fa-solid fa-file-excel text-emerald-700 text-sm"></i>
                        <span>Export to Excel</span>
                    </a>
                </div>
            </div>

            <!-- Alerts -->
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

            <!-- 3 Lock PDF Gradient-Wave KPI Cards (14px Labels, 2-Digit Numbers, FA Icons) -->
            <div class="dbl-stats-grid">
                <!-- Card 1: Total Records -->
                <div class="dbl-kpi-card">
                    <div class="dbl-kpi-body">
                        <div class="dbl-kpi-label">Total Records</div>
                        <div class="dbl-kpi-val">{{ str_pad((string) $totalBilledEntries, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="dbl-kpi-sub">Active Departmental Billing Entries</div>
                    </div>
                    <div class="dbl-kpi-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <svg class="dbl-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.95"/>
                    </svg>
                </div>

                <!-- Card 2: Active Cost Centres -->
                <div class="dbl-kpi-card is-navy">
                    <div class="dbl-kpi-body">
                        <div class="dbl-kpi-label">Active Cost Centres</div>
                        <div class="dbl-kpi-val">{{ str_pad((string) $activeCostCenters, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="dbl-kpi-sub">Mapped Departmental Cost Centres</div>
                    </div>
                    <div class="dbl-kpi-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <svg class="dbl-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#CBD5E1" fill-opacity="0.55"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#CBD5E1" fill-opacity="0.85"/>
                    </svg>
                </div>

                <!-- Card 3: Financial Years -->
                <div class="dbl-kpi-card is-teal">
                    <div class="dbl-kpi-body">
                        <div class="dbl-kpi-label">Financial Years</div>
                        <div class="dbl-kpi-val">{{ str_pad((string) $financialYearsCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="dbl-kpi-sub">Periods Tracked In Current Dataset</div>
                    </div>
                    <div class="dbl-kpi-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <svg class="dbl-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#99F6E4" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#99F6E4" fill-opacity="0.95"/>
                    </svg>
                </div>
            </div>

            <!-- S-01: Department Billing Ledger Report Card -->
            <div class="dbl-report-card">
                <div class="dbl-section-bar">
                    <div class="flex items-stretch">
                        <div class="dbl-curved-tab">
                            <i class="fa-solid fa-table-list text-sm"></i>
                            <span>Department Billing Ledger Report</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>

                    <div class="dbl-section-meta">
                        <span class="text-xs font-semibold text-slate-600">Billing ledger synced from departmental bills &amp; Excel imports (inline edit enabled)</span>
                        <span class="dbl-showing-pill">
                            Showing {{ $ledgerRows->firstItem() ?? 0 }}&ndash;{{ $ledgerRows->lastItem() ?? 0 }} of {{ number_format($ledgerRows->total()) }} records
                        </span>
                    </div>
                </div>

                <!-- Search & 5-Dropdown Filter Toolbar -->
                <form id="ledger-filter-form" method="GET" action="{{ route('department-billing-ledger.index') }}" class="dbl-controls-bar">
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

                    <div class="dbl-search-wrap">
                        <i class="fa-solid fa-magnifying-glass dbl-search-icon" aria-hidden="true"></i>
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Search item, head, vendor..."
                               class="dbl-search-input">
                    </div>

                    <div class="dbl-filter-group is-sm">
                        <span class="dbl-filter-caption">Years</span>
                        <select name="financial_year" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Years</option>
                            @foreach($distinctOptions['financial_year'] as $fy)
                                <option value="{{ $fy }}" {{ $selectedFinancialYear === $fy ? 'selected' : '' }}>{{ $fy }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dbl-filter-group is-sm">
                        <span class="dbl-filter-caption">Quarter</span>
                        <select name="quarter" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Quarters</option>
                            @foreach($distinctOptions['quarter'] as $qtr)
                                <option value="{{ $qtr }}" {{ $selectedQuarter === $qtr ? 'selected' : '' }}>{{ $qtr }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dbl-filter-group is-md">
                        <span class="dbl-filter-caption">Cost Centre</span>
                        <select name="cost_center" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Cost Centres</option>
                            @foreach($distinctOptions['cost_center'] as $cc)
                                <option value="{{ $cc }}" {{ $selectedCostCenter === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dbl-filter-group is-lg">
                        <span class="dbl-filter-caption">Department Name</span>
                        <select name="department_name" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Departments</option>
                            @foreach($distinctOptions['short_name'] as $dName)
                                <option value="{{ $dName }}" {{ $selectedDepartmentName === $dName ? 'selected' : '' }}>{{ $dName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="dbl-filter-group is-lg">
                        <span class="dbl-filter-caption">Vendor Name</span>
                        <select name="vendor" onchange="this.form.submit()" class="dbl-select">
                            <option value="">All Vendors</option>
                            @foreach($distinctOptions['vendor_name'] as $vName)
                                <option value="{{ $vName }}" {{ $selectedVendor === $vName ? 'selected' : '' }}>{{ $vName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="dbl-btn-search">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Search</span>
                    </button>

                    <a href="{{ route('department-billing-ledger.index') }}" class="dbl-btn-reset">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        <span>Reset</span>
                    </a>
                </form>

                <!-- Bulk Selection Bar + Separated Rounded Report Table -->
                <div class="dbl-table-outer">
                    <div class="dbl-bulk-bar">
                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" @click="toggleSelectAllButton()" class="dbl-bulk-btn-select">
                                <i class="fa-solid fa-square-check"></i>
                                <span x-text="allVisibleSelected ? 'Unselect All' : 'Select All'">Select All</span>
                            </button>
                            <button type="button"
                                    @click="submitBulkDelete()"
                                    :disabled="selectedTokens.length === 0"
                                    class="dbl-bulk-btn-delete">
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Delete Selected</span>
                                <span x-show="selectedTokens.length > 0" x-text="'(' + selectedTokens.length + ')'"></span>
                            </button>
                        </div>
                        <form id="ledger-bulk-delete-form" method="POST" action="{{ route('department-billing-ledger.bulk-destroy') }}" class="hidden">
                            @csrf
                            <template x-for="tok in selectedTokens" :key="tok">
                                <input type="hidden" name="selected_rows[]" :value="tok">
                            </template>
                        </form>
                    </div>

                    <div class="tr-table-wrap">
                        <table class="dbl-table">
                            <thead>
                                <tr>
                                    <th style="width: 32px;">
                                        <input type="checkbox"
                                               :checked="allVisibleSelected"
                                               @change="toggleSelectAllVisible($event.target.checked)"
                                               class="w-3.5 h-3.5 accent-[#0866D9] cursor-pointer"
                                               title="Select / Deselect All Rows">
                                    </th>
                                    <th style="width: 48px; white-space: nowrap;">Sr. No.</th>
                                    @php
                                        $headerCols = [
                                            ['key' => 'financial_year', 'label' => 'Years', 'html' => 'Years', 'w' => '68px'],
                                            ['key' => 'quarter', 'label' => 'Quarter', 'html' => 'Quarter', 'w' => '62px'],
                                            ['key' => 'cost_center', 'label' => 'Cost Centre', 'html' => 'Cost<br>Centre', 'w' => '68px'],
                                            ['key' => 'short_name', 'label' => 'Department Name', 'html' => 'Department<br>Name', 'w' => '112px'],
                                            ['key' => 'head_of_account', 'label' => 'Head of Account', 'html' => 'Head of<br>Account', 'w' => '72px'],
                                            ['key' => 'head_description', 'label' => 'Head Description', 'html' => 'Head<br>Description', 'w' => '98px'],
                                            ['key' => 'description', 'label' => 'Item Description', 'html' => 'Item<br>Description', 'w' => ''],
                                            ['key' => 'quantity', 'label' => 'Qty', 'html' => 'Qty', 'w' => '42px'],
                                            ['key' => 'rate', 'label' => 'Rate', 'html' => 'Rate', 'w' => '66px'],
                                            ['key' => 'vendor_name', 'label' => 'Vendor Name', 'html' => 'Vendor<br>Name', 'w' => '96px'],
                                            ['key' => 'tax_info', 'label' => 'Tax %', 'html' => 'Tax %', 'w' => '64px'],
                                        ];
                                    @endphp

                                    @foreach($headerCols as $col)
                                        <th @if(!empty($col['w'])) style="width: {{ $col['w'] }};" @endif>
                                            <span class="dbl-th-inner">
                                                <button type="button"
                                                        @click="toggleColumnSort('{{ $col['key'] }}')"
                                                        class="inline-flex items-center gap-1 bg-transparent border-none p-0 text-inherit font-bold cursor-pointer leading-tight"
                                                        title="Sort by {{ $col['label'] }}">
                                                    <span>{!! $col['html'] !!}</span>
                                                    <i class="fa-solid {{ $sortBy === $col['key'] ? ($sortDir === 'desc' ? 'fa-arrow-down-wide-short text-[#0866D9]' : 'fa-arrow-up-short-wide text-[#0866D9]') : 'fa-arrows-up-down text-slate-400' }} text-[9.5px]"></i>
                                                </button>
                                                <button type="button"
                                                        @click.stop="openColumnFilter('{{ $col['key'] }}', '{{ $col['label'] }}', $event)"
                                                        :class="isColFiltered('{{ $col['key'] }}') ? 'is-filtered' : ''"
                                                        class="dbl-col-filter-btn"
                                                        title="Filter {{ $col['label'] }}">
                                                    <i class="fa-solid fa-filter"></i>
                                                </button>
                                            </span>
                                        </th>
                                    @endforeach
                                    <th style="width: 82px; white-space: nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ledgerRows as $idx => $row)
                                    @php
                                        $sno = ($ledgerRows->currentPage() - 1) * $ledgerRows->perPage() + $idx + 1;
                                        $taxLabel = $row['tax_info'] && $row['tax_info'] !== '-' ? $row['tax_info'] : 'No Tax';
                                        $hasTaxBadge = $taxLabel !== 'No Tax' && $taxLabel !== '-';
                                        $rowToken = $row['source_type'] . ':' . $row['source_id'];
                                        $rowUid = $row['uid'];
                                        $isLedgerEntry = $row['source_type'] === 'ledger_entry';
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                   value="{{ $rowToken }}"
                                                   x-model="selectedTokens"
                                                   data-visible-token="{{ $rowToken }}"
                                                   class="w-4 h-4 accent-[#0866D9] cursor-pointer">
                                        </td>

                                        <td class="font-bold text-slate-600 whitespace-nowrap">{{ str_pad((string) $sno, 2, '0', STR_PAD_LEFT) }}</td>

                                        <td class="font-semibold text-slate-700 whitespace-nowrap">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ $row['financial_year'] }}</span>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="financial_year" value="{{ $row['financial_year'] === '-' ? '' : $row['financial_year'] }}" class="dbl-inline-input" style="min-width:76px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $row['financial_year'] }}</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap">
                                            <div x-show="editingUid !== '{{ $rowUid }}'">
                                                @if($row['quarter'] !== '-')
                                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#E3F2FD] border border-[#BFD9F8] text-[#0866D9] font-extrabold text-[11px]">
                                                        {{ $row['quarter'] }}
                                                    </span>
                                                @else
                                                    <span class="text-slate-400 font-bold">-</span>
                                                @endif
                                            </div>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="quarter" value="{{ $row['quarter'] === '-' ? '' : $row['quarter'] }}" class="dbl-inline-input" style="min-width:68px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $row['quarter'] }}</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap">
                                            <div x-show="editingUid !== '{{ $rowUid }}'">
                                                @if($row['cost_center'] !== '-')
                                                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-blue-50 border border-blue-200 text-[#0052B4] font-extrabold text-[11.5px]">
                                                        {{ $row['cost_center'] }}
                                                    </span>
                                                @else
                                                    <span class="text-slate-400 font-bold">-</span>
                                                @endif
                                            </div>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="cost_center" value="{{ $row['cost_center'] === '-' ? '' : $row['cost_center'] }}" class="dbl-inline-input" style="min-width:74px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $row['cost_center'] }}</span>
                                            @endif
                                        </td>

                                        <td class="font-bold text-[#0B2863] max-w-[190px]">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ $row['short_name'] }}</span>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="short_name" value="{{ $row['short_name'] === '-' ? '' : $row['short_name'] }}" class="dbl-inline-input" style="min-width:130px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $row['short_name'] }}</span>
                                            @endif
                                        </td>

                                        <td class="font-bold text-[#0B2863] whitespace-nowrap">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ $row['head_of_account'] }}</span>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="head_of_account" value="{{ $row['head_of_account'] === '-' ? '' : $row['head_of_account'] }}" class="dbl-inline-input" style="min-width:78px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $row['head_of_account'] }}</span>
                                            @endif
                                        </td>

                                        <td class="text-slate-700 max-w-[175px]">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ $row['head_description'] }}</span>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="head_description" value="{{ $row['head_description'] === '-' ? '' : $row['head_description'] }}" class="dbl-inline-input" style="min-width:125px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $row['head_description'] }}</span>
                                            @endif
                                        </td>

                                        <td class="dbl-desc-cell">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ $row['description'] }}</span>
                                            <textarea x-show="editingUid === '{{ $rowUid }}'" x-cloak form="ledger-edit-form-{{ $rowUid }}" name="description" rows="3" required class="dbl-inline-textarea">{{ $row['description'] }}</textarea>
                                        </td>

                                        <td class="font-bold text-[#0B2863] whitespace-nowrap">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ rtrim(rtrim(number_format((float) $row['quantity'], 2), '0'), '.') }}</span>
                                            <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="number" step="0.01" min="0.01" form="ledger-edit-form-{{ $rowUid }}" name="quantity" value="{{ rtrim(rtrim(number_format((float) $row['quantity'], 2, '.', ''), '0'), '.') }}" required class="dbl-inline-input" style="min-width:62px;text-align:center;">
                                        </td>

                                        <td class="font-extrabold text-[#0B2863] whitespace-nowrap">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ number_format((float) $row['rate'], 2) }}</span>
                                            <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="number" step="0.01" min="0" form="ledger-edit-form-{{ $rowUid }}" name="rate" value="{{ number_format((float) $row['rate'], 2, '.', '') }}" required class="dbl-inline-input" style="min-width:78px;text-align:center;">
                                        </td>

                                        <td class="font-semibold text-[#0B2863] max-w-[160px]">
                                            <span x-show="editingUid !== '{{ $rowUid }}'">{{ $row['vendor_name'] }}</span>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="vendor_name" value="{{ $row['vendor_name'] === '-' ? '' : $row['vendor_name'] }}" class="dbl-inline-input" style="min-width:115px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $row['vendor_name'] }}</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap">
                                            <div x-show="editingUid !== '{{ $rowUid }}'">
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $hasTaxBadge ? 'bg-[#DBEAFE] border border-[#93C5FD] text-[#1D4ED8]' : 'bg-slate-100 border border-slate-300 text-slate-600' }}">
                                                    {{ $taxLabel }}
                                                </span>
                                            </div>
                                            @if($isLedgerEntry)
                                                <input x-show="editingUid === '{{ $rowUid }}'" x-cloak type="text" form="ledger-edit-form-{{ $rowUid }}" name="tax_info" value="{{ $row['tax_info'] === '-' ? '' : $row['tax_info'] }}" class="dbl-inline-input" style="min-width:76px;">
                                            @else
                                                <span x-show="editingUid === '{{ $rowUid }}'" x-cloak class="text-slate-400 text-[11px]">{{ $taxLabel }}</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap">
                                            <form id="ledger-edit-form-{{ $rowUid }}" method="POST" action="{{ route('department-billing-ledger.update', [$row['source_type'], $row['source_id']]) }}" class="hidden">
                                                @csrf
                                                @method('PUT')
                                            </form>
                                            <form id="ledger-del-form-{{ $rowUid }}" method="POST" action="{{ route('department-billing-ledger.destroy', [$row['source_type'], $row['source_id']]) }}" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                            <div x-show="editingUid !== '{{ $rowUid }}'" class="inline-flex items-center gap-1.5">
                                                <button type="button" @click="editingUid = '{{ $rowUid }}'" class="dbl-act-btn dbl-act-edit" title="Edit Row Inline">
                                                    <i class="fa-solid fa-pen"></i><span>Edit</span>
                                                </button>
                                                <button type="button"
                                                        onclick="const f=document.getElementById('ledger-del-form-{{ $rowUid }}'); window.openConfirmDeleteModal('Are you sure you want to delete this ledger record?', () => f.submit());"
                                                        class="dbl-act-btn dbl-act-del" title="Delete Row">
                                                    <i class="fa-solid fa-trash-can"></i><span>Delete</span>
                                                </button>
                                            </div>

                                            <div x-show="editingUid === '{{ $rowUid }}'" x-cloak class="inline-flex items-center gap-1.5">
                                                <button type="submit" form="ledger-edit-form-{{ $rowUid }}" class="dbl-act-btn dbl-act-save" title="Save Changes">
                                                    <i class="fa-solid fa-check"></i><span>Save</span>
                                                </button>
                                                <button type="button" @click="editingUid = null" class="dbl-act-btn dbl-act-cancel" title="Cancel">
                                                    <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="14" style="padding: 36px 16px; color: #64748b;">
                                            <i class="fa-solid fa-file-circle-xmark text-2xl text-slate-300 mb-2 block"></i>
                                            <div class="font-bold text-slate-600">No billing ledger records match the current search or filters.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Lock PDF Pagination Footer (Exact Tender Register Match) -->
                    <div class="mt-3">
                        <x-erp-pagination :paginator="$ledgerRows" label="entries" />
                    </div>
                </div>
            </div>

        </div>

        <!-- Excel-Style Floating Column Filter Popover -->
        <div x-show="filterPopover.open"
             x-cloak
             @click.outside="filterPopover.open = false"
             class="dbl-filter-popover"
             :style="{ top: filterPopover.top + 'px', left: filterPopover.left + 'px' }">
            <div class="text-[12px] font-extrabold text-[#0B2863] pb-1.5 mb-1.5 border-b border-slate-200 flex items-center gap-1.5">
                <i class="fa-solid fa-filter text-[#0866D9]"></i>
                <span x-text="'Filter & Sort: ' + filterPopover.label"></span>
            </div>

            <button type="button" class="dbl-sort-btn" @click="applySort(filterPopover.field, 'asc')">
                <i class="fa-solid fa-arrow-up-a-z text-[#0866D9]"></i>
                <span>Sort Ascending (A &rarr; Z)</span>
            </button>
            <button type="button" class="dbl-sort-btn" @click="applySort(filterPopover.field, 'desc')">
                <i class="fa-solid fa-arrow-down-z-a text-[#0866D9]"></i>
                <span>Sort Descending (Z &rarr; A)</span>
            </button>

            <div class="mt-1.5">
                <input type="text"
                       x-model="filterPopover.search"
                       placeholder="Search values..."
                       class="w-full h-8 px-2.5 border border-[#C5DDF7] rounded-lg text-xs font-semibold outline-none focus:border-[#0866D9]">
            </div>

            <div class="dbl-pop-list">
                <label class="dbl-pop-item font-extrabold border-b border-slate-200 pb-1">
                    <input type="checkbox"
                           :checked="allPopoverSelected"
                           @change="togglePopoverSelectAll($event.target.checked)"
                           class="accent-[#0866D9]">
                    <span>(Select All)</span>
                </label>

                <template x-for="opt in filteredPopoverValues" :key="opt">
                    <label class="dbl-pop-item">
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
        <!-- Bulk Import Excel / Paste Modal -->
        <div x-show="importModalOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
             style="display:none;">
            <div @click.outside="importModalOpen = false" class="w-full max-w-2xl rounded-2xl bg-white border-2 border-[#1565C0] shadow-2xl overflow-hidden">
                <div class="px-5 py-3.5 bg-gradient-to-r from-[#0052B4] to-[#0866D9] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5 font-extrabold text-sm">
                        <i class="fa-solid fa-file-import"></i>
                        <span>Import Department Billing Ledger Data</span>
                    </div>
                    <button type="button" @click="importModalOpen = false" class="text-white/90 hover:text-white text-lg font-bold bg-transparent border-none cursor-pointer">&times;</button>
                </div>

                <form method="POST" action="{{ route('department-billing-ledger.bulk-import.store') }}" enctype="multipart/form-data" class="p-5 space-y-4">
                    @csrf
                    <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-xs text-blue-950 flex flex-wrap items-center justify-between gap-2">
                        <span>Upload an Excel/CSV file (<strong>.xlsx, .csv, .txt</strong>) or paste rows copied from Excel below.</span>
                        <a href="{{ route('department-billing-ledger.sample-excel') }}" class="font-extrabold text-[#0866D9] underline">
                            <i class="fa-solid fa-download"></i> Download Sample Excel
                        </a>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Option 1: Upload Excel / CSV File</label>
                        <input type="file" name="excel_file" accept=".xlsx,.csv,.txt,.tsv" class="w-full text-xs font-semibold border border-[#9DC0EC] rounded-lg p-2 bg-slate-50">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-[#0B2863] mb-1">Option 2: Paste Directly from Excel (Tab-Separated Columns)</label>
                        <textarea name="paste_text" rows="5"
                                  placeholder="Years &#9; Cost Center &#9; Department &#9; Head of Account &#9; Head Description &#9; Organization &#9; Quarter &#9; Description &#9; Qty &#9; Rate &#9; Vendor Name &#9; Tax %"
                                  class="w-full rounded-lg border border-[#9DC0EC] p-2.5 text-xs font-semibold text-slate-800 focus:border-[#0866D9] outline-none"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-200">
                        <button type="button" @click="importModalOpen = false" class="dbl-btn-reset" style="cursor:pointer;">Cancel</button>
                        <button type="submit" class="dbl-btn-search">
                            <i class="fa-solid fa-upload text-xs"></i>
                            <span>Import Ledger Rows</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function departmentBillingLedger(config) {
            return {
                distinctOptions: config.distinctOptions || {},
                activeColFilters: config.activeColFilters || {},
                sortBy: config.sortBy || '',
                sortDir: config.sortDir || 'asc',
                editingUid: null,
                selectedTokens: [],
                importModalOpen: false,

                get allVisibleTokens() {
                    return Array.from(document.querySelectorAll('input[data-visible-token]'))
                        .map(el => el.getAttribute('data-visible-token'))
                        .filter(Boolean);
                },

                get allVisibleSelected() {
                    const visible = this.allVisibleTokens;
                    return visible.length > 0 && visible.every(t => this.selectedTokens.includes(t));
                },

                toggleSelectAllVisible(checked) {
                    const visible = this.allVisibleTokens;
                    if (checked) {
                        this.selectedTokens = Array.from(new Set([...this.selectedTokens, ...visible]));
                    } else {
                        this.selectedTokens = this.selectedTokens.filter(t => !visible.includes(t));
                    }
                },

                toggleSelectAllButton() {
                    this.toggleSelectAllVisible(!this.allVisibleSelected);
                },

                submitBulkDelete() {
                    if (this.selectedTokens.length === 0) return;
                    const count = this.selectedTokens.length;
                    const submitForm = () => document.getElementById('ledger-bulk-delete-form').submit();
                    window.openConfirmDeleteModal('Are you sure you want to delete ' + count + ' selected billing ledger record(s)?', submitForm);
                },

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

                get filteredPopoverValues() {
                    const q = (this.filterPopover.search || '').toLowerCase().trim();
                    if (!q) return this.filterPopover.allValues;
                    return this.filterPopover.allValues.filter(v => String(v).toLowerCase().includes(q));
                },

                get allPopoverSelected() {
                    const visible = this.filteredPopoverValues;
                    return visible.length > 0 && visible.every(v => this.filterPopover.selected.includes(v));
                },

                toggleColumnSort(field) {
                    if (this.sortBy === field) {
                        this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.sortBy = field;
                        this.sortDir = 'asc';
                    }
                    this.$nextTick(() => document.getElementById('ledger-filter-form').submit());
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
                    this.filterPopover.left = Math.min(window.innerWidth - 275, Math.max(12, rect.left - 160));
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
                    this.$nextTick(() => document.getElementById('ledger-filter-form').submit());
                },

                applyColumnFilter() {
                    const field = this.filterPopover.field;
                    if (this.filterPopover.selected.length === this.filterPopover.allValues.length || this.filterPopover.selected.length === 0) {
                        delete this.activeColFilters[field];
                    } else {
                        this.activeColFilters[field] = [...this.filterPopover.selected];
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('ledger-filter-form').submit());
                },

                clearColumnFilter() {
                    const field = this.filterPopover.field;
                    delete this.activeColFilters[field];
                    if (this.sortBy === field) {
                        this.sortBy = '';
                        this.sortDir = 'asc';
                    }
                    this.filterPopover.open = false;
                    this.$nextTick(() => document.getElementById('ledger-filter-form').submit());
                }
            };
        }
    </script>
</x-app-layout>
