<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + DAILY BILLING REPORT
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .dbr-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }

        .dbr-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .dbr-page *::before,
        .dbr-page *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }

        .dbr-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .dbr-shell {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Lock PDF Master Header Banner */
        .dbr-master-banner {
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

        .dbr-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .dbr-banner-secretariat {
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
            .dbr-banner-secretariat {
                display: block;
            }
        }

        .dbr-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }

        .dbr-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #0052B4;
            font-size: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
        }

        .dbr-banner-divider {
            width: 2px;
            height: 40px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }

        .dbr-title {
            font-size: 22px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
        }

        .dbr-subtitle {
            font-size: 12.5px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }

        .dbr-header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            position: relative;
            z-index: 3;
        }

        .dbr-btn-print {
            background: linear-gradient(180deg, #0F2F6B 0%, #091D45 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.82);
            color: #ffffff;
            border-radius: 9px;
            padding: 9px 15px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 3px 9px rgba(0, 35, 85, 0.25);
        }

        .dbr-btn-excel {
            background: linear-gradient(180deg, #16A34A 0%, #15803D 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.82);
            color: #ffffff;
            border-radius: 9px;
            padding: 9px 15px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 3px 9px rgba(0, 35, 85, 0.22);
        }

        .dbr-btn-csv {
            background: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.92);
            color: #0b2863;
            border-radius: 9px;
            padding: 9px 15px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }

        /* 4 Lock PDF Wave KPI Cards */
        .dbr-kpi-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 14px;
        }

        @media (min-width: 640px) {
            .dbr-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 1200px) {
            .dbr-kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .tr-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            padding: 12px 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 2px solid #173870;
            background: #FFFFFF;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            min-height: 76px;
        }

        .tr-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 20px;
            pointer-events: none;
            z-index: 1;
        }

        .tr-kpi-blue {
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%);
            border-color: #173870;
        }
        .tr-kpi-blue .tr-kpi-icon-box { background: #173870; border-bottom: 4px solid #0b1c3b; box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35); }
        .tr-kpi-blue .tr-kpi-label { color: #173870; }

        .tr-kpi-green {
            background: linear-gradient(180deg, #FFFFFF 0%, #EDF5E9 100%);
            border-color: #315D32;
        }
        .tr-kpi-green .tr-kpi-icon-box { background: #315D32; border-bottom: 4px solid #183219; box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35); }
        .tr-kpi-green .tr-kpi-label { color: #315D32; }

        .tr-kpi-sky {
            background: linear-gradient(180deg, #FFFFFF 0%, #E0F2FE 100%);
            border-color: #0369A1;
        }
        .tr-kpi-sky .tr-kpi-icon-box { background: #0369A1; border-bottom: 4px solid #0c4a6e; box-shadow: 0 8px 18px rgba(3, 105, 161, 0.35); }
        .tr-kpi-sky .tr-kpi-label { color: #0369A1; }

        .tr-kpi-orange {
            background: linear-gradient(180deg, #FFFFFF 0%, #FFF0DF 100%);
            border-color: #B94E00;
        }
        .tr-kpi-orange .tr-kpi-icon-box { background: #B94E00; border-bottom: 4px solid #6b2b00; box-shadow: 0 8px 18px rgba(185, 78, 0, 0.35); }
        .tr-kpi-orange .tr-kpi-label { color: #B94E00; }

        .tr-kpi-icon-box {
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #FFFFFF;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .tr-kpi-card:hover .tr-kpi-icon-box {
            transform: scale(1.08) rotate(-4deg);
        }

        .tr-kpi-icon-box i {
            font-size: 22px;
            color: #FFFFFF;
        }

        .tr-kpi-content {
            position: relative;
            z-index: 2;
            min-width: 0;
            flex: 1;
            text-align: center;
        }

        .tr-kpi-label {
            font-size: 16.5px;
            font-weight: 700;
            line-height: 1.2;
        }

        .tr-kpi-val {
            font-size: 24px;
            font-weight: 900;
            color: #0B2863;
            line-height: 1.2;
            margin-top: 3px;
        }

        /* Lock PDF Curved Section Card */
        .dbr-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: visible;
        }

        .dbr-section-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            min-height: 42px;
            overflow: hidden;
        }

        .dbr-tab-left {
            display: flex;
            align-items: stretch;
            flex-shrink: 0;
        }

        .dbr-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .dbr-tab-circle {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .dbr-curved-tab-cap {
            width: 26px;
            height: 42px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .dbr-card-body {
            padding: 14px 16px;
            background: #ffffff;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .dbr-field-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #0B2863;
            margin-bottom: 4px;
        }

        .dbr-input,
        .dbr-select {
            width: 100%;
            height: 38px;
            background: #ffffff;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            padding: 0 11px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
        }

        .dbr-input:focus,
        .dbr-select:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }

        /* Lock PDF Separated Rounded Table */
        .tr-table-wrap {
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
        }

        .dbr-main-table {
            width: 100%;
            min-width: 0;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 2px 3px;
            text-align: center;
            background: #FFFFFF;
        }

        .dbr-main-table th {
            background: #E3F2FD;
            padding: 6px 3px;
            font-size: 10.5px;
            font-weight: 700;
            color: #111827;
            text-align: center;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            line-height: 1.18;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .dbr-main-table tbody tr:hover td {
            background: #F5F9FF;
        }

        .dbr-main-table td {
            background: #FFFFFF;
            padding: 6px 3px;
            font-size: 11px;
            font-weight: 500;
            color: #111827;
            text-align: center;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
            line-height: 1.24;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .tr-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 2px 3px;
            text-align: center;
            background: #FFFFFF;
            min-width: 0;
        }

        .tr-table th {
            background: #E3F2FD;
            padding: 7px 4px;
            font-size: 11px;
            font-weight: 700;
            color: #111827;
            text-align: center;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            line-height: 1.2;
            vertical-align: middle;
        }

        .tr-table tbody tr:hover td {
            background: #F5F9FF;
        }

        .tr-table td {
            background: #FFFFFF;
            padding: 6px 4px;
            font-size: 11.5px;
            font-weight: 500;
            color: #111827;
            text-align: center;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
            line-height: 1.28;
        }

        /* Circular Pastel Action Buttons & Round Truck Dispatch Toggle */
        .tr-act-btn {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 11.5px;
            flex-shrink: 0;
            transition: transform 0.12s ease, filter 0.12s ease;
        }

        .tr-act-btn:hover { transform: scale(1.07); filter: brightness(0.95); }
        .tr-act-edit { background: #FEF9C3; color: #B45309; border: 1px solid #FDE047; }
        .tr-act-print { background: #DBEAFE; color: #1D4ED8; border: 1px solid #93C5FD; }
        .tr-act-dispatch-pending {
            background: #ECFDF5;
            color: #16A34A;
            border: 1.5px solid #22C55E;
        }
        .tr-act-dispatch-done {
            background: #16A34A;
            color: #FFFFFF;
            border: 1px solid #15803D;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.28);
        }
        .tr-act-del { background: #FEE2E2; color: #DC2626; border: 1px solid #FCA5A5; }

        /* Rounded Bulk Delete Checkbox */
        .dbr-chk {
            -webkit-appearance: none;
            appearance: none;
            width: 17px;
            height: 17px;
            border-radius: 5px;
            border: 1.75px solid #93B8E8;
            background-color: #FFFFFF;
            cursor: pointer;
            display: inline-block;
            vertical-align: middle;
            transition: all 0.14s ease;
            margin: 0;
        }
        .dbr-chk:hover {
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.12);
        }
        .dbr-chk:checked {
            background-color: #0866D9;
            border-color: #0866D9;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none'%3E%3Cpath d='M3.4 8.2L6.6 11.4L12.6 4.7' stroke='%23FFFFFF' stroke-width='2.3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-position: center;
            background-repeat: no-repeat;
            background-size: 12px 12px;
        }
        .dbr-bulk-del-btn {
            height: 36px;
            padding: 0 16px;
            border-radius: 9px;
            background: linear-gradient(180deg, #EF4444 0%, #DC2626 100%);
            border: 1px solid #B91C1C;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.24);
            transition: transform 0.12s ease, filter 0.12s ease;
            white-space: nowrap;
        }
        .dbr-bulk-del-btn:hover { filter: brightness(0.95); transform: translateY(-1px); }

        /* Total Summary Strip & Pagination (Master PDF Standard) */
        .dbr-summary-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 14px;
            padding: 10px 16px;
            background: linear-gradient(90deg, #EFF6FF 0%, #E3F0FE 100%);
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
        }
        .dbr-summary-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px 14px;
        }

        .tr-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            background: #F8FBFF;
            border: 1.5px solid #E3F2FD;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
        }

        .tr-pagination-bar {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .tr-pg-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 9px;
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
        }

        .tr-pg-btn.active {
            background: #0866D9;
            border-color: #0052B4;
            color: #FFFFFF;
        }

        .tr-pg-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        /* Dedicated A4 Landscape Print Styling */
        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }
            .dbr-page {
                background: #FFFFFF !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-only-report {
                display: block !important;
            }
            .print-report-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9.5px;
            }
            .print-report-table th {
                background: #E3F2FD !important;
                border: 1px solid #475569 !important;
                padding: 5px 4px;
                font-weight: 800;
                text-align: center;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-report-table td {
                border: 1px solid #94A3B8 !important;
                padding: 4px;
                text-align: center;
            }
        }

        .dbr-filter-row-1 {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 10px;
        }
        @media (min-width: 640px) {
            .dbr-filter-row-1 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 1024px) {
            .dbr-filter-row-1 { grid-template-columns: minmax(138px, 0.9fr) minmax(138px, 0.9fr) minmax(120px, 0.85fr) minmax(130px, 0.9fr) minmax(200px, 1.45fr); }
        }
        .dbr-filter-row-2 {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 10px;
            align-items: end;
        }
        @media (min-width: 640px) {
            .dbr-filter-row-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 1024px) {
            .dbr-filter-row-2 { grid-template-columns: minmax(135px, 0.95fr) minmax(160px, 1.15fr) minmax(155px, 1.15fr) minmax(210px, 1.85fr) auto; }
        }
    </style>

    @php
        $dbrPageBillIds = $bills->pluck('id')->map(fn($id) => (int) $id)->values()->all();
        $dbrCanBulkDelete = Auth::user()?->isAdmin() || Auth::user()?->hasPermission('bills.delete');
    @endphp
    <div class="dbr-page" x-data="dbrPageApp()">
        <div class="dbr-shell no-print">
            @if (session('success'))
                <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- 1. Lock PDF Master Header Banner -->
            <div class="dbr-master-banner">
                <svg class="dbr-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="dbr-banner-secretariat" aria-hidden="true">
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

                <div class="dbr-header-left">
                    <div class="dbr-header-icon" aria-hidden="true">
                        <x-master-icon type="daily_report" />
                    </div>
                    <div class="dbr-banner-divider"></div>
                    <div>
                        <h1 class="dbr-title">Daily Billing Report</h1>
                        <p class="dbr-subtitle">Daily Invoice Generation, Billing Details &amp; Bill Dispatch Tracking</p>
                    </div>
                </div>

                <div class="dbr-header-actions">
                    <button type="button" onclick="window.print()" class="dbr-btn-print">
                        <i class="fa-solid fa-print"></i>
                        <span>Print Report</span>
                    </button>
                    <a href="{{ route('bills.daily-report.export', array_merge(request()->all(), ['format' => 'xls'])) }}" class="dbr-btn-excel">
                        <i class="fa-solid fa-file-excel"></i>
                        <span>Export Excel</span>
                    </a>
                    <a href="{{ route('bills.daily-report.export', array_merge(request()->all(), ['format' => 'csv'])) }}" class="dbr-btn-csv">
                        <i class="fa-solid fa-file-csv"></i>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            <!-- 2. 4 Lock PDF Wave KPI Summary Cards -->
            <div class="dbr-kpi-grid">
                <!-- Total Bills -->
                <div class="tr-kpi-card tr-kpi-blue">
                    <div class="tr-kpi-icon-box" aria-hidden="true"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Total Bills</div>
                        <div class="tr-kpi-val">{{ str_pad((string) ($stats['total_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                    </svg>
                </div>

                <!-- Total Bill Amount (PKR) -->
                <div class="tr-kpi-card tr-kpi-green">
                    <div class="tr-kpi-icon-box" aria-hidden="true"><i class="fa-solid fa-coins"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Total Bill Amount (PKR)</div>
                        <div class="tr-kpi-val">PKR {{ number_format($stats['total_amount'] ?? 0, 0) }}</div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>
                    </svg>
                </div>

                <!-- Dispatched Bills -->
                <div class="tr-kpi-card tr-kpi-sky">
                    <div class="tr-kpi-icon-box" aria-hidden="true"><i class="fa-solid fa-truck-fast"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Dispatched Bills</div>
                        <div class="tr-kpi-val">{{ str_pad((string) ($stats['dispatched_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.95"/>
                    </svg>
                </div>

                <!-- Pending Dispatch -->
                <div class="tr-kpi-card tr-kpi-orange">
                    <div class="tr-kpi-icon-box" aria-hidden="true"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Pending Dispatch</div>
                        <div class="tr-kpi-val">{{ str_pad((string) ($stats['pending_dispatch_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.95"/>
                    </svg>
                </div>
            </div>

            <!-- 3. Lock PDF Curved-Tab Search & Filter Card -->
            <div class="dbr-card">
                <div class="dbr-section-bar">
                    <div class="dbr-tab-left">
                        <div class="dbr-curved-tab">
                            <span class="dbr-tab-circle"><i class="fa-solid fa-filter"></i></span>
                            <span>Search &amp; Filter</span>
                        </div>
                        <svg class="dbr-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                </div>

                <div class="dbr-card-body">
                    <form method="GET" action="{{ route('bills.daily-report') }}" id="reportFilterForm" onsubmit="return validateDateRangeFilter(event)" class="space-y-3">
                        <div class="dbr-filter-row-1">
                            <div>
                                <label class="dbr-field-label" for="filter_date_from">Date From</label>
                                <input type="date" name="date_from" id="filter_date_from" value="{{ request('date_from', request('date')) }}" class="dbr-input">
                            </div>
                            <div>
                                <label class="dbr-field-label" for="filter_date_to">Date To</label>
                                <input type="date" name="date_to" id="filter_date_to" value="{{ request('date_to') }}" class="dbr-input">
                            </div>
                            <div>
                                <label class="dbr-field-label" for="filter_quarter">Quarter</label>
                                <select name="quarter" id="filter_quarter" class="dbr-select">
                                    <option value="">All Quarters</option>
                                    @foreach($quarters as $qtr)
                                        <option value="{{ $qtr }}" {{ request('quarter') == $qtr ? 'selected' : '' }}>{{ $qtr }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dbr-field-label" for="filter_cost_center">Cost Centre</label>
                                <select name="cost_center" id="filter_cost_center" class="dbr-select">
                                    <option value="">All Cost Centres</option>
                                    @foreach(($costCentres ?? []) as $cc)
                                        <option value="{{ $cc }}" {{ request('cost_center') == $cc ? 'selected' : '' }}>{{ $cc }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dbr-field-label" for="filter_department">Department Name</label>
                                <select name="department_id" id="filter_department" class="dbr-select">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }} {{ $dept->code ? "({$dept->code})" : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="dbr-filter-row-2">
                            <div>
                                <label class="dbr-field-label" for="filter_head_code">Head of Account</label>
                                <select name="head_code" id="filter_head_code" class="dbr-select">
                                    <option value="">All Account Heads</option>
                                    @foreach(($headCodes ?? []) as $hc)
                                        <option value="{{ $hc }}" {{ request('head_code') == $hc ? 'selected' : '' }}>{{ $hc }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dbr-field-label" for="filter_head_description">Head Description</label>
                                <select name="head_description" id="filter_head_description" class="dbr-select">
                                    <option value="">All Head Descriptions</option>
                                    @foreach(($headDescriptions ?? []) as $hd)
                                        <option value="{{ $hd }}" {{ request('head_description') == $hd ? 'selected' : '' }}>{{ $hd }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dbr-field-label" for="filter_vendor">Vendor</label>
                                <select name="company_id" id="filter_vendor" class="dbr-select">
                                    <option value="">All Vendors</option>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}" {{ request('company_id') == $comp->id ? 'selected' : '' }}>
                                            {{ $comp->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="dbr-field-label" for="filter_search_kw">Search</label>
                                <div class="relative">
                                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                    <input type="text" id="filter_search_kw" name="search" value="{{ request('search') }}"
                                           placeholder="Search by Bill No., Vendor Name, Cost Centre, Head of Account, Description..."
                                           style="padding-left: 34px;" class="dbr-input">
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="submit"
                                        style="height:38px;padding:0 18px;border-radius:9px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);border:1px solid #0052B4;color:#FFFFFF;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:7px;cursor:pointer;">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <span>Search</span>
                                </button>
                                <a href="{{ route('bills.daily-report') }}"
                                   style="height:38px;padding:0 16px;border-radius:9px;background:#EFF5FD;border:1.5px solid #C7D9F2;color:#0B2863;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                                    <i class="fa-solid fa-rotate-left"></i>
                                    <span>Reset</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 4. Report Table Card -->
            <div class="bg-white border-2 border-[#1565C0] rounded-2xl p-3 shadow-md space-y-3">
                <div class="tr-table-wrap" style="overflow-x:hidden;">
                    <table id="dbrMainTable" class="dbr-main-table">
                        <thead>
                            <tr>
                                @if($dbrCanBulkDelete)
                                    <th x-show="selectionMode" style="display:none;width:30px;">
                                        <input type="checkbox"
                                               class="dbr-chk"
                                               title="Select All Bills"
                                               :checked="allRowsSelected"
                                               @change="toggleAllRows($event.target.checked)">
                                    </th>
                                @endif
                                <th style="width:36px;">Sr.<br>No.</th>
                                <th style="width:52px;">Quarter</th>
                                <th style="width:72px;">Bill Create<br>Date</th>
                                <th style="width:66px;">Bill No.</th>
                                <th style="width:92px;">Vendor<br>Name</th>
                                <th style="width:68px;">Cost<br>Centre</th>
                                <th style="width:96px;">Department<br>Name</th>
                                <th style="width:64px;">Head of<br>Account</th>
                                <th style="width:102px;">Head<br>Description</th>
                                <th style="width:50px;">GST/<br>SST</th>
                                <th style="width:74px;">Bill<br>Amount</th>
                                <th style="width:74px;">Bill Dispatch<br>Date</th>
                                <th style="width:124px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $startIdx = $bills->firstItem() ? ($bills->firstItem() - 1) : 0;
                            @endphp
                            @forelse($bills as $idx => $bill)
                                @php
                                    $amount = (float) ($bill->net_amount ?: $bill->gross_amount);
                                    $srNum = $startIdx + $idx + 1;
                                    $isDispatched = !empty($bill->dispatch_date);
                                    $isPolDbr = !empty($bill->pol_table_type) || app(\App\Services\CompanyTemplateResolver::class)->isAlMehranGasoline($bill->company);
                                    $editDbrUrl = $isPolDbr ? route('bills.create-pol', ['edit' => $bill->id]) : route('bills.create', ['edit' => $bill->id]);
                                    $billReviewPayload = [
                                        'bill_number' => $bill->bill_number,
                                        'create_date' => $bill->formatted_create_date,
                                        'quarter' => $bill->quarter_display,
                                        'vendor_name' => $bill->vendor_name_display,
                                        'ntn' => $bill->ntn_number ?: ($bill->company?->ntn ?: '-'),
                                        'strn' => $bill->strn_number ?: ($bill->company?->gst ?: '-'),
                                        'cost_center' => $bill->cost_center_code_display,
                                        'department_name' => $bill->department_name_display,
                                        'head_code' => $bill->head_code_display,
                                        'head_description' => $bill->head_description_display,
                                        'head_subject' => $bill->head_of_account ?: ($bill->milestone_description ?: '-'),
                                        'gross_amount' => number_format((float) round((float) $bill->gross_amount, 0, PHP_ROUND_HALF_UP), 0),
                                        'gst_display' => $bill->gst_display,
                                        'gst_amount' => number_format((float) round((float) $bill->gst_amount, 0, PHP_ROUND_HALF_UP), 0),
                                        'net_amount' => number_format((float) round($amount, 0, PHP_ROUND_HALF_UP), 0),
                                        'dispatch_date' => $isDispatched ? $bill->dispatch_date->format('d-m-Y') : 'Pending',
                                        'remarks' => $bill->remarks ?: '-',
                                        'edit_url' => $editDbrUrl,
                                        'print_url' => route('bills.invoice-design', $bill),
                                        'items' => $bill->items->map(function ($it) {
                                            return [
                                                'description' => $it->item_name ?: ($it->lubricant_text ?: '-'),
                                                'qty' => (string) ($it->qty_label ?: $it->quantity),
                                                'unit' => $it->unit ?: 'Nos',
                                                'rate' => number_format((float) $it->unit_price, 2),
                                                'total' => number_format((float) round((float) $it->total_price, 0, PHP_ROUND_HALF_UP), 0),
                                            ];
                                        })->values()->all(),
                                    ];
                                @endphp
                                <tr>
                                    @if($dbrCanBulkDelete)
                                        <td x-show="selectionMode" style="display:none;">
                                            <input type="checkbox"
                                                   class="dbr-chk"
                                                   value="{{ $bill->id }}"
                                                   :checked="selectedIds.includes({{ (int) $bill->id }})"
                                                   @change="toggleRow({{ (int) $bill->id }}, $event.target.checked)">
                                        </td>
                                    @endif
                                    <td class="font-semibold text-slate-700">{{ str_pad((string) $srNum, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="whitespace-nowrap">{{ $bill->quarter_display }}</td>
                                    <td class="whitespace-nowrap">{{ $bill->formatted_create_date }}</td>
                                    <td>
                                        <button type="button"
                                                onclick='Alpine.$data(this.closest(".dbr-page")).openReviewModal(@json($billReviewPayload))'
                                                class="font-extrabold text-[#0866D9] underline hover:text-[#0B2863] bg-transparent border-0 p-0 cursor-pointer break-all">
                                            {{ $bill->bill_number }}
                                        </button>
                                    </td>
                                    <td>{{ $bill->vendor_name_display }}</td>
                                    <td class="font-semibold">{{ $bill->cost_center_code_display }}</td>
                                    <td>{{ $bill->department_name_display }}</td>
                                    <td class="font-semibold">{{ $bill->head_code_display }}</td>
                                    <td>{{ $bill->head_description_display }}</td>
                                    <td>{{ $bill->gst_display }}</td>
                                    <td class="whitespace-nowrap font-extrabold text-[#0B2863]" style="font-weight:800 !important;color:#0B2863 !important;font-size:11px;">PKR {{ number_format($amount, 0) }}</td>
                                    <td class="whitespace-nowrap">
                                        @if($isDispatched)
                                            <span class="font-bold text-emerald-700">{{ $bill->formatted_dispatch_date }}</span>
                                        @else
                                            <span class="text-slate-400 font-bold">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <div class="inline-flex items-center justify-center gap-1">
                                            <a href="{{ $editDbrUrl }}" class="tr-act-btn tr-act-edit" title="Edit Bill">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <a href="{{ route('bills.invoice-design', $bill) }}" class="tr-act-btn tr-act-print" title="Open Print Preview Studio">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                            <button type="button"
                                                    @click="openDispatchModal({
                                                        id: {{ $bill->id }},
                                                        bill_number: @js($bill->bill_number),
                                                        create_date: @js($bill->invoice_date ? $bill->invoice_date->format('Y-m-d') : ''),
                                                        dispatch_date: @js($bill->dispatch_date ? $bill->dispatch_date->format('Y-m-d') : ''),
                                                        remarks: @js($bill->remarks ?? ''),
                                                        quarter: @js($bill->quarter_display),
                                                        head_code: @js($bill->head_code_display),
                                                        head_description: @js($bill->head_description_display)
                                                    })"
                                                    class="tr-act-btn {{ $isDispatched ? 'tr-act-dispatch-done' : 'tr-act-dispatch-pending' }}"
                                                    title="{{ $isDispatched ? 'Dispatched (Click to Edit)' : 'Mark as Dispatched' }}">
                                                <i class="fa-solid fa-truck-fast"></i>
                                            </button>
                                            @if($dbrCanBulkDelete)
                                                <form id="del-dbr-bill-{{ $bill->id }}" action="{{ route('bills.destroy', $bill) }}" method="POST" style="display:inline;margin:0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                                                    <button type="button"
                                                            class="tr-act-btn tr-act-del"
                                                            title="Delete Bill"
                                                            onclick="const f=document.getElementById('del-dbr-bill-{{ $bill->id }}'); window.openConfirmDeleteModal('Are you sure you want to delete Bill #{{ addslashes($bill->bill_number) }}?', ()=>f.submit());">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td :colspan="selectionMode ? 14 : 13" colspan="13" class="py-10 text-center text-slate-500 font-semibold">
                                        No billing records match the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Filtered Full Total Strip (Spec 3.6) -->
                <div class="dbr-summary-strip">
                    <div class="dbr-summary-left">
                        <span class="text-sm font-extrabold text-[#0B2863]">
                            Total Billing Amount ({{ str_pad((string) ($stats['total_count'] ?? 0), 2, '0', STR_PAD_LEFT) }} Bills):
                        </span>
                        <span style="padding:5px 16px;border-radius:9px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);color:#FFFFFF;font-size:14px;font-weight:800;box-shadow:0 2px 6px rgba(8,102,217,0.25);">
                            PKR {{ number_format($stats['total_amount'] ?? 0, 0) }}
                        </span>
                        <span style="padding:5px 12px;border-radius:9px;background:#FFFFFF;border:1.5px solid #A7F3D0;color:#15803D;font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fa-solid fa-square-check text-emerald-600"></i>
                            <span>Dispatched ({{ str_pad((string) ($stats['dispatched_count'] ?? 0), 2, '0', STR_PAD_LEFT) }})</span>
                        </span>
                        <span style="padding:5px 12px;border-radius:9px;background:#FFFFFF;border:1.5px solid #FDE68A;color:#B45309;font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fa-solid fa-hourglass-half text-amber-600"></i>
                            <span>Pending Dispatch ({{ str_pad((string) ($stats['pending_dispatch_count'] ?? 0), 2, '0', STR_PAD_LEFT) }})</span>
                        </span>
                    </div>

                    @if($dbrCanBulkDelete && count($dbrPageBillIds) > 0)
                        <div class="flex items-center gap-2 ml-auto">
                            <form id="dbr-bulk-delete-form" action="{{ route('bills.bulk-destroy') }}" method="POST" style="margin:0;">
                                @csrf
                                <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                                <template x-for="bid in selectedIds" :key="bid">
                                    <input type="hidden" name="bill_ids[]" :value="bid">
                                </template>
                                <button type="button"
                                        id="dbrBulkDeleteBtn"
                                        @click="handleBulkDeleteClick()"
                                        class="dbr-bulk-del-btn">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span x-text="selectionMode && selectedIds.length > 0 ? ('Delete (' + selectedIds.length + ')') : 'Bulk Delete'">Bulk Delete</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- Lock PDF Pagination Footer (Exact Tender Register Match) -->
                <x-erp-pagination :paginator="$bills" label="entries" />
            </div>
        </div>

        <!-- Print-Only Full Filtered Table (All Pages in A4 Landscape - Spec 3.1) -->
        <div class="hidden print-only-report">
            <div style="display:flex;justify-content:space-between;align-items:flex-end;border-bottom:2px solid #0B2863;padding-bottom:8px;margin-bottom:10px;">
                <div>
                    <h1 style="margin:0;font-size:18px;font-weight:900;color:#0B2863;">Daily Billing Report</h1>
                    <p style="margin:2px 0 0;font-size:11px;color:#475569;">Complete Filtered Billing &amp; Dispatch Ledger</p>
                </div>
                <div style="text-align:right;font-size:10.5px;">
                    <div><strong>Total Bills:</strong> {{ $stats['total_count'] }} | <strong>Total Amount:</strong> PKR {{ number_format($stats['total_amount'], 0) }}</div>
                    <div><strong>Printed:</strong> {{ now()->format('d-M-Y H:i') }} ({{ Auth::user()->name }})</div>
                </div>
            </div>
            <table class="print-report-table">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Quarter</th>
                        <th>Create Date</th>
                        <th>Bill No.</th>
                        <th>Vendor Name</th>
                        <th>Cost Centre</th>
                        <th>Department Name</th>
                        <th>Head</th>
                        <th>Head Description</th>
                        <th>GST/SST</th>
                        <th>Bill Amount</th>
                        <th>Dispatch Date</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allBills as $pIdx => $pBill)
                        @php $pAmt = (float) ($pBill->net_amount ?: $pBill->gross_amount); @endphp
                        <tr>
                            <td>{{ str_pad((string) ($pIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $pBill->quarter_display }}</td>
                            <td>{{ $pBill->formatted_create_date }}</td>
                            <td>{{ $pBill->bill_number }}</td>
                            <td>{{ $pBill->vendor_name_display }}</td>
                            <td>{{ $pBill->cost_center_code_display }}</td>
                            <td>{{ $pBill->department_name_display }}</td>
                            <td>{{ $pBill->head_code_display }}</td>
                            <td>{{ $pBill->head_description_display }}</td>
                            <td>{{ $pBill->gst_display }}</td>
                            <td>PKR {{ number_format($pAmt, 0) }}</td>
                            <td>{{ $pBill->dispatch_date ? $pBill->formatted_dispatch_date : '-' }}</td>
                            <td>{{ $pBill->remarks ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="10" style="text-align:right;">Total Billing Amount ({{ $stats['total_count'] }} Bills):</th>
                        <th>PKR {{ number_format($stats['total_amount'], 0) }}</th>
                        <th colspan="2">{{ $stats['dispatched_count'] }} Dispatched / {{ $stats['pending_dispatch_count'] }} Pending</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Quick Update Dispatch Modal (Lock PDF Styled) -->
        <div x-show="editModalOpen"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs no-print"
             @keydown.escape.window="editModalOpen = false">
            <div class="bg-white rounded-2xl shadow-2xl border-2 border-[#1565C0] max-w-lg w-full overflow-hidden" @click.away="editModalOpen = false">
                <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;">
                    <div class="flex items-center gap-2 font-bold text-sm">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span>Confirm / Update Dispatch — Bill #<span x-text="modalBillNo"></span></span>
                    </div>
                    <button type="button" @click="editModalOpen = false" style="width:28px;height:28px;border-radius:7px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);color:#FFFFFF;font-size:16px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">&times;</button>
                </div>

                <form :action="'/bills/' + modalBillId + '/quick-update-dispatch'" method="POST" class="p-5 space-y-3.5">
                    @csrf
                    <div>
                        <label class="dbr-field-label">Bill Dispatch Date</label>
                        <input type="date" name="dispatch_date" x-model="modalDispatchDate"
                               max="{{ date('Y-m-d') }}" class="dbr-input">
                        <p class="text-[10.5px] text-slate-500 mt-1">Select dispatch date up to today (past dates allowed). Leave blank to mark pending.</p>
                    </div>
                    <div>
                        <label class="dbr-field-label">Remarks / Delivery Method</label>
                        <input type="text" name="remarks" x-model="modalRemarks" placeholder="e.g. Rider By Hand, Courier, Urgent" class="dbr-input">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="dbr-field-label">Quarter</label>
                            <select name="quarter" x-model="modalQuarter" class="dbr-select">
                                <option value="1st Qtr">1st Qtr</option>
                                <option value="2nd Qtr">2nd Qtr</option>
                                <option value="3rd Qtr">3rd Qtr</option>
                                <option value="4th Qtr">4th Qtr</option>
                            </select>
                        </div>
                        <div>
                            <label class="dbr-field-label">Head of Account</label>
                            <input type="text" name="head_code" x-model="modalHeadCode" class="dbr-input">
                        </div>
                    </div>
                    <div>
                        <label class="dbr-field-label">Head Description</label>
                        <input type="text" name="head_description" x-model="modalHeadDesc" class="dbr-input">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="editModalOpen = false"
                                style="height:36px;padding:0 16px;border-radius:8px;background:#EFF5FD;border:1.5px solid #C7D9F2;color:#0B2863;font-size:12.5px;font-weight:700;cursor:pointer;">
                            Cancel
                        </button>
                        <button type="submit"
                                style="height:36px;padding:0 18px;border-radius:8px;background:linear-gradient(180deg,#16A34A 0%,#15803D 100%);border:1px solid #166534;color:#FFFFFF;font-size:12.5px;font-weight:700;cursor:pointer;">
                            <i class="fa-solid fa-check mr-1"></i> Confirm Dispatch
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Clean ERP Bill Review Modal (Replaces Legacy bills/show Window on Bill No. Click) -->
        <div x-show="reviewModalOpen" x-cloak
             style="display:none;z-index:9990;padding:20px;overflow-y:auto;"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center"
             @click.self="reviewModalOpen = false">
            <div style="width:100%;max-width:1020px;margin:auto;background:#FFFFFF;border-radius:16px;border:2px solid #1565C0;box-shadow:0 24px 48px rgba(11,40,99,0.28);display:flex;flex-direction:column;overflow:hidden;">
                <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);padding:13px 20px;color:#FFFFFF;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
                    <div class="flex items-center gap-2.5">
                        <span style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.2);display:inline-flex;align-items:center;justify-content:center;font-size:15px;"><i class="fa-solid fa-file-invoice"></i></span>
                        <div>
                            <div style="font-size:16px;font-weight:800;line-height:1.2;">Bill Review — #<span x-text="reviewBill?.bill_number || ''"></span></div>
                            <div style="font-size:11.5px;color:#DCEEFF;font-weight:600;" x-text="(reviewBill?.vendor_name || '') + ' • ' + (reviewBill?.department_name || '')"></div>
                        </div>
                    </div>
                    <button type="button" @click="reviewModalOpen = false"
                            style="width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.45);background:rgba(255,255,255,0.18);color:#FFFFFF;font-size:17px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;">&times;</button>
                </div>

                <div style="padding:16px 20px;background:#F8FBFF;display:flex;flex-direction:column;gap:12px;">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;background:#FFFFFF;border:1.5px solid #BBD6F2;border-radius:12px;padding:12px 14px;font-size:12.5px;">
                        <div><span class="text-slate-500 font-semibold block text-[11px]">Bill Create Date</span><strong class="text-[#0B2863]" x-text="reviewBill?.create_date || '-'"></strong></div>
                        <div><span class="text-slate-500 font-semibold block text-[11px]">Quarter / Cost Centre</span><strong class="text-[#0B2863]" x-text="(reviewBill?.quarter || '-') + ' • ' + (reviewBill?.cost_center || '-')"></strong></div>
                        <div><span class="text-slate-500 font-semibold block text-[11px]">Account Head</span><strong class="text-[#0B2863]" x-text="(reviewBill?.head_code || '-') + ' — ' + (reviewBill?.head_description || '-')"></strong></div>
                        <div><span class="text-slate-500 font-semibold block text-[11px]">Dispatch / Remarks</span><strong class="text-[#0B2863]" x-text="(reviewBill?.dispatch_date || 'Pending') + ' • ' + (reviewBill?.remarks || '-')"></strong></div>
                    </div>

                    <div style="background:#FFFFFF;border:1.5px solid #BBD6F2;border-radius:12px;padding:10px 14px;font-size:12px;">
                        <span class="text-slate-500 font-bold text-[11px] uppercase tracking-wide">Subject / Milestone</span>
                        <div class="font-semibold text-slate-900 mt-0.5" x-text="reviewBill?.head_subject || '-'"></div>
                    </div>

                    <div class="tr-table-wrap" style="overflow-x:hidden;">
                        <table class="tr-table" style="font-size:12px;min-width:0;width:100%;table-layout:fixed;">
                            <thead>
                                <tr>
                                    <th style="width:58px;">Sr. No.</th>
                                    <th style="text-align:left !important;">Item Description</th>
                                    <th style="width:96px;">Qty / Unit</th>
                                    <th style="width:112px;">Rate (PKR)</th>
                                    <th style="width:120px;">Amount (PKR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(it, i) in (reviewBill?.items || [])" :key="i">
                                    <tr>
                                        <td class="font-bold text-slate-600" x-text="String(i + 1).padStart(2, '0')"></td>
                                        <td style="text-align:left !important;white-space:pre-line;word-break:break-word;overflow-wrap:anywhere;font-weight:600;color:#0F172A;" x-text="it.description"></td>
                                        <td style="word-break:break-word;" x-text="it.qty + ' ' + (it.unit || '')"></td>
                                        <td x-text="it.rate"></td>
                                        <td class="font-bold text-[#0B2863]" x-text="it.total"></td>
                                    </tr>
                                </template>
                                <tr x-show="!(reviewBill?.items || []).length">
                                    <td colspan="5" class="py-4 text-slate-400">No line items recorded for this bill.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;background:#FFFFFF;border:1.5px solid #93C5FD;border-radius:12px;padding:12px 16px;text-align:center;">
                        <div>
                            <div class="text-[11px] font-bold text-slate-500">Subtotal (Excl. Tax)</div>
                            <div class="text-sm font-extrabold text-slate-800" x-text="'PKR ' + (reviewBill?.gross_amount || '0.00')"></div>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-slate-500">Tax (<span x-text="reviewBill?.gst_display || '-'"></span>)</div>
                            <div class="text-sm font-extrabold text-amber-700" x-text="'PKR ' + (reviewBill?.gst_amount || '0.00')"></div>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-[#0866D9]">Net Payable</div>
                            <div class="text-base font-black text-[#0B2863]" x-text="'PKR ' + (reviewBill?.net_amount || '0')"></div>
                        </div>
                    </div>
                </div>

                <div style="padding:12px 20px;background:#FFFFFF;border-top:1.5px solid #BBD6F2;display:flex;align-items:center;justify-content:flex-end;gap:10px;flex-shrink:0;">
                    <a :href="reviewBill?.edit_url || '#'"
                       style="height:36px;padding:0 16px;border-radius:8px;background:#EFF6FF;border:1.5px solid #93C5FD;color:#0052B4;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                        <i class="fa-solid fa-pen"></i><span>Edit Bill</span>
                    </a>
                    <a :href="reviewBill?.print_url || '#'"
                       style="height:36px;padding:0 18px;border-radius:8px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);border:1px solid #0052B4;color:#FFFFFF;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                        <i class="fa-solid fa-print"></i><span>Open Print Studio</span>
                    </a>
                    <button type="button" @click="reviewModalOpen = false"
                            style="height:36px;padding:0 16px;border-radius:8px;background:#F1F5F9;border:1px solid #CBD5E1;color:#334155;font-size:12.5px;font-weight:700;cursor:pointer;">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function dbrPageApp() {
            const allPageIds = @json($dbrPageBillIds);
            return {
                editModalOpen: false,
                modalBillId: null,
                modalBillNo: '',
                modalCreateDate: '',
                modalDispatchDate: '',
                modalRemarks: '',
                modalQuarter: '1st Qtr',
                modalHeadCode: '',
                modalHeadDesc: '',
                reviewModalOpen: false,
                reviewBill: null,
                selectionMode: false,
                selectedIds: [],
                get allRowsSelected() {
                    return allPageIds.length > 0 && allPageIds.every(id => this.selectedIds.includes(id));
                },
                toggleRow(id, checked) {
                    const numId = Number(id);
                    if (checked) {
                        if (!this.selectedIds.includes(numId)) this.selectedIds = [...this.selectedIds, numId];
                    } else {
                        this.selectedIds = this.selectedIds.filter(x => x !== numId);
                    }
                },
                toggleAllRows(checked) {
                    this.selectedIds = checked ? [...allPageIds] : [];
                },
                handleBulkDeleteClick() {
                    if (!this.selectionMode) {
                        this.selectionMode = true;
                        this.selectedIds = [];
                        return;
                    }
                    if (this.selectedIds.length === 0) {
                        this.selectionMode = false;
                        return;
                    }
                    const count = this.selectedIds.length;
                    const form = document.getElementById('dbr-bulk-delete-form');
                    if (window.openConfirmDeleteModal && form) {
                        window.openConfirmDeleteModal(
                            'Are you sure you want to delete ' + count + ' selected bill(s)?',
                            () => form.submit()
                        );
                    }
                },
                openDispatchModal(bill) {
                    this.modalBillId = bill.id;
                    this.modalBillNo = bill.bill_number;
                    this.modalCreateDate = bill.create_date || '';
                    this.modalDispatchDate = bill.dispatch_date || '{{ date('Y-m-d') }}';
                    this.modalRemarks = bill.remarks || '';
                    this.modalQuarter = bill.quarter || '1st Qtr';
                    this.modalHeadCode = bill.head_code || '';
                    this.modalHeadDesc = bill.head_description || '';
                    this.editModalOpen = true;
                },
                openReviewModal(billPayload) {
                    this.reviewBill = billPayload;
                    this.reviewModalOpen = true;
                }
            };
        }

        function validateDateRangeFilter(e) {
            const f = document.getElementById('filter_date_from')?.value;
            const t = document.getElementById('filter_date_to')?.value;
            if (f && t && f > t) {
                e.preventDefault();
                window.erpPopup.warning('Date From cannot be later than Date To.');
                return false;
            }
            return true;
        }
    </script>
</x-app-layout>
