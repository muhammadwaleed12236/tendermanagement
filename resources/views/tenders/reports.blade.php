<x-app-layout>
    <style>
        /* =========================================================
           GLOBAL DESIGN SYSTEM — TENDER & CONTRACT MANAGEMENT
           ========================================================= */
        .tcm-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #e9f2fc 45%, #f2f7fd 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 32px 20px;
            color: #0b2863;
        }
        .tcm-container {
            max-width: 1480px;
            margin: 0 auto;
        }

        /* Header Banner */
        .tcm-header-card {
            background: linear-gradient(90deg, #f8fbff 0%, #eef5fe 65%, #e1eefc 100%);
            border: 1px solid #cbddf4;
            border-radius: 14px;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 4px 14px rgba(11, 40, 99, 0.05);
            margin-bottom: 14px;
        }
        .tcm-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .tcm-header-icon {
            width: 50px;
            height: 50px;
            border-radius: 13px;
            background: linear-gradient(135deg, #1b74ef 0%, #0b4dc2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(16, 86, 209, 0.28);
            flex-shrink: 0;
        }
        .tcm-header-title {
            font-size: 22px;
            font-weight: 800;
            color: #0b2863;
            line-height: 1.15;
            margin: 0;
            letter-spacing: -0.01em;
        }
        .tcm-header-sub {
            font-size: 13px;
            font-weight: 500;
            color: #254785;
            margin: 3px 0 0 0;
        }
        .tcm-header-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .tcm-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #bdd3f0;
            color: #0b2863;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.05);
            transition: all 0.15s ease;
        }
        .tcm-btn-outline:hover {
            background: #f0f6ff;
            border-color: #8ab4ea;
        }
        .tcm-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1d75f0 0%, #0c52c9 100%);
            border: 1px solid #0b4ab8;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(13, 82, 201, 0.28);
            transition: all 0.15s ease;
        }
        .tcm-btn-primary:hover {
            filter: brightness(1.05);
        }

        /* Section Shell & Flush Royal-Blue Tab */
        .tcm-section-card {
            background: #ffffff;
            border: 1px solid #cbddf4;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(11, 40, 99, 0.05);
            margin-bottom: 14px;
            overflow: hidden;
        }
        .tcm-section-strip {
            background: linear-gradient(90deg, #dcebfa 0%, #eff6fe 60%, #f8fbff 100%);
            border-bottom: 1px solid #d7e6f8;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            padding-right: 14px;
        }
        .tcm-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: linear-gradient(90deg, #1665dc 0%, #0d4bb3 100%);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            padding: 9px 22px 9px 16px;
            border-bottom-right-radius: 14px;
            box-shadow: 2px 2px 8px rgba(13, 75, 179, 0.22);
        }
        .tcm-section-body {
            padding: 14px;
        }

        /* 6-Column KPI Grid */
        .tcm-kpi-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1280px) {
            .tcm-kpi-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 700px) {
            .tcm-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 460px) {
            .tcm-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Status KPI Card */
        .tcm-kpi-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border-radius: 12px;
            border: 1px solid transparent;
            text-decoration: none;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            position: relative;
            overflow: hidden;
        }
        .tcm-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(11, 40, 99, 0.08);
        }
        .tcm-kpi-icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tcm-kpi-title {
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 2px;
        }
        .tcm-kpi-value {
            font-size: 24px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }
        .tcm-kpi-sub {
            font-size: 11px;
            font-weight: 600;
            margin-top: 2px;
            color: #1e3a6e;
        }

        /* Status Card Themes */
        .tcm-kpi-blue { background: linear-gradient(135deg, #eef5ff 0%, #e1edff 100%); border-color: #c5dbfc; }
        .tcm-kpi-blue .tcm-kpi-icon-circle { background: #cde0fd; color: #1258cc; }
        .tcm-kpi-blue .tcm-kpi-title, .tcm-kpi-blue .tcm-kpi-value { color: #0b3a8c; }

        .tcm-kpi-green { background: linear-gradient(135deg, #eefbf3 0%, #e1f7ea 100%); border-color: #bde7cd; }
        .tcm-kpi-green .tcm-kpi-icon-circle { background: #c5efd5; color: #12803c; }
        .tcm-kpi-green .tcm-kpi-title, .tcm-kpi-green .tcm-kpi-value { color: #0e6f33; }

        .tcm-kpi-pink {
            background: linear-gradient(135deg, #fff1f5 0%, #ffe6ee 100%);
            border-color: #f8bfd2;
            padding-left: 0;
        }
        .tcm-kpi-pink-badge {
            width: 56px;
            align-self: stretch;
            background: linear-gradient(135deg, #f43f79 0%, #db2763 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            border-top-right-radius: 26px;
            border-bottom-right-radius: 26px;
            flex-shrink: 0;
            margin: -12px 0;
            padding: 12px 0;
        }
        .tcm-kpi-pink .tcm-kpi-title, .tcm-kpi-pink .tcm-kpi-value { color: #cc144e; }

        .tcm-kpi-red { background: linear-gradient(135deg, #fff2f2 0%, #fee7e7 100%); border-color: #f9c6c6; }
        .tcm-kpi-red .tcm-kpi-icon-circle { background: #fbd0d0; color: #dc2626; }
        .tcm-kpi-red .tcm-kpi-title, .tcm-kpi-red .tcm-kpi-value { color: #c81e1e; }

        .tcm-kpi-indigo { background: linear-gradient(135deg, #f2f4ff 0%, #e7ebff 100%); border-color: #c8d0fa; }
        .tcm-kpi-indigo .tcm-kpi-icon-circle { background: #d4dcfe; color: #364fc7; }
        .tcm-kpi-indigo .tcm-kpi-title, .tcm-kpi-indigo .tcm-kpi-value { color: #1d399c; }

        .tcm-kpi-rose { background: linear-gradient(135deg, #fff3f3 0%, #fde8e8 100%); border-color: #f7c7c7; }
        .tcm-kpi-rose .tcm-kpi-icon-circle { background: #fad3d3; color: #e02424; }
        .tcm-kpi-rose .tcm-kpi-title, .tcm-kpi-rose .tcm-kpi-value { color: #c81e1e; }

        /* Financial KPI Card */
        .tcm-fin-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border-radius: 12px;
            border: 1px solid #d0e1f8;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.03);
        }
        .tcm-fin-blue { background: linear-gradient(135deg, #f4f8ff 0%, #e7f0ff 100%); border-color: #c6dbf9; }
        .tcm-fin-green { background: linear-gradient(135deg, #f2fbf5 0%, #e4f7eb 100%); border-color: #c1e9cf; }
        .tcm-fin-icon-wrap {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tcm-fin-blue .tcm-fin-icon-wrap { color: #1261dc; }
        .tcm-fin-green .tcm-fin-icon-wrap { color: #129140; }
        .tcm-fin-label {
            font-size: 12px;
            font-weight: 700;
            line-height: 1.2;
        }
        .tcm-fin-blue .tcm-fin-label { color: #1049ad; }
        .tcm-fin-green .tcm-fin-label { color: #0e7535; }
        .tcm-fin-amount {
            font-size: 17px;
            font-weight: 800;
            color: #0b2863;
            line-height: 1.2;
            margin-top: 2px;
            white-space: nowrap;
        }
        .tcm-fin-sub {
            font-size: 11px;
            font-weight: 600;
            color: #2c4c88;
            margin-top: 2px;
        }

        /* 6-Control Filter Bar */
        .tcm-filter-bar {
            display: grid;
            grid-template-columns: 1.7fr 1.15fr 0.9fr 1.25fr auto auto;
            gap: 10px;
            align-items: center;
            margin-bottom: 14px;
        }
        @media (max-width: 1180px) {
            .tcm-filter-bar {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 640px) {
            .tcm-filter-bar {
                grid-template-columns: 1fr;
            }
        }
        .tcm-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #c5daf4;
            border-radius: 10px;
            height: 42px;
            padding: 0 12px;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.04);
        }
        .tcm-input-wrap svg {
            color: #16489e;
            flex-shrink: 0;
            margin-right: 8px;
        }
        .tcm-input {
            width: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            color: #0b2863;
            padding: 0;
        }
        .tcm-input::placeholder {
            color: #5b79b0;
            font-weight: 500;
        }
        .tcm-date-pair {
            display: flex;
            align-items: center;
            gap: 4px;
            width: 100%;
        }
        .tcm-date-pair input[type="date"] {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
            font-weight: 600;
            color: #0b2863;
            padding: 0;
        }
        .tcm-btn-search {
            height: 42px;
            padding: 0 20px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1d75f0 0%, #0c52c9 100%);
            border: 1px solid #0b4ab8;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.25);
        }
        .tcm-btn-reset {
            height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #bdd3f0;
            color: #0b2863;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.04);
        }

        /* Register Header Tabs */
        .tcm-register-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
        }
        .tcm-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            border: 1px solid #bdd3f0;
            background: #ffffff;
            color: #0b2863;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .tcm-tab-btn.active {
            background: linear-gradient(180deg, #1d75f0 0%, #0c52c9 100%);
            border-color: #0b4ab8;
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(13, 82, 201, 0.25);
        }
        .tcm-tab-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #bdd3f0;
            background: #ffffff;
            color: #0b2863;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* Data Table */
        .tcm-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .tcm-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1240px;
        }
        .tcm-table thead th {
            background: linear-gradient(180deg, #1664dc 0%, #0b47ad 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            padding: 11px 8px;
            border-right: 1px solid rgba(255, 255, 255, 0.16);
            white-space: nowrap;
        }
        .tcm-table thead th:last-child {
            border-right: none;
        }
        .tcm-table tbody tr {
            background: #ffffff;
            border-bottom: 1px solid #e1ecfa;
            transition: background 0.15s ease;
        }
        .tcm-table tbody tr:hover {
            background: #f5f9ff;
        }
        .tcm-table tbody td {
            padding: 12px 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0b2863;
            text-align: center;
            vertical-align: middle;
            border-right: 1px solid #edf3fc;
        }
        .tcm-table tbody td:last-child {
            border-right: none;
        }
        .tcm-td-left {
            text-align: left !important;
        }
        .tcm-cell-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #0b2863;
            line-height: 1.3;
        }

        /* Procedure Pills */
        .tcm-proc-pill {
            display: inline-block;
            margin-top: 5px;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .tcm-proc-1e {
            background: #dbeafe;
            border: 1px solid #93c5fd;
            color: #1e40af;
        }
        .tcm-proc-2e {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            color: #92400e;
        }

        /* Status & Value Badges */
        .tcm-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 4px;
            white-space: nowrap;
        }
        .tcm-pill-green { background: #dcfce7; border: 1px solid #86efac; color: #15803d; }
        .tcm-pill-blue { background: #dbeafe; border: 1px solid #93c5fd; color: #1d4ed8; }
        .tcm-pill-amber { background: #fef3c7; border: 1px solid #fcd34d; color: #b45309; }
        .tcm-pill-red { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; }
        .tcm-pill-gray { background: #f1f5f9; border: 1px solid #cbd5e1; color: #475569; }

        /* 2x2 Documents Grid & Pending Box */
        .tcm-docs-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(98px, 1fr));
            gap: 5px;
        }
        .tcm-doc-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 7px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
            transition: filter 0.15s ease;
        }
        .tcm-doc-btn:hover {
            filter: brightness(0.96);
        }
        .tcm-doc-bid { background: #eff6ff; border-color: #93c5fd; color: #1d4ed8; }
        .tcm-doc-loi { background: #fff7ed; border-color: #fdba74; color: #c2410c; }
        .tcm-doc-perf { background: #f0fdf4; border-color: #86efac; color: #15803d; }
        .tcm-doc-award { background: #fdf2f8; border-color: #f9a8d4; color: #be185d; }
        .tcm-doc-disabled {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
            cursor: default;
        }
        .tcm-doc-pending-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 11px;
            border-radius: 8px;
            background: #f8fbff;
            border: 1px solid #d5e4f8;
            color: #0b2863;
            font-size: 11px;
            font-weight: 600;
            text-align: left;
            line-height: 1.25;
            max-width: 210px;
        }

        /* Action Icon Buttons */
        .tcm-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .tcm-act-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #bdd3f0;
            background: #eff6ff;
            color: #1659cc;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .tcm-act-btn:hover {
            background: #dbeafe;
        }
        .tcm-act-edit {
            border-radius: 7px;
        }
        .tcm-act-del {
            border-radius: 7px;
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }
        .tcm-act-del:hover {
            background: #fee2e2;
        }

        /* Table Footer & Pagination */
        .tcm-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: #ffffff;
            border-top: 1px solid #e1ecfa;
            font-size: 12.5px;
            font-weight: 700;
            color: #0b2863;
        }

        /* Bottom Status Flow & Actions Bar */
        .tcm-bottom-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 2px;
        }
        .tcm-flow-card {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #f3f8ff 0%, #eaf2fe 100%);
            border: 1px solid #cbddf4;
            border-radius: 12px;
            padding: 9px 16px;
            box-shadow: 0 3px 10px rgba(11, 40, 99, 0.04);
        }
        .tcm-flow-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 800;
            color: #0b2863;
        }
        .tcm-flow-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .tcm-bottom-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        @media print {
            .tcm-no-print { display: none !important; }
            .tcm-page { background: #ffffff !important; padding: 0 !important; }
        }
    </style>

    @php
        $activeTab = request('record_type', 'all');
        $activeCardFilter = request('card_filter', '');
    @endphp

    <div class="tcm-page">
        <div class="tcm-container">

            {{-- 1. TOP HEADER BANNER --}}
            <div class="tcm-header-card">
                <div class="tcm-header-left">
                    <div class="tcm-header-icon">
                        {{-- Filled Document + Checkmark Badge Icon --}}
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h7.1a6.5 6.5 0 0 1-.87-2H7a1 1 0 1 1 0-2h5.08a6.5 6.5 0 0 1 .4-1.5H7a1 1 0 1 1 0-2h6.52A6.5 6.5 0 0 1 18 11.5V8l-5-6H6zm7 1.5L16.5 7H13V3.5z"/>
                            <path d="M18 13a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zm2.03 3.47-2.25 2.5a.75.75 0 0 1-1.1.02l-1.15-1.15a.75.75 0 1 1 1.06-1.06l.6.6 1.72-1.91a.75.75 0 1 1 1.12 1z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="tcm-header-title">{{ __('Tender & Contract Management') }}</h1>
                        <p class="tcm-header-sub">Manage interested tenders, awards, securities, contracts, invoices and payment status</p>
                    </div>
                </div>

                <div class="tcm-header-actions tcm-no-print">
                    <a href="{{ route('tenders.index') }}" class="tcm-btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M10.7 19.3a1 1 0 0 1-1.4 0l-6-6a1 1 0 0 1 0-1.4l6-6a1 1 0 1 1 1.4 1.4L6.42 11.5H20a1 1 0 1 1 0 2H6.42l4.28 4.2a1 1 0 0 1 0 1.6z"/>
                        </svg>
                        <span>Tender Register</span>
                    </a>
                    <a href="{{ route('tenders.reports.export', request()->query()) }}" class="tcm-btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 3a1 1 0 0 1 1 1v8.59l2.3-2.3a1 1 0 1 1 1.4 1.42l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.42L11 12.59V4a1 1 0 0 1 1-1zm-7 14a1 1 0 0 1 1 1v1h12v-1a1 1 0 1 1 2 0v2a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1z"/>
                        </svg>
                        <span>Export Report</span>
                    </a>
                    @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('tenders.create', ['from' => 'reports']) }}" class="tcm-btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/>
                            </svg>
                            <span>Add Contract</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- 2. TENDER & WORKFLOW STATUS (6 KPI CARDS) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-section-tab">
                        {{-- Filled City/Office Building Icon --}}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 21h18v-2h-2V5a1 1 0 0 0-1-1h-5V2a1 1 0 0 0-1-1H6a1 1 0 0 0-1 1v17H3v2zm4-16h4v2H7V5zm0 4h4v2H7V9zm0 4h4v2H7v-2zm6-6h4v2h-4V7zm0 4h4v2h-4v-2zm0 4h4v2h-4v-2z"/>
                        </svg>
                        <span>Tender &amp; Workflow Status</span>
                    </div>
                </div>
                <div class="tcm-section-body">
                    <div class="tcm-kpi-grid">
                        {{-- Total Tenders --}}
                        <a href="{{ route('tenders.reports') }}" class="tcm-kpi-card tcm-kpi-blue">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.8H8V12zm0 4h8v1.8H8V16z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Total Tenders</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($totalCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">All Listed Tenders</div>
                            </div>
                        </a>

                        {{-- Pending Tender --}}
                        <a href="{{ route('tenders.reports', ['card_filter' => 'pending']) }}" class="tcm-kpi-card tcm-kpi-green">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6 2h12v3a6 6 0 0 1-2.4 4.8L13.5 12l2.1 2.2A6 6 0 0 1 18 19v3H6v-3a6 6 0 0 1 2.4-4.8L10.5 12 8.4 9.8A6 6 0 0 1 6 5V2zm2 2v1a4 4 0 0 0 1.6 3.2L12 10l2.4-1.8A4 4 0 0 0 16 5V4H8zm4 10-2.4 1.8A4 4 0 0 0 8 19v1h8v-1a4 4 0 0 0-1.6-3.2L12 14z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Pending Tender</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($pendingCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Action Pending</div>
                            </div>
                        </a>

                        {{-- Awarded Tender --}}
                        <a href="{{ route('tenders.reports', ['card_filter' => 'won']) }}" class="tcm-kpi-card tcm-kpi-pink">
                            <div class="tcm-kpi-pink-badge">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19 4h-2V3a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v1H5a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9A5.01 5.01 0 0 0 11 14.9V18H8a1 1 0 0 0-1 1v2h10v-2a1 1 0 0 0-1-1h-3v-3.1a5.01 5.01 0 0 0 3-3A5 5 0 0 0 20 7V5a1 1 0 0 0-1-1zM6 7V6h1v3.8A3 3 0 0 1 6 7zm12 0a3 3 0 0 1-1 2.8V6h1v1z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Awarded Tender</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($wonCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Won Contract</div>
                            </div>
                        </a>

                        {{-- Not Awarded --}}
                        <a href="{{ route('tenders.reports', ['card_filter' => 'lost']) }}" class="tcm-kpi-card tcm-kpi-red">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.24 12.83a1 1 0 1 1-1.41 1.41L12 13.41l-2.83 2.83a1 1 0 1 1-1.41-1.41L10.59 12 7.76 9.17a1 1 0 1 1 1.41-1.41L12 10.59l2.83-2.83a1 1 0 1 1 1.41 1.41L13.41 12l2.83 2.83z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Not Awarded</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($lostCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Unsuccessful Bid</div>
                            </div>
                        </a>

                        {{-- Pending Award Docs --}}
                        <a href="{{ route('tenders.reports', ['card_filter' => 'pending_docs']) }}" class="tcm-kpi-card tcm-kpi-indigo">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm-1.2 13.2-3.3-3.3 1.4-1.4 1.9 1.9 4.3-4.3 1.4 1.4-5.7 5.7z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Pending Award Docs</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($pendingDocsCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">LOI / LOA Processing</div>
                            </div>
                        </a>

                        {{-- Cancelled Tender --}}
                        <a href="{{ route('tenders.reports', ['card_filter' => 'cancelled']) }}" class="tcm-kpi-card tcm-kpi-rose">
                            <div class="tcm-kpi-icon-circle">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-6 10a6 6 0 0 1 9.35-4.97L7.03 15.35A5.97 5.97 0 0 1 6 12zm6 6a5.97 5.97 0 0 1-3.35-1.03l8.32-8.32A6 6 0 0 1 12 18z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-kpi-title">Cancelled Tender</div>
                                <div class="tcm-kpi-value">{{ str_pad((string) ($cancelledCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-kpi-sub">Closed / Dropped</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 3. BIDDING & SECURITY FINANCIALS (6 KPI CARDS) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-section-tab">
                        {{-- Filled Coins Stack Icon --}}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 3C7.58 3 4 4.57 4 6.5S7.58 10 12 10s8-1.57 8-3.5S16.42 3 12 3z"/>
                            <path d="M4 9.5v3C4 14.43 7.58 16 12 16s8-1.57 8-3.5v-3c-1.72 1.24-4.66 2-8 2s-6.28-.76-8-2z"/>
                            <path d="M4 15.5v3C4 20.43 7.58 22 12 22s8-1.57 8-3.5v-3c-1.72 1.24-4.66 2-8 2s-6.28-.76-8-2z"/>
                        </svg>
                        <span>Bidding &amp; Security Financials</span>
                    </div>
                </div>
                <div class="tcm-section-body">
                    <div class="tcm-kpi-grid">
                        {{-- Awarded Value --}}
                        <div class="tcm-fin-card tcm-fin-blue">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                    <ellipse cx="9" cy="6" rx="5.5" ry="2.5"/>
                                    <path d="M3.5 9v3c0 1.38 2.46 2.5 5.5 2.5s5.5-1.12 5.5-2.5V9c-1.18.88-3.22 1.4-5.5 1.4S4.68 9.88 3.5 9z"/>
                                    <path d="M3.5 14.5v3c0 1.38 2.46 2.5 5.5 2.5s5.5-1.12 5.5-2.5v-3c-1.18.88-3.22 1.4-5.5 1.4s-4.32-.52-5.5-1.4z"/>
                                    <ellipse cx="16.5" cy="11.5" rx="4.5" ry="2"/>
                                    <path d="M12 14v3c0 1.1 2.01 2 4.5 2s4.5-.9 4.5-2v-3c-.96.7-2.63 1.1-4.5 1.1S12.96 14.7 12 14z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Awarded Value</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalWonValue ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Total Work Order</div>
                            </div>
                        </div>

                        {{-- Tender Fees --}}
                        <div class="tcm-fin-card tcm-fin-green">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6l-4-4H6zm2 5h8v2H8V7zm0 4h8v2H8v-2zm0 4h5v2H8v-2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Tender Fees</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalTenderFeesPaid ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Paid Amount</div>
                            </div>
                        </div>

                        {{-- Bid Security Paid --}}
                        <div class="tcm-fin-card tcm-fin-blue">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm-1.2 13.2-3.3-3.3 1.4-1.4 1.9 1.9 4.3-4.3 1.4 1.4-5.7 5.7z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Bid Security Paid</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalBidSecuritySubmitted ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Locked In CDRs / Bank Guarantees</div>
                            </div>
                        </div>

                        {{-- Bid Security Refunded --}}
                        <div class="tcm-fin-card tcm-fin-green">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-5.65 8H4.26A8 8 0 1 0 12 4z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Bid Security Refunded</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalBidSecurityReleased ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Returned</div>
                            </div>
                        </div>

                        {{-- Performance Security Paid --}}
                        <div class="tcm-fin-card tcm-fin-blue">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm0 5.2 1.25 2.53 2.8.41-2.02 1.97.48 2.79L12 13.58 9.49 14.9l.48-2.79-2.02-1.97 2.8-.41L12 7.2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Performance Security Paid</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalPerfSecurityPaid ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Retention &amp; Guarantees</div>
                            </div>
                        </div>

                        {{-- Performance Security Released --}}
                        <div class="tcm-fin-card tcm-fin-green">
                            <div class="tcm-fin-icon-wrap">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.7 8.3-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6a1 1 0 1 1 1.4-1.4l1.9 1.9 4.7-4.7a1 1 0 1 1 1.4 1.4z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="tcm-fin-label">Performance Security Released</div>
                                <div class="tcm-fin-amount">PKR {{ number_format((float) ($totalPerfSecurityReleased ?? 0), 0) }}</div>
                                <div class="tcm-fin-sub">Released Guarantee</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. 6-CONTROL SEARCH & FILTER BAR --}}
            <form method="GET" action="{{ route('tenders.reports') }}" class="tcm-filter-bar tcm-no-print">
                @if($activeCardFilter)
                    <input type="hidden" name="card_filter" value="{{ $activeCardFilter }}">
                @endif
                @if($activeTab !== 'all')
                    <input type="hidden" name="record_type" value="{{ $activeTab }}">
                @endif

                <div class="tcm-input-wrap">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="tcm-input" placeholder="Search by Tender No., Reference, Title or Department...">
                </div>

                <div class="tcm-input-wrap">
                    <select name="department_id" class="tcm-input">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string) request('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="tcm-input-wrap">
                    <select name="status" class="tcm-input">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="won" {{ request('status') === 'won' ? 'selected' : '' }}>Awarded</option>
                        <option value="lost" {{ request('status') === 'lost' ? 'selected' : '' }}>Not Awarded</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="tcm-input-wrap">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9z"/>
                    </svg>
                    <div class="tcm-date-pair">
                        <input type="date" name="from_date" value="{{ request('from_date') }}" title="From Date">
                        <span style="color:#5b79b0;">-</span>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" title="To Date">
                    </div>
                </div>

                <button type="submit" class="tcm-btn-search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z"/>
                    </svg>
                    <span>Search</span>
                </button>

                <a href="{{ route('tenders.reports') }}" class="tcm-btn-reset">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-5.65 8H4.26A8 8 0 1 0 12 4z"/>
                    </svg>
                    <span>Reset</span>
                </a>
            </form>

            {{-- 5. CONTRACT & TENDER REGISTER TABLE --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-section-tab">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.8H8V12zm0 4h8v1.8H8V16z"/>
                        </svg>
                        <span>Contract &amp; Tender Register</span>
                    </div>

                    <div class="tcm-register-tabs tcm-no-print">
                        <button type="button" onclick="tcmFilterTab('all', this)" class="tcm-tab-btn {{ $activeTab === 'all' ? 'active' : '' }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/>
                            </svg>
                            <span>All Records</span>
                        </button>
                        <button type="button" onclick="tcmFilterTab('tenders', this)" class="tcm-tab-btn {{ $activeTab === 'tenders' ? 'active' : '' }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/>
                            </svg>
                            <span>Tenders</span>
                        </button>
                        <button type="button" onclick="tcmFilterTab('contracts', this)" class="tcm-tab-btn {{ $activeTab === 'contracts' ? 'active' : '' }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm2 10h8v2H8v-2zm0 4h5v2H8v-2z"/>
                            </svg>
                            <span>Contracts</span>
                        </button>
                    </div>
                </div>

                <div class="tcm-table-wrap">
                    <table class="tcm-table" id="tcmRegisterTable">
                        <thead>
                            <tr>
                                <th>S. No.</th>
                                <th>Vendor Name</th>
                                <th>Department Name</th>
                                <th>Tender Description</th>
                                <th>Tender No.</th>
                                <th>Work Order /<br>Award Value</th>
                                <th>Tender Fee</th>
                                <th>Budget<br>(PKR)</th>
                                <th>Bid Security<br>(CDR / PO)</th>
                                <th>Performance<br>Security</th>
                                <th>Documents</th>
                                <th>Status<br>(Tender Status)</th>
                                <th class="tcm-no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenders as $index => $tender)
                                @php
                                    $serialNo = method_exists($tenders, 'firstItem') && $tenders->firstItem()
                                        ? $tenders->firstItem() + $index
                                        : $index + 1;

                                    $vendorName = $tender->company->name ?? $tender->vendor_name ?? '—';
                                    $deptName = $tender->department->name ?? $tender->department_name ?? '—';
                                    $proc = strtoupper((string) ($tender->bidding_procedure ?? '1E'));
                                    $is2E = str_contains($proc, '2E');

                                    $awardVal = $tender->award_value ?? $tender->contract_value ?? null;
                                    $tenderFee = $tender->tender_fee_amount ?? $tender->tender_fee ?? 0;
                                    $bidSecVal = $tender->bid_security_amount ?? 0;
                                    $bidSecStatus = strtolower((string) ($tender->bid_security_status ?? 'active'));
                                    $perfSecVal = $tender->performance_security_amount ?? 0;
                                    $perfSecStatus = strtolower((string) ($tender->performance_security_status ?? 'active'));

                                    $statusVal = strtolower((string) ($tender->status ?? 'pending'));
                                    $isContract = in_array($statusVal, ['won', 'awarded', 'completed'], true);

                                    $bidDocUrl = !empty($tender->bid_security_doc_path) ? route('tenders.download-document', ['tender' => $tender->id, 'type' => 'bid_security']) : null;
                                    $loiDocUrl = !empty($tender->loi_doc_path) ? route('tenders.download-document', ['tender' => $tender->id, 'type' => 'loi']) : null;
                                    $perfDocUrl = !empty($tender->performance_security_doc_path) ? route('tenders.download-document', ['tender' => $tender->id, 'type' => 'performance_security']) : null;
                                    $awardDocUrl = !empty($tender->award_letter_doc_path) ? route('tenders.download-document', ['tender' => $tender->id, 'type' => 'award_letter']) : null;
                                    $hasAnyDoc = $bidDocUrl || $loiDocUrl || $perfDocUrl || $awardDocUrl;
                                @endphp
                                <tr data-record-kind="{{ $isContract ? 'contract' : 'tender' }}">
                                    <td>{{ str_pad((string) $serialNo, 2, '0', STR_PAD_LEFT) }}</td>

                                    <td>{{ $vendorName }}</td>

                                    <td>{{ $deptName }}</td>

                                    <td class="tcm-td-left" style="max-width: 230px;">
                                        <div class="tcm-cell-title">{{ Str::limit($tender->title ?? '—', 75) }}</div>
                                        <span class="tcm-proc-pill {{ $is2E ? 'tcm-proc-2e' : 'tcm-proc-1e' }}">
                                            Single Stage - {{ $is2E ? '2E' : '1E' }}
                                        </span>
                                    </td>

                                    <td>{{ $tender->tender_no ?? '—' }}</td>

                                    <td>
                                        @if($awardVal && (float) $awardVal > 0)
                                            PKR<br>{{ number_format((float) $awardVal, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        @if((float) $tenderFee > 0)
                                            <div>PKR {{ number_format((float) $tenderFee, 2) }}</div>
                                            <span class="tcm-pill tcm-pill-green">Paid</span>
                                        @else
                                            <span>No Fee</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(!empty($tender->budget) && (float) $tender->budget > 0)
                                            PKR<br>{{ number_format((float) $tender->budget, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        @if((float) $bidSecVal > 0)
                                            <div>PKR {{ number_format((float) $bidSecVal, 2) }}</div>
                                            @if(in_array($bidSecStatus, ['refunded', 'released'], true))
                                                <span class="tcm-pill tcm-pill-green">Refunded</span>
                                            @else
                                                <span class="tcm-pill tcm-pill-blue">Active</span>
                                            @endif
                                        @else
                                            <span>No Fee</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if((float) $perfSecVal > 0)
                                            <div>PKR {{ number_format((float) $perfSecVal, 2) }}</div>
                                            @if($perfSecStatus === 'released')
                                                <span class="tcm-pill tcm-pill-green">Released</span>
                                            @else
                                                <span class="tcm-pill tcm-pill-blue">Active</span>
                                            @endif
                                        @else
                                            <span>No Fees</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($hasAnyDoc)
                                            <div class="tcm-docs-grid">
                                                @if($bidDocUrl)
                                                    <a href="{{ $bidDocUrl }}" target="_blank" class="tcm-doc-btn tcm-doc-bid">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/></svg>
                                                        <span>Bid Security</span>
                                                    </a>
                                                @else
                                                    <span class="tcm-doc-btn tcm-doc-disabled">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z"/></svg>
                                                        <span>Bid Security</span>
                                                    </span>
                                                @endif

                                                @if($loiDocUrl)
                                                    <a href="{{ $loiDocUrl }}" target="_blank" class="tcm-doc-btn tcm-doc-loi">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.7 8.3-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6a1 1 0 1 1 1.4-1.4l1.9 1.9 4.7-4.7a1 1 0 1 1 1.4 1.4z"/></svg>
                                                        <span>Letter of Intent</span>
                                                    </a>
                                                @else
                                                    <span class="tcm-doc-btn tcm-doc-disabled">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z"/></svg>
                                                        <span>Letter of Intent</span>
                                                    </span>
                                                @endif

                                                @if($perfDocUrl)
                                                    <a href="{{ $perfDocUrl }}" target="_blank" class="tcm-doc-btn tcm-doc-perf">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.7 8.3-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6a1 1 0 1 1 1.4-1.4l1.9 1.9 4.7-4.7a1 1 0 1 1 1.4 1.4z"/></svg>
                                                        <span>Perf. Security</span>
                                                    </a>
                                                @else
                                                    <span class="tcm-doc-btn tcm-doc-disabled">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z"/></svg>
                                                        <span>Perf. Security</span>
                                                    </span>
                                                @endif

                                                @if($awardDocUrl)
                                                    <a href="{{ $awardDocUrl }}" target="_blank" class="tcm-doc-btn tcm-doc-award">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a6 6 0 0 0-6 6c0 2.2 1.2 4.1 3 5.15V22l3-1.8 3 1.8v-8.85A5.99 5.99 0 0 0 18 8a6 6 0 0 0-6-6z"/></svg>
                                                        <span>Award Letter</span>
                                                    </a>
                                                @else
                                                    <span class="tcm-doc-btn tcm-doc-disabled">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a6 6 0 0 0-6 6c0 2.2 1.2 4.1 3 5.15V22l3-1.8 3 1.8v-8.85A5.99 5.99 0 0 0 18 8a6 6 0 0 0-6-6z"/></svg>
                                                        <span>Award Letter</span>
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <div class="tcm-doc-pending-box">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="#1b68de" style="flex-shrink:0;">
                                                    <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.8H8V12zm0 4h5v1.8H8V16z"/>
                                                </svg>
                                                <span>Documents will appear after all are completed</span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if(in_array($statusVal, ['won', 'awarded'], true))
                                            <span class="tcm-pill tcm-pill-green">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-2V3a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v1H5a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9A5.01 5.01 0 0 0 11 14.9V18H8a1 1 0 0 0-1 1v2h10v-2a1 1 0 0 0-1-1h-3v-3.1a5.01 5.01 0 0 0 3-3A5 5 0 0 0 20 7V5a1 1 0 0 0-1-1z"/></svg>
                                                <span>Awarded</span>
                                            </span>
                                        @elseif($statusVal === 'lost')
                                            <span class="tcm-pill tcm-pill-red">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.24 12.83-1.41 1.41L12 13.41l-2.83 2.83-1.41-1.41L10.59 12 7.76 9.17l1.41-1.41L12 10.59l2.83-2.83 1.41 1.41L13.41 12l2.83 2.83z"/></svg>
                                                <span>Not Awarded</span>
                                            </span>
                                        @elseif($statusVal === 'cancelled')
                                            <span class="tcm-pill tcm-pill-gray">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-6 10a6 6 0 0 1 9.35-4.97L7.03 15.35A5.97 5.97 0 0 1 6 12z"/></svg>
                                                <span>Cancelled</span>
                                            </span>
                                        @else
                                            <span class="tcm-pill tcm-pill-amber">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h12v3a6 6 0 0 1-2.4 4.8L13.5 12l2.1 2.2A6 6 0 0 1 18 19v3H6v-3a6 6 0 0 1 2.4-4.8L10.5 12 8.4 9.8A6 6 0 0 1 6 5V2z"/></svg>
                                                <span>Pending</span>
                                            </span>
                                        @endif
                                    </td>

                                    <td class="tcm-no-print">
                                        <div class="tcm-action-group">
                                            <a href="{{ route('tenders.show', $tender) }}" class="tcm-act-btn" title="View Tender Details">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5C6.5 5 2.1 8.4 1 12c1.1 3.6 5.5 7 11 7s9.9-3.4 11-7c-1.1-3.6-5.5-7-11-7zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm0-6a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
                                            </a>
                                            <a href="{{ route('tenders.bidding-prep', $tender) }}" class="tcm-act-btn tcm-act-edit" title="Edit / Bidding & Award Prep">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                            </a>
                                            @if(Auth::check() && Auth::user()->isAdmin())
                                                <form method="POST" action="{{ route('tenders.destroy', $tender) }}" onsubmit="return confirm('Delete this tender record?');" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tcm-act-btn tcm-act-del" title="Delete Record">
                                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M9 3v1H4v2h16V4h-5V3H9zM6 8v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8H6zm3 3h2v8H9v-8zm4 0h2v8h-2v-8z"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" style="padding: 36px 16px; color: #0b2863; font-weight: 700;">
                                        No tender or contract records matched your current filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="tcm-table-footer">
                    <div>
                        @if(method_exists($tenders, 'firstItem') && $tenders->total() > 0)
                            Showing {{ $tenders->firstItem() }} to {{ $tenders->lastItem() }} of {{ $tenders->total() }} entries
                        @else
                            Showing {{ count($tenders) }} entries
                        @endif
                    </div>
                    <div class="tcm-no-print">
                        @if(method_exists($tenders, 'links'))
                            {{ $tenders->withQueryString()->links() }}
                        @endif
                    </div>
                </div>
            </div>

            {{-- 6. BOTTOM STATUS FLOW & REPORT ACTIONS --}}
            <div class="tcm-bottom-bar tcm-no-print">
                <div class="tcm-flow-card">
                    <span class="tcm-flow-label">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#1665dc">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                        </svg>
                        <span>Status Flow:</span>
                    </span>

                    <span class="tcm-flow-pill tcm-pill-green">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-2V3a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v1H5a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9A5.01 5.01 0 0 0 11 14.9V18H8a1 1 0 0 0-1 1v2h10v-2a1 1 0 0 0-1-1h-3v-3.1a5.01 5.01 0 0 0 3-3A5 5 0 0 0 20 7V5a1 1 0 0 0-1-1z"/></svg>
                        <span>Awarded</span>
                    </span>

                    <span style="color:#0b2863; font-weight:800;">&rarr;</span>

                    <span class="tcm-flow-pill tcm-pill-blue">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/></svg>
                        <span>Invoice Generated</span>
                    </span>

                    <span style="color:#0b2863; font-weight:800;">&rarr;</span>

                    <span class="tcm-flow-pill tcm-pill-green">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm4.7 8.3-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6a1 1 0 1 1 1.4-1.4l1.9 1.9 4.7-4.7a1 1 0 1 1 1.4 1.4z"/></svg>
                        <span>Completed</span>
                    </span>
                </div>

                <div class="tcm-bottom-actions">
                    <button type="button" onclick="window.print()" class="tcm-btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="#1665dc">
                            <path d="M6 3h12v4H6V3zm13 6H5a3 3 0 0 0-3 3v5h4v4h12v-4h4v-5a3 3 0 0 0-3-3zm-3 10H8v-5h8v5z"/>
                        </svg>
                        <span>Print</span>
                    </button>

                    <a href="{{ route('tenders.reports.export', request()->query()) }}" class="tcm-btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="#1665dc">
                            <path d="M12 3a1 1 0 0 1 1 1v8.59l2.3-2.3a1 1 0 1 1 1.4 1.42l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.42L11 12.59V4a1 1 0 0 1 1-1zm-7 14a1 1 0 0 1 1 1v1h12v-1a1 1 0 1 1 2 0v2a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1z"/>
                        </svg>
                        <span>Download Report</span>
                    </a>

                    <a href="{{ route('tenders.reports', ['card_filter' => 'won']) }}" class="tcm-btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/>
                        </svg>
                        <span>View All Documents</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script>
        function tcmFilterTab(type, btn) {
            document.querySelectorAll('.tcm-tab-btn').forEach(function (el) {
                el.classList.remove('active');
            });
            btn.classList.add('active');

            const rows = document.querySelectorAll('#tcmRegisterTable tbody tr[data-record-kind]');
            rows.forEach(function (row) {
                const kind = row.getAttribute('data-record-kind');
                if (type === 'all') {
                    row.style.display = '';
                } else if (type === 'contracts') {
                    row.style.display = (kind === 'contract') ? '' : 'none';
                } else {
                    row.style.display = (kind === 'tender') ? '' : 'none';
                }
            });
        }
    </script>
</x-app-layout>