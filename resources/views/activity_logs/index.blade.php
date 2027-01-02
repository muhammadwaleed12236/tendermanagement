<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .act-shell,
        .act-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .act-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }

        .act-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
            overflow-x: clip;
        }
        .act-container { max-width: 1420px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }
        .act-breadcrumb { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 700; color: #475569; }
        .act-breadcrumb a { color: #0052B4; text-decoration: none; }
        .act-breadcrumb a:hover { text-decoration: underline; }

        /* Lock PDF Master Header Banner */
        .act-banner {
            width: 100%; min-height: 92px; padding: 16px 22px; border-radius: 14px; border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16); position: relative; overflow: hidden;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;
        }
        .act-banner-wave { position: absolute; right: 0; top: 0; bottom: 0; width: 520px; max-width: 65%; pointer-events: none; z-index: 1; }
        .act-banner-left { display: flex; align-items: center; position: relative; z-index: 3; min-width: 0; flex: 1 1 320px; }
        .act-banner-icon {
            width: 48px; height: 48px; border-radius: 11px; background: #FFFFFF; border: 1.5px solid #DBEAFE; color: #0052B4;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 22px;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }
        .act-banner-divider { width: 2px; height: 44px; background: rgba(255,255,255,0.65); margin: 0 15px; flex-shrink: 0; }
        .act-title { margin: 0; font-size: 22px; font-weight: 700; color: #FFFFFF; line-height: 28px; }
        .act-subtitle { margin: 2px 0 0; font-size: 13px; color: #E3F2FD; }
        .act-banner-actions { display: flex; align-items: center; gap: 9px; position: relative; z-index: 3; flex-wrap: wrap; }

        .act-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 36px; padding: 0 14px;
            border-radius: 9px; font-size: 12.5px; font-weight: 700; text-decoration: none; cursor: pointer;
            border: 1.5px solid transparent; transition: all 0.14s ease; white-space: nowrap;
        }
        .act-btn-white { background: #FFFFFF; border-color: #BFDBFE; color: #0B2863; box-shadow: 0 2px 6px rgba(15,23,42,0.10); }
        .act-btn-white:hover { background: #EFF6FF; color: #0052B4; }
        .act-btn-navy { background: #0F294A; border-color: #0B2863; color: #FFFFFF; }
        .act-btn-navy:hover { background: #0B2863; }
        .act-btn-primary { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); border-color: #0052B4; color: #FFFFFF; }
        .act-btn-primary:hover { filter: brightness(1.06); }

        /* 4 Lock PDF Wave KPI Cards */
        .act-stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        @media (max-width: 1180px) { .act-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .act-stats-grid { grid-template-columns: 1fr; } }

        .act-wave-kpi {
            position: relative; overflow: hidden; background: linear-gradient(180deg, #FFFFFF 0%, #EAF3FF 100%); border: 2px solid #93C5FD; border-radius: 20px;
            padding: 15px 14px 22px; display: flex; align-items: center; justify-content: flex-start; gap: 11px; min-height: 100px;
            box-shadow: 0 4px 12px rgba(15, 41, 74, 0.06);
        }
        .act-wave-kpi.kpi-blue   { background: linear-gradient(180deg, #FFFFFF 0%, #EAF3FF 100%); border-color: #60A5FA; --kw-icon: #1D4ED8; --kw-icon-bot: #07255E; --kw-icon-shadow: rgba(29, 78, 216, 0.35); --kw-w1: #DBEAFE; --kw-w2: #BFDBFE; }
        .act-wave-kpi.kpi-green  { background: linear-gradient(180deg, #FFFFFF 0%, #E9FBF0 100%); border-color: #4ADE80; --kw-icon: #16A34A; --kw-icon-bot: #064E3B; --kw-icon-shadow: rgba(22, 163, 74, 0.35); --kw-w1: #DCFCE7; --kw-w2: #BBF7D0; }
        .act-wave-kpi.kpi-amber  { background: linear-gradient(180deg, #FFFFFF 0%, #FFF7ED 100%); border-color: #FB923C; --kw-icon: #EA580C; --kw-icon-bot: #9A3412; --kw-icon-shadow: rgba(234, 88, 12, 0.35); --kw-w1: #FFEDD5; --kw-w2: #FED7AA; }
        .act-wave-kpi.kpi-purple { background: linear-gradient(180deg, #FFFFFF 0%, #F4ECFF 100%); border-color: #A855F7; --kw-icon: #7C3AED; --kw-icon-bot: #4C1D95; --kw-icon-shadow: rgba(124, 58, 237, 0.35); --kw-w1: #EDE9FE; --kw-w2: #DDD6FE; }

        .act-wave-body { position: relative; z-index: 2; min-width: 0; flex: 1; text-align: center; }
        .act-stat-label { font-size: 13.5px; font-weight: 700; color: #0B2863; line-height: 1.25; }
        .act-stat-val { font-size: 22px; font-weight: 800; color: #0B2863; line-height: 27px; margin-top: 2px; font-variant-numeric: tabular-nums; }
        .act-stat-sub { font-size: 11px; font-weight: 600; color: #475569; margin-top: 2px; }
        .act-wave-ico {
            order: -1;
            position: relative; z-index: 2; width: 46px; height: 46px; border-radius: 14px; background: var(--kw-icon); color: #FFFFFF;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid var(--kw-icon-bot, #07255E);
            display: inline-flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0;
            box-shadow: 0 8px 18px var(--kw-icon-shadow, rgba(29, 78, 216, 0.35));
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .act-wave-kpi:hover .act-wave-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .act-wave-svg { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; height: 26px; pointer-events: none; z-index: 1; }

        /* Lock PDF Curved-Tab Section Card */
        .act-lock-card {
            border: 2px solid #1565C0; border-radius: 14px; background: #FFFFFF; overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11); display: flex; flex-direction: column;
        }
        .act-lock-strip {
            display: flex; flex-wrap: wrap; align-items: stretch; justify-content: space-between; gap: 10px;
            background: #F5F8FE; border-bottom: 2px solid #1565C0; min-height: 48px; padding-right: 16px;
        }
        .act-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .act-section-tab {
            display: inline-flex; align-items: center; gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF; font-size: 14px; font-weight: 700; padding: 7px 14px; min-width: 245px; white-space: nowrap;
        }
        .act-tab-ico {
            width: 32px; height: 32px; border-radius: 50%; background: #FFFFFF; color: #0866D9;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 15px;
        }
        .act-curved-cap { width: 34px; min-height: 48px; flex-shrink: 0; display: block; margin-left: -1px; }
        .act-strip-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding: 6px 0; }

        .act-filter-row {
            padding: 12px 14px; background: #F8FBFF; border-bottom: 1.5px solid #D5E5F7;
            display: flex; flex-wrap: wrap; align-items: flex-end; gap: 7px; width: 100%;
        }
        .act-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
        .act-field-search { flex: 1 1 180px; min-width: 155px; }
        .act-field-grow { flex: 0 1 118px; min-width: 98px; }
        .act-field-date { flex: 0 0 122px; min-width: 116px; }
        .act-field-label { font-size: 11.5px; font-weight: 800; color: #0B2863; }
        .act-search-wrap { position: relative; width: 100%; }
        .act-search-input, .act-select, .act-date-input {
            width: 100%; height: 36px; padding: 0 8px; background: #FFFFFF; border: 1.5px solid #9DC0EC; border-radius: 8px;
            font-size: 12px; font-weight: 600; color: #0B2863; outline: none;
        }
        .act-search-input { width: 100%; padding-left: 31px; }
        .act-select {
            padding-right: 24px !important; -webkit-appearance: none !important; appearance: none !important;
            background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 7px center !important;
        }
        .act-search-input:focus, .act-select:focus, .act-date-input:focus { border-color: #1565C0; box-shadow: 0 0 0 3px rgba(21,101,192,0.14); }

        /* Lock PDF Rounded Separated Center Table */
        .act-table-wrap { padding: 14px 16px; }
        .act-table-outer { border: 1.5px solid #B6D4F6; border-radius: 12px; padding: 6px; background: #FFFFFF; overflow-x: auto; }
        .act-table { width: 100%; border-collapse: separate; border-spacing: 3px; font-size: 12.5px; }
        .act-table th {
            background: #D6E7FA; color: #0B2863; font-weight: 700; font-size: 12px; text-align: center;
            padding: 9px 8px; border-radius: 7px; border: 1px solid #BBD6F2; vertical-align: middle; white-space: nowrap;
        }
        .act-table td {
            background: #FFFFFF; color: #111827; font-weight: 500; text-align: center;
            padding: 9px 8px; border: 1px solid #E3F2FD; border-radius: 6px; vertical-align: middle;
        }
        .act-table tbody tr:hover td { background: #F5F9FF; }

        .act-avatar {
            width: 32px; height: 32px; border-radius: 50%; background: #0052B4; color: #FFFFFF;
            font-size: 11.5px; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .act-pill {
            display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 700; white-space: nowrap; border: 1px solid transparent;
        }
        .act-pill-green  { background: #DCFCE7; color: #15803D; border-color: #86EFAC; }
        .act-pill-amber  { background: #FEF3C7; color: #B45309; border-color: #FCD34D; }
        .act-pill-rose   { background: #FEE2E2; color: #B91C1C; border-color: #FCA5A5; }
        .act-pill-blue   { background: #DBEAFE; color: #1D4ED8; border-color: #93C5FD; }
        .act-pill-indigo { background: #EDE9FE; color: #6D28D9; border-color: #C4B5FD; }
        .act-pill-slate  { background: #F1F5F9; color: #334155; border-color: #CBD5E1; }
        .act-pill-navy   { background: #F4F8FF; color: #0B2863; border-color: #B6D4F6; }

        .act-circle-info {
            width: 30px; height: 30px; border-radius: 50%; border: none; background: #DBEAFE; color: #1D4ED8;
            display: inline-flex; align-items: center; justify-content: center; font-size: 13.5px; cursor: pointer;
        }
        .act-circle-info:hover { transform: scale(1.07); filter: brightness(0.95); }

        /* Modal */
        .act-modal-backdrop {
            position: fixed; inset: 0; z-index: 60; background: rgba(11, 40, 99, 0.56); backdrop-filter: blur(2px);
            display: flex; align-items: center; justify-content: center; padding: 16px;
        }
        .act-modal-backdrop.hidden {
            display: none !important;
        }
        .act-modal-card {
            width: 100%; max-width: 680px; background: #FFFFFF; border: 2px solid #1565C0; border-radius: 16px;
            overflow: hidden; box-shadow: 0 24px 48px rgba(11, 40, 99, 0.28);
        }
        .act-modal-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; padding: 14px 20px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .act-modal-body { padding: 18px 20px; display: flex; flex-direction: column; gap: 13px; max-height: 74vh; overflow-y: auto; }
        .act-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        @media (max-width: 560px) { .act-meta-grid { grid-template-columns: 1fr; } }
        .act-meta-box { background: #F8FBFF; border: 1.5px solid #D5E5F7; border-radius: 9px; padding: 10px 12px; }
        .act-meta-label { font-size: 11px; font-weight: 800; color: #475569; margin-bottom: 3px; }
        .act-meta-value { font-size: 13px; font-weight: 700; color: #0B2863; }

        @media print {
            @page { size: A4 landscape; margin: 10mm; }
            .print\:hidden, nav, header { display: none !important; }
            .act-shell { background: #FFFFFF !important; padding: 0 !important; }
            .act-lock-card { border: 1px solid #334155 !important; box-shadow: none !important; }
        }
    </style>

    <div class="act-shell">
        <div class="act-container">

            <div class="act-breadcrumb print:hidden">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <span>Master Data Management</span>
                <span>/</span>
                <span style="color: #0B2863;">Users Activity Logs</span>
            </div>

            <!-- Lock PDF Master Header Banner -->
            <div class="act-banner print:hidden">
                <svg class="act-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="act-banner-left">
                    <div class="act-banner-icon" aria-hidden="true"><x-master-icon type="activity_logs" /></div>
                    <div class="act-banner-divider" aria-hidden="true"></div>
                    <div style="min-width:0;">
                        <h1 class="act-title">Activity Log &amp; Audit Trail</h1>
                        <p class="act-subtitle">Complete System Audit Trail Including User Activity, Data Changes, Financial Transactions, Bank &amp; Vault Activities, And Security Logs.</p>
                    </div>
                </div>

                <div class="act-banner-actions">
                    <button type="button" onclick="window.print()" class="act-btn act-btn-white">
                        <i class="fa-solid fa-print" style="color:#0052B4;"></i><span>Print Audit Sheet</span>
                    </button>
                    @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('users.view'))
                        <a href="{{ route('users.index') }}" class="act-btn act-btn-navy">
                            <i class="fa-solid fa-users"></i><span>Users &amp; Permissions</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Printable Header -->
            <div class="hidden print:block mb-4 border-b-2 border-[#0B2863] pb-3">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;">
                    <div>
                        <h1 style="font-size:16px;font-weight:800;color:#0B2863;margin:0;">System Activity &amp; Audit Log Report</h1>
                        <p style="font-size:11px;color:#475569;margin:4px 0 0;">Tender Management System &mdash; Printed By: {{ auth()->user()->name }}</p>
                    </div>
                    <div style="text-align:right;font-size:10.5px;color:#475569;">
                        <div>Generated: {{ now('Asia/Karachi')->format('d M, Y h:i A') }}</div>
                        <div>Filtered Records: {{ $logs->total() }} (Showing {{ $logs->count() }} on sheet)</div>
                    </div>
                </div>
            </div>

            <!-- 4 Lock PDF Wave KPI Cards -->
            <div class="act-stats-grid print:hidden">
                <div class="act-wave-kpi kpi-blue">
                    <div class="act-wave-body">
                        <div class="act-stat-label">Total Actions Logged</div>
                        <div class="act-stat-val">{{ number_format($totalCount) }}</div>
                        <div class="act-stat-sub">Complete Historical Audit Log</div>
                    </div>
                    <div class="act-wave-ico"><i class="fa-solid fa-clipboard-check"></i></div>
                    <svg class="act-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="act-wave-kpi kpi-green">
                    <div class="act-wave-body">
                        <div class="act-stat-label" style="color:#15803D;">Today's Activities</div>
                        <div class="act-stat-val" style="color:#15803D;">{{ str_pad((string) $todayCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="act-stat-sub">{{ now('Asia/Karachi')->format('d M, Y') }}</div>
                    </div>
                    <div class="act-wave-ico"><i class="fa-solid fa-clock"></i></div>
                    <svg class="act-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                <div class="act-wave-kpi kpi-amber">
                    <div class="act-wave-body">
                        <div class="act-stat-label" style="color:#C2410C;">Active Operators</div>
                        <div class="act-stat-val" style="color:#C2410C;">{{ str_pad((string) $uniqueUsersCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="act-stat-sub">Distinct Accounts Recorded</div>
                    </div>
                    <div class="act-wave-ico"><i class="fa-solid fa-user-check"></i></div>
                    <svg class="act-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>

                @php
                    $topModuleName = is_object($topModule) ? ($topModule->module ?? 'System') : ($topModule ?: 'System');
                    $topModuleEvents = is_object($topModule) ? (int) ($topModule->count ?? ($topModule->total ?? 0)) : (int) ($topModuleCount ?? 0);
                @endphp
                <div class="act-wave-kpi kpi-purple">
                    <div class="act-wave-body">
                        <div class="act-stat-label" style="color:#6D28D9;">Primary Work Area</div>
                        <div class="act-stat-val" style="font-size:18px;color:#6D28D9;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ ucfirst(str_replace('_', ' ', (string) $topModuleName)) }}</div>
                        <div class="act-stat-sub">{{ $topModuleEvents > 0 ? number_format($topModuleEvents) . ' recorded events' : 'Most active module' }}</div>
                    </div>
                    <div class="act-wave-ico"><i class="fa-solid fa-chart-simple"></i></div>
                    <svg class="act-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                </div>
            </div>

            <!-- Lock PDF Curved-Tab Audit Trail Feed -->
            <div class="act-lock-card">
                <div class="act-lock-strip print:hidden">
                    <div class="act-tab-group">
                        <div class="act-section-tab">
                            <span class="act-tab-ico"><i class="fa-solid fa-list-check"></i></span>
                            <span>Audit Trail Feed</span>
                        </div>
                        <svg class="act-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="act-strip-right">
                        <span style="font-size:12.5px;font-weight:700;color:#475569;">
                            Showing <strong style="color:#0B2863;">{{ number_format($logs->total()) }}</strong> matching {{ Str::plural('event', $logs->total()) }}
                        </span>
                    </div>
                </div>

                <!-- Filters -->
                <form action="{{ route('activity-logs.index') }}" method="GET" class="act-filter-row print:hidden">
                    <div class="act-field act-field-search">
                        <label for="act-search" class="act-field-label">Search</label>
                        <div class="act-search-wrap">
                            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#64748B;font-size:12px;pointer-events:none;"></i>
                            <input id="act-search" type="text" name="search" value="{{ request('search') }}" placeholder="Description, user, or IP..." class="act-search-input">
                        </div>
                    </div>

                    <div class="act-field act-field-grow">
                        <label for="act-user" class="act-field-label">User</label>
                        <select id="act-user" name="user_id" class="act-select">
                            <option value="">All Users</option>
                            @foreach($usersList as $u)
                                <option value="{{ $u->id }}" {{ (string) request('user_id') === (string) $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="act-field act-field-grow">
                        <label for="act-module" class="act-field-label">Module</label>
                        <select id="act-module" name="module" class="act-select">
                            <option value="">All Modules</option>
                            @foreach($modulesList as $mod)
                                <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $mod)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="act-field act-field-grow">
                        <label for="act-action" class="act-field-label">Action</label>
                        <select id="act-action" name="action" class="act-select">
                            <option value="">All Actions</option>
                            @foreach($actionsList as $act)
                                <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $act)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="act-field act-field-grow">
                        <label for="act-category" class="act-field-label">Category</label>
                        <select id="act-category" name="category" class="act-select">
                            <option value="">All Categories</option>
                            @foreach(['Security', 'Data Entry', 'Finance', 'View'] as $catOpt)
                                <option value="{{ $catOpt }}" {{ request('category') === $catOpt ? 'selected' : '' }}>{{ $catOpt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="act-field act-field-date">
                        <label for="act-date-from" class="act-field-label">Date From</label>
                        <input id="act-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="act-date-input">
                    </div>

                    <div class="act-field act-field-date">
                        <label for="act-date-to" class="act-field-label">Date To</label>
                        <input id="act-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="act-date-input">
                    </div>

                    <button type="submit" class="act-btn act-btn-primary">
                        <i class="fa-solid fa-filter"></i><span>Filter</span>
                    </button>

                    @if(request()->hasAny(['search', 'user_id', 'module', 'action', 'category', 'date_from', 'date_to']))
                        <a href="{{ route('activity-logs.index') }}" class="act-btn act-btn-white" style="color:#DC2626;border-color:#FCA5A5;">
                            <i class="fa-solid fa-rotate-left"></i><span>Reset</span>
                        </a>
                    @endif
                </form>

                <!-- Table -->
                <div class="act-table-wrap">
                    <div class="act-table-outer">
                        <table class="act-table">
                            <thead>
                                <tr>
                                    <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                    <th style="width:130px;">Timestamp</th>
                                    <th style="width:190px;">User / Actor</th>
                                    <th style="width:105px;">Action</th>
                                    <th style="width:125px;">Module</th>
                                    <th style="width:120px;">Category</th>
                                    <th>Detailed Description</th>
                                    <th style="width:155px;">IP &amp; Device</th>
                                    <th style="width:68px;" class="print:hidden">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $index => $log)
                                    @php
                                        $rowNum = $logs->total() - (($logs->currentPage() - 1) * $logs->perPage()) - $index;
                                        $cleanDescription = html_entity_decode(strip_tags((string) $log->description), ENT_QUOTES, 'UTF-8');
                                        $actorName = $log->user_name ?: ($log->user?->name ?? 'System');
                                        $initials = collect(explode(' ', trim($actorName)))
                                            ->filter()
                                            ->map(fn ($word) => strtoupper(mb_substr($word, 0, 1)))
                                            ->take(2)
                                            ->implode('') ?: 'SY';

                                        $actionLower = strtolower((string) $log->action);
                                        $actionPillClass = match ($actionLower) {
                                            'create', 'created', 'store', 'import', 'imported' => 'act-pill-green',
                                            'update', 'updated', 'edit', 'status_change', 'status_changed' => 'act-pill-amber',
                                            'delete', 'deleted', 'destroy', 'purge' => 'act-pill-rose',
                                            'login', 'logout', 'view', 'viewed' => 'act-pill-blue',
                                            'transfer', 'export', 'print', 'download' => 'act-pill-indigo',
                                            default => 'act-pill-navy',
                                        };

                                        $modLower = strtolower((string) $log->module);
                                        if (in_array($actionLower, ['login', 'logout', 'failed_login', 'purge'], true) || in_array($modLower, ['auth', 'users', 'security'], true)) {
                                            $catLabel = 'Security';
                                            $catIcon = 'fa-shield-halved';
                                            $catCls = 'act-pill-navy';
                                        } elseif (in_array($actionLower, ['view', 'viewed', 'export', 'print', 'download'], true)) {
                                            $catLabel = 'View';
                                            $catIcon = 'fa-eye';
                                            $catCls = 'act-pill-blue';
                                        } elseif (in_array($actionLower, ['transfer', 'deposit', 'withdraw'], true) || str_contains($modLower, 'bank') || str_contains($modLower, 'finance') || str_contains($modLower, 'cheque')) {
                                            $catLabel = 'Finance';
                                            $catIcon = 'fa-building-columns';
                                            $catCls = 'act-pill-indigo';
                                        } else {
                                            $catLabel = 'Data Entry';
                                            $catIcon = 'fa-file-lines';
                                            $catCls = 'act-pill-blue';
                                        }

                                        $ua = (string) $log->user_agent;
                                        $shortDevice = 'System / CLI';
                                        if ($ua !== '') {
                                            $browser = str_contains($ua, 'Edg') ? 'Edge'
                                                : (str_contains($ua, 'Chrome') ? 'Chrome'
                                                : (str_contains($ua, 'Firefox') ? 'Firefox'
                                                : (str_contains($ua, 'Safari') ? 'Safari' : 'Browser')));
                                            $os = str_contains($ua, 'Windows') ? 'Windows'
                                                : (str_contains($ua, 'Mac') ? 'macOS'
                                                : (str_contains($ua, 'Linux') ? 'Linux' : 'Client'));
                                            $shortDevice = $browser . ' - ' . $os;
                                        }

                                        $pktTime = $log->created_at ? $log->created_at->copy()->timezone('Asia/Karachi') : null;
                                        $detailPayload = [
                                            'id' => $log->id,
                                            'timestamp' => $pktTime ? $pktTime->format('d M, Y h:i:s A') : '—',
                                            'relative' => $pktTime ? $pktTime->diffForHumans() : '',
                                            'user_name' => $actorName,
                                            'user_role' => $log->user_role ?: 'Staff',
                                            'action' => ucfirst(str_replace('_', ' ', (string) $log->action)),
                                            'module' => ucfirst(str_replace('_', ' ', (string) $log->module)),
                                            'category' => $catLabel,
                                            'description' => $cleanDescription,
                                            'ip_address' => $log->ip_address ?: '127.0.0.1',
                                            'user_agent' => $ua !== '' ? $ua : 'Unknown / Internal Event',
                                            'subject' => $log->subject_type ? class_basename($log->subject_type) . ($log->subject_id ? ' #' . $log->subject_id : '') : null,
                                            'properties' => $log->properties,
                                        ];
                                    @endphp
                                    <tr>
                                        <td style="font-weight:700;color:#475569;">{{ $rowNum }}</td>
                                        <td>
                                            <div style="font-weight:700;color:#0B2863;">{{ $pktTime ? $pktTime->format('d M, Y') : '—' }}</div>
                                            <div style="font-size:11px;color:#64748B;margin-top:2px;">{{ $pktTime ? $pktTime->format('h:i:s A') : '' }}</div>
                                        </td>
                                        <td style="text-align:left;">
                                            <div style="display:flex;align-items:center;gap:9px;">
                                                <div class="act-avatar">{{ $initials }}</div>
                                                <div>
                                                    <div style="font-weight:700;color:#0B2863;">{{ $actorName }}</div>
                                                    <div style="font-size:11px;color:#64748B;font-weight:600;">{{ ucfirst((string) ($log->user_role ?: 'User')) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="act-pill {{ $actionPillClass }}">{{ ucfirst(str_replace('_', ' ', (string) $log->action)) }}</span>
                                        </td>
                                        <td>
                                            <span class="act-pill act-pill-navy">{{ ucfirst(str_replace('_', ' ', (string) $log->module)) }}</span>
                                        </td>
                                        <td>
                                            <span class="act-pill {{ $catCls }}">
                                                <i class="fa-solid {{ $catIcon }}" style="font-size:10px;"></i>
                                                <span>{{ $catLabel }}</span>
                                            </span>
                                        </td>
                                        <td style="text-align:left;max-width:360px;">
                                            <div style="color:#0F172A;font-weight:600;line-height:1.4;">{{ $cleanDescription }}</div>
                                            @if($log->subject_type)
                                                <div style="font-size:11px;color:#64748B;margin-top:2px;">
                                                    Record: {{ class_basename($log->subject_type) }}@if($log->subject_id) #{{ $log->subject_id }}@endif
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="font-family:ui-monospace,monospace;font-size:12px;font-weight:700;color:#0B2863;">{{ $log->ip_address ?: '127.0.0.1' }}</div>
                                            <div style="font-size:11px;color:#64748B;margin-top:2px;" title="{{ $ua }}">{{ $shortDevice }}</div>
                                        </td>
                                        <td class="print:hidden">
                                            <button type="button"
                                                    class="act-circle-info"
                                                    title="View Change Details"
                                                    data-log="{{ json_encode($detailPayload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) }}"
                                                    onclick="openLogDetailsModal(this)">
                                                <i class="fa-solid fa-circle-info"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" style="padding:44px 20px;color:#64748B;">
                                            <div style="font-weight:700;color:#0B2863;font-size:15px;">No activity records matched your filter criteria</div>
                                            <div style="font-size:12.5px;margin-top:4px;">Try clearing the date range, module, category, or search filter.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($logs->hasPages() || $logs->total() > 0)
                        <div style="margin-top:14px;" class="print:hidden">
                            <x-erp-pagination :paginator="$logs" label="events" />
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Audit Detail Modal -->
    <div id="log-details-modal" class="act-modal-backdrop hidden print:hidden" role="dialog" aria-modal="true" aria-labelledby="modal-log-title" onclick="if (event.target === this) closeLogDetailsModal();">
        <div class="act-modal-card">
            <div class="act-modal-head">
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:0.01em;color:#DBEAFE;">Audit Event Record</div>
                    <h3 id="modal-log-title" style="font-size:16px;font-weight:800;margin:2px 0 0;">Event Details</h3>
                </div>
                <button type="button" onclick="closeLogDetailsModal()" aria-label="Close modal" style="width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.16);color:#FFFFFF;cursor:pointer;font-size:18px;">&times;</button>
            </div>

            <div class="act-modal-body">
                <div class="act-meta-grid">
                    <div class="act-meta-box">
                        <div class="act-meta-label">Operator</div>
                        <div id="modal-log-user" class="act-meta-value">—</div>
                    </div>
                    <div class="act-meta-box">
                        <div class="act-meta-label">Timestamp</div>
                        <div id="modal-log-time" class="act-meta-value">—</div>
                    </div>
                    <div class="act-meta-box">
                        <div class="act-meta-label">Module, Action &amp; Category</div>
                        <div id="modal-log-mod-act" class="act-meta-value">—</div>
                    </div>
                    <div class="act-meta-box">
                        <div class="act-meta-label">IP Address</div>
                        <div id="modal-log-ip" class="act-meta-value" style="font-family:ui-monospace,monospace;">—</div>
                    </div>
                </div>

                <div>
                    <div class="act-meta-label">Action Description</div>
                    <div id="modal-log-desc" style="background:#F8FBFF;border:1.5px solid #D5E5F7;border-radius:9px;padding:12px 14px;font-size:13px;font-weight:600;color:#0B2863;line-height:1.45;">—</div>
                </div>

                <div id="modal-log-subject-wrap" class="hidden">
                    <div class="act-meta-label">Affected Record</div>
                    <div id="modal-log-subject" style="background:#F8FBFF;border:1.5px solid #D5E5F7;border-radius:9px;padding:10px 14px;font-size:12.5px;font-weight:700;color:#0B2863;"></div>
                </div>

                <div>
                    <div class="act-meta-label">Browser / Client Agent</div>
                    <div id="modal-log-ua" style="background:#F8FBFF;border:1.5px solid #D5E5F7;border-radius:9px;padding:10px 14px;font-size:12px;font-family:ui-monospace,monospace;color:#475569;word-break:break-all;">—</div>
                </div>

                <div id="modal-log-props-wrap" class="hidden">
                    <div class="act-meta-label">Recorded Snapshot / Metadata</div>
                    <pre id="modal-log-props" style="background:#0B2863;color:#DBEAFE;border-radius:9px;padding:12px 14px;font-size:12px;font-family:ui-monospace,monospace;overflow-x:auto;max-height:220px;margin:0;"></pre>
                </div>
            </div>

            <div style="background:#F8FBFF;border-top:1.5px solid #D5E5F7;padding:12px 20px;display:flex;justify-content:flex-end;">
                <button type="button" onclick="closeLogDetailsModal()" class="act-btn act-btn-navy">Close Details</button>
            </div>
        </div>
    </div>

    <script>
        function openLogDetailsModal(buttonEl) {
            const raw = buttonEl.getAttribute('data-log');
            if (!raw) return;

            let data = {};
            try { data = JSON.parse(raw); } catch (err) { return; }

            document.getElementById('modal-log-title').textContent = 'Audit Event #' + (data.id || '');
            document.getElementById('modal-log-user').textContent = (data.user_name || 'System') + ' (' + (data.user_role || 'Staff') + ')';
            document.getElementById('modal-log-time').textContent = (data.timestamp || '—') + (data.relative ? ' (' + data.relative + ')' : '');
            document.getElementById('modal-log-mod-act').textContent = (data.module || 'System') + ' · ' + (data.action || 'Action') + (data.category ? ' · ' + data.category : '');
            document.getElementById('modal-log-ip').textContent = data.ip_address || '127.0.0.1';
            document.getElementById('modal-log-desc').textContent = data.description || '—';
            document.getElementById('modal-log-ua').textContent = data.user_agent || 'Unknown / Internal Event';

            const subjectWrap = document.getElementById('modal-log-subject-wrap');
            if (data.subject) {
                document.getElementById('modal-log-subject').textContent = data.subject;
                subjectWrap.classList.remove('hidden');
            } else {
                subjectWrap.classList.add('hidden');
            }

            const propsWrap = document.getElementById('modal-log-props-wrap');
            const propsEl = document.getElementById('modal-log-props');
            if (data.properties && Object.keys(data.properties).length > 0) {
                propsEl.textContent = JSON.stringify(data.properties, null, 2);
                propsWrap.classList.remove('hidden');
            } else {
                propsWrap.classList.add('hidden');
            }

            const modalEl = document.getElementById('log-details-modal');
            modalEl.style.display = 'flex';
            modalEl.classList.remove('hidden');
        }

        function closeLogDetailsModal() {
            const modalEl = document.getElementById('log-details-modal');
            modalEl.classList.add('hidden');
            modalEl.style.display = 'none';
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { closeLogDetailsModal(); }
        });
    </script>
</x-app-layout>
