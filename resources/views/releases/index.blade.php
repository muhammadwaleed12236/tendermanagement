<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .rs-shell,
        .rs-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            box-sizing: border-box;
        }
        .rs-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }
        .rs-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 42px;
            color: #0B2863;
            overflow-x: clip;
        }
        .rs-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .rs-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.15);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .rs-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .rs-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) { .rs-banner-secretariat { display: block; } }
        .rs-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 360px;
        }
        .rs-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .rs-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .rs-title {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 27px;
            letter-spacing: -0.01em;
        }
        .rs-subtitle {
            margin: 3px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .rs-banner-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            position: relative;
            z-index: 3;
        }
        .rs-banner-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 15px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid rgba(255, 255, 255, 0.96);
            color: #0052B4;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
            cursor: pointer;
            transition: background 0.14s ease, transform 0.12s ease;
        }
        .rs-banner-btn:hover { background: #EFF6FF; transform: translateY(-1px); }
        .rs-banner-btn-green {
            background: #087A20;
            border-color: rgba(255, 255, 255, 0.65);
            color: #FFFFFF;
        }
        .rs-banner-btn-green:hover { background: #066119; color: #FFFFFF; }

        /* 2. 5 WAVE KPI CARDS (Sidebar-Aware Balanced Grid + 3D Candy Icons) */
        .rs-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1400px) { .rs-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 780px) { .rs-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 520px) { .rs-stats-grid { grid-template-columns: 1fr; } }

        .rs-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 15px 14px 22px;
            border: 1.5px solid #BFDBFE;
            display: flex;
            align-items: center;
            gap: 11px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .rs-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(15, 23, 42, 0.11); }
        .rs-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 28px;
            pointer-events: none;
            z-index: 1;
        }
        .rs-kpi-ico {
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 20px;
            flex-shrink: 0;
            transition: transform 0.18s ease;
        }
        .rs-kpi-card:hover .rs-kpi-ico { transform: scale(1.08) rotate(-4deg); }
        .rs-kpi-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .rs-kpi-lbl { font-size: 13px; font-weight: 700; line-height: 1.2; }
        .rs-kpi-val {
            font-size: clamp(14px, 1.18vw, 18px);
            font-weight: 800;
            line-height: 1.2;
            margin-top: 4px;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }
        .rs-kpi-sub { font-size: 11px; font-weight: 600; margin-top: 2px; opacity: 0.85; }

        .rs-pal-blue   { background: #EAF3FF; border-color: #60A5FA; color: #0B2863; }
        .rs-pal-blue   .rs-kpi-ico { background: #1D4ED8; border-bottom: 4px solid #07255e; box-shadow: 0 8px 18px rgba(29, 78, 216, 0.35); }
        .rs-pal-blue   .rs-kpi-wave { color: #1D4ED8; }

        .rs-pal-rose   { background: #FFEFF1; border-color: #FDA4AF; color: #9F1239; }
        .rs-pal-rose   .rs-kpi-ico { background: #E11D48; border-bottom: 4px solid #7f0d2b; box-shadow: 0 8px 18px rgba(225, 29, 72, 0.35); }
        .rs-pal-rose   .rs-kpi-wave { color: #E11D48; }

        .rs-pal-royal  { background: #EFF6FF; border-color: #93C5FD; color: #1E3A8A; }
        .rs-pal-royal  .rs-kpi-ico { background: #0052B4; border-bottom: 4px solid #002a5c; box-shadow: 0 8px 18px rgba(0, 82, 180, 0.35); }
        .rs-pal-royal  .rs-kpi-wave { color: #0052B4; }

        .rs-pal-green  { background: #EAFAEF; border-color: #6EE7B7; color: #15803D; }
        .rs-pal-green  .rs-kpi-ico { background: #16A34A; border-bottom: 4px solid #0b5e29; box-shadow: 0 8px 18px rgba(22, 163, 74, 0.35); }
        .rs-pal-green  .rs-kpi-wave { color: #16A34A; }

        .rs-pal-violet { background: #F5F3FF; border-color: #C4B5FD; color: #6D28D9; }
        .rs-pal-violet .rs-kpi-ico { background: #7C3AED; border-bottom: 4px solid #44138a; box-shadow: 0 8px 18px rgba(124, 58, 237, 0.35); }
        .rs-pal-violet .rs-kpi-wave { color: #7C3AED; }

        /* 3. LOCK PDF CURVED-TAB SECTION CONTAINER */
        .rs-lock-section {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(21, 101, 192, 0.08);
            overflow: hidden;
        }
        .rs-section-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #FFFFFF;
            border-bottom: 1.5px solid #B6D4F6;
            padding-right: 16px;
            min-height: 48px;
        }
        .rs-tab-group {
            display: inline-flex;
            align-items: stretch;
            min-height: 48px;
            max-width: 100%;
        }
        .rs-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px 8px 18px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            white-space: nowrap;
        }
        .rs-tab-ico {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .rs-curved-cap {
            width: 34px;
            min-height: 48px;
            display: block;
            flex-shrink: 0;
        }
        .rs-strip-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
        }

        /* 4. LOCK PDF TABLES & BUTTONS */
        .rs-table-body { padding: 14px; background: #FFFFFF; }
        .rs-table-outer {
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            overflow-x: auto;
            background: #FFFFFF;
        }
        .rs-lock-table {
            width: 100%;
            min-width: 100%;
            border-collapse: collapse;
        }
        .rs-lock-table th {
            background: #D6E7FA;
            color: #0B2863;
            font-weight: 700;
            font-size: 12.5px;
            text-align: center;
            padding: 11px 10px;
            border-bottom: 1.5px solid #B6D4F6;
            border-right: 1px solid #C5DAF5;
            line-height: 1.25;
        }
        .rs-lock-table th:last-child { border-right: none; }
        .rs-lock-table td {
            background: #FFFFFF;
            color: #111827;
            font-weight: 500;
            font-size: 12.5px;
            text-align: center;
            padding: 10px 10px;
            border-bottom: 1px solid #E5EEF9;
            border-right: 1px solid #EDF3FC;
            vertical-align: middle;
            font-variant-numeric: tabular-nums;
        }
        .rs-lock-table td:last-child { border-right: none; }
        .rs-lock-table tbody tr:hover td { background: #F4F9FF; }
        .rs-lock-table tfoot td {
            background: #EEF5FF;
            color: #0B2863;
            font-weight: 800;
            font-size: 12.5px;
            padding: 10px 10px;
            border-top: 1.5px solid #9DC0EC;
            border-right: 1px solid #C5DAF5;
            text-align: center;
        }
        .rs-lock-table tfoot td:last-child { border-right: none; }

        .rs-select {
            height: 36px;
            padding: 0 30px 0 11px !important;
            border: 1.5px solid #9DC0EC !important;
            border-radius: 8px !important;
            background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 8px center !important;
            appearance: none !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            color: #0B2863 !important;
            cursor: pointer;
        }
        .rs-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none !important;
            cursor: pointer;
            border: none;
            white-space: nowrap;
            transition: all 0.14s ease;
        }
        .rs-btn-primary {
            background: linear-gradient(180deg, #0066CC 0%, #0052B4 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(0, 82, 180, 0.24);
        }
        .rs-btn-primary:hover { background: linear-gradient(180deg, #0052B4 0%, #003F8A 100%); }
        .rs-btn-white {
            background: #FFFFFF;
            color: #0B2863;
            border: 1.5px solid #9DC0EC;
        }
        .rs-btn-white:hover { background: #EFF6FF; border-color: #1565C0; }
        .rs-cc-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            background: #EFF6FF;
            color: #0052B4;
            border: 1px solid #93C5FD;
        }
        .rs-circle-act {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none !important;
            transition: transform 0.12s ease;
        }
        .rs-circle-act:hover { transform: translateY(-1px); }
        .rs-act-view { background: #DBEAFE; color: #0052B4; border: 1px solid #93C5FD; }
        .rs-act-edit { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
        .rs-act-add  { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .rs-act-del  { background: #FFE4E6; color: #DC2626; border: 1px solid #FDA4AF; }
        .rs-alert-success {
            background: #ECFDF5; border: 1.5px solid #6EE7B7; color: #065F46;
            border-radius: 12px; padding: 11px 16px; font-size: 13px; font-weight: 700;
            display: flex; align-items: center; justify-content: space-between;
        }
        .rs-alert-error {
            background: #FFF1F2; border: 1.5px solid #FDA4AF; color: #9F1239;
            border-radius: 12px; padding: 11px 16px; font-size: 13px; font-weight: 700;
            display: flex; align-items: center; justify-content: space-between;
        }
        @media print {
            .no-print { display: none !important; }
            .rs-shell { background: #ffffff; padding: 0; }
        }
    </style>

    <div class="rs-shell">
        <div class="rs-container">

            <!-- 1. LOCK PDF MASTER BANNER -->
            <div class="rs-banner">
                <svg class="rs-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>
                <div class="rs-banner-secretariat" aria-hidden="true">
                    <svg width="210" height="86" viewBox="0 0 240 90" fill="none">
                        <path d="M120 12L120 6M120 12C100 12 86 24 84 42H156C154 24 140 12 120 12Z" stroke="#FFFFFF" stroke-width="2" fill="#FFFFFF" fill-opacity="0.2"/>
                        <rect x="82" y="42" width="76" height="6" fill="#FFFFFF" />
                        <rect x="88" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="102" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="118" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                        <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z" fill="#0066CC" />
                        <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="rs-banner-left">
                    <div class="rs-banner-icon" aria-hidden="true">
                        <x-master-icon type="releases" />
                    </div>
                    <div class="rs-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="rs-title">Budget Releases &amp; Allocation Statement</h1>
                        <p class="rs-subtitle">Department-Wise Comparative Statement Of Original Ceilings, Expenditures, Quarterly Releases, And Available Balances</p>
                    </div>
                </div>

                <div class="rs-banner-actions no-print">
                    <a href="{{ route('department-budgets.index') }}" class="rs-banner-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Budget Allocations</span>
                    </a>
                    <button type="button" onclick="window.print()" class="rs-banner-btn">
                        <i class="fa-solid fa-print"></i>
                        <span>Print Sheet</span>
                    </button>
                    @if(Auth::user()->isAdmin())
                        <button type="button" onclick="openReleaseModal()" class="rs-banner-btn rs-banner-btn-green">
                            <i class="fa-solid fa-plus"></i>
                            <span>Issue Budget Release</span>
                        </button>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="rs-alert-success">
                    <span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#065F46;">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="rs-alert-error">
                    <span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#9F1239;">&times;</button>
                </div>
            @endif

            @php
                $origBudget = (float) ($totalOriginalBudget ?? 0);
                $expenditure = (float) ($totalExpenditure ?? 0);
                $relBudget = (float) ($totalReleasedBudget ?? 0);
                $relBalance = (float) ($totalReleasedBalance ?? 0);
                $unreleased = (float) ($totalUnreleased ?? 0);
                $expPct = $origBudget > 0 ? min(100, round(($expenditure / $origBudget) * 100)) : 0;
                $relPct = $origBudget > 0 ? min(100, round(($relBudget / $origBudget) * 100)) : 0;
                $relBalPct = $relBudget > 0 ? min(100, round(($relBalance / $relBudget) * 100)) : 0;
                $unrelPct = $origBudget > 0 ? min(100, round(($unreleased / $origBudget) * 100)) : 0;
            @endphp

            <!-- 2. FIVE LOCK PDF WAVE KPI CARDS (3D Icons) -->
            <div class="rs-stats-grid">
                <div class="rs-kpi-card rs-pal-blue">
                    <svg class="rs-kpi-wave" viewBox="0 0 320 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.16"/>
                        <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.24"/>
                    </svg>
                    <div class="rs-kpi-ico"><i class="fa-solid fa-layer-group"></i></div>
                    <div class="rs-kpi-body">
                        <div class="rs-kpi-lbl">Original Budget</div>
                        <div class="rs-kpi-val">PKR {{ number_format($origBudget, 0) }}</div>
                        <div class="rs-kpi-sub">Total Sanctioned (100%)</div>
                    </div>
                </div>

                <div class="rs-kpi-card rs-pal-rose">
                    <svg class="rs-kpi-wave" viewBox="0 0 320 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.16"/>
                        <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.24"/>
                    </svg>
                    <div class="rs-kpi-ico"><i class="fa-solid fa-calculator"></i></div>
                    <div class="rs-kpi-body">
                        <div class="rs-kpi-lbl">Expenditure</div>
                        <div class="rs-kpi-val" style="color:#DC2626;">PKR {{ number_format($expenditure, 0) }}</div>
                        <div class="rs-kpi-sub">{{ $expPct }}% Utilized</div>
                    </div>
                </div>

                <div class="rs-kpi-card rs-pal-royal">
                    <svg class="rs-kpi-wave" viewBox="0 0 320 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.16"/>
                        <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.24"/>
                    </svg>
                    <div class="rs-kpi-ico"><i class="fa-solid fa-coins"></i></div>
                    <div class="rs-kpi-body">
                        <div class="rs-kpi-lbl">Released Budget</div>
                        <div class="rs-kpi-val" style="color:#0052B4;">PKR {{ number_format($relBudget, 0) }}</div>
                        <div class="rs-kpi-sub">{{ $relPct }}% Released</div>
                    </div>
                </div>

                <div class="rs-kpi-card rs-pal-green">
                    <svg class="rs-kpi-wave" viewBox="0 0 320 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.16"/>
                        <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.24"/>
                    </svg>
                    <div class="rs-kpi-ico"><i class="fa-solid fa-chart-pie"></i></div>
                    <div class="rs-kpi-body">
                        <div class="rs-kpi-lbl">Released Balance</div>
                        <div class="rs-kpi-val" style="color:#15803D;">PKR {{ number_format($relBalance, 0) }}</div>
                        <div class="rs-kpi-sub">{{ $relBalPct }}% Available</div>
                    </div>
                </div>

                <div class="rs-kpi-card rs-pal-violet">
                    <svg class="rs-kpi-wave" viewBox="0 0 320 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.16"/>
                        <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,28 L0,28 Z" fill="currentColor" fill-opacity="0.24"/>
                    </svg>
                    <div class="rs-kpi-ico"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div class="rs-kpi-body">
                        <div class="rs-kpi-lbl">Unreleased Ceiling</div>
                        <div class="rs-kpi-val" style="color:#6D28D9;">PKR {{ number_format($unreleased, 0) }}</div>
                        <div class="rs-kpi-sub">{{ $unrelPct }}% Pending</div>
                    </div>
                </div>
            </div>

            <!-- 3. DEPARTMENT-WISE BUDGET & RELEASE STATEMENT -->
            <div class="rs-lock-section">
                <div class="rs-section-strip">
                    <div class="rs-tab-group">
                        <div class="rs-section-tab">
                            <span class="rs-tab-ico"><i class="fa-solid fa-building-columns"></i></span>
                            <span>Department-wise Budget &amp; Release Statement ({{ \App\Models\DepartmentBudgetHeadQuarter::stripFyPrefix($selectedYear) }})</span>
                        </div>
                        <svg class="rs-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <form method="GET" action="{{ route('releases.index') }}" class="rs-strip-right no-print">
                        <select name="year" onchange="this.form.submit()" class="rs-select">
                            <option value="2026" {{ $selectedYear == '2026' ? 'selected' : '' }}>Year: 2026</option>
                            <option value="2026-2027" {{ $selectedYear == '2026-2027' ? 'selected' : '' }}>Year: 2026-2027</option>
                            <option value="2025" {{ $selectedYear == '2025' ? 'selected' : '' }}>Year: 2025</option>
                        </select>
                        <select name="department_id" onchange="this.form.submit()" class="rs-select">
                            <option value="">All Departments</option>
                            @foreach($dropdownDepartments as $dept)
                                <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->code }} - {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @if($departmentId || $selectedYear != '2026')
                            <a href="{{ route('releases.index') }}" class="rs-btn rs-btn-white" style="color:#DC2626;">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="rs-table-body">
                    <div class="rs-table-outer">
                        <table class="rs-lock-table">
                            <thead>
                                <tr>
                                    <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                    <th style="width:82px;">Year</th>
                                    <th>Cost Centre</th>
                                    <th>Department Name</th>
                                    <th>Original Budget (PKR)</th>
                                    <th>Expenditure (PKR)</th>
                                    <th>Released Budget (PKR)</th>
                                    <th>Released Balance (PKR)</th>
                                    <th style="width:145px;" class="no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($summaryRows as $idx => $row)
                                    <tr>
                                        <td style="font-weight:700;color:#334155;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="font-weight:700;color:#475569;">{{ \App\Models\DepartmentBudgetHeadQuarter::stripFyPrefix($row['year']) }}</td>
                                        <td><span class="rs-cc-badge">{{ $row['code'] }}</span></td>
                                        <td style="font-weight:700;color:#0B2863;">
                                            <a href="{{ route('departments.show', ['department' => $row['department'], 'from' => 'releases']) }}" style="color:#0052B4;text-decoration:none;">
                                                {{ $row['name'] }}
                                            </a>
                                        </td>
                                        <td>
                                            <button type="button"
                                                    onclick="openBudgetDetailModal({{ $row['department']->id }}, '{{ addslashes($row['name']) }}', '{{ $row['code'] }}', {{ $row['original_budget'] }})"
                                                    style="background:none;border:none;cursor:pointer;font-weight:800;color:#0052B4;text-decoration:underline dotted;"
                                                    title="Manage Detail Object Heads">
                                                {{ number_format($row['original_budget'], 2) }}
                                            </button>
                                        </td>
                                        <td style="font-weight:800;color:{{ $row['expenditure'] > 0 ? '#DC2626' : '#64748B' }};">
                                            {{ number_format($row['expenditure'], 2) }}
                                        </td>
                                        <td style="font-weight:800;color:#0052B4;">
                                            {{ number_format($row['released_budget'], 2) }}
                                        </td>
                                        <td style="font-weight:800;color:#15803D;">
                                            {{ number_format($row['released_balance'], 2) }}
                                        </td>
                                        <td class="no-print" style="white-space:nowrap;">
                                            <div style="display:inline-flex;align-items:center;gap:6px;justify-content:center;">
                                                <a href="{{ route('departments.show', ['department' => $row['department'], 'from' => 'releases']) }}" class="rs-circle-act rs-act-view" title="View Department Budget Details">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <button type="button" onclick="openBudgetDetailModal({{ $row['department']->id }}, '{{ addslashes($row['name']) }}', '{{ $row['code'] }}', {{ $row['original_budget'] }})" class="rs-circle-act rs-act-edit" title="Manage Object Heads">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                @if(Auth::user()->isAdmin() && $row['unreleased'] > 0)
                                                    <button type="button" onclick="openReleaseModalForDept('{{ $row['department']->id }}', '{{ addslashes($row['name']) }}', '{{ $row['unreleased'] }}')" class="rs-circle-act rs-act-add" title="Release Funds">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" style="padding:28px;color:#64748B;">No departments found matching the criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" style="text-align:right;padding-right:16px;">Total</td>
                                    <td style="color:#111827;">PKR {{ number_format($totalOriginalBudget, 2) }}</td>
                                    <td style="color:#DC2626;font-weight:900;">PKR {{ number_format($totalExpenditure, 2) }}</td>
                                    <td style="color:#0052B4;">PKR {{ number_format($totalReleasedBudget, 2) }}</td>
                                    <td style="color:#15803D;">PKR {{ number_format($totalReleasedBalance, 2) }}</td>
                                    <td class="no-print"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 4. DETAIL OBJECT DESC STATEMENT (When Filtered by Department) -->
            @if($selectedDepartment || $detailObjectHeads->isNotEmpty())
                <div class="rs-lock-section">
                    <div class="rs-section-strip">
                        <div class="rs-tab-group">
                            <div class="rs-section-tab">
                                <span class="rs-tab-ico"><i class="fa-solid fa-layer-group"></i></span>
                                <span>{{ $selectedDepartment->name ?? 'Department' }} ({{ $selectedDepartment->code ?? 'DEPT' }}) &mdash; Detail Object Heads</span>
                            </div>
                            <svg class="rs-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>

                        <div class="rs-strip-right no-print">
                            <button type="button"
                                    onclick="openBudgetDetailModal({{ $selectedDepartment->id ?? 2 }}, '{{ addslashes($selectedDepartment->name ?? 'Department') }}', '{{ $selectedDepartment->code ?? 'DEPT' }}', {{ $selectedDepartment->budget_allocated ?? 0 }})"
                                    class="rs-btn rs-btn-primary">
                                <i class="fa-solid fa-plus"></i>
                                <span>Add / Edit Budget Heads</span>
                            </button>
                        </div>
                    </div>

                    <div class="rs-table-body">
                        <div class="rs-table-outer">
                            <table class="rs-lock-table">
                                <thead>
                                    <tr>
                                        <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                        <th>Year</th>
                                        <th>Detail Object Desc</th>
                                        <th>Original Budget (PKR)</th>
                                        <th>Expenditure (PKR)</th>
                                        <th>Released Budget (PKR)</th>
                                        <th>Released Balance (PKR)</th>
                                        <th style="width:84px;" class="no-print">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($detailObjectHeads as $hIdx => $head)
                                        <tr>
                                            <td style="font-weight:700;">{{ str_pad((string) ($hIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-weight:700;">{{ \App\Models\DepartmentBudgetHeadQuarter::stripFyPrefix($head->year) }}</td>
                                            <td style="font-weight:700;text-align:left;padding-left:14px;">{{ $head->head_name }}</td>
                                            <td style="font-weight:700;">{{ number_format($head->original_budget, 2) }}</td>
                                            <td style="font-weight:800;color:{{ $head->expenditure > 0 ? '#DC2626' : '#64748B' }};">{{ number_format($head->expenditure, 2) }}</td>
                                            <td style="font-weight:700;color:#0052B4;">{{ number_format($head->released_budget, 2) }}</td>
                                            <td style="font-weight:700;color:#15803D;">{{ number_format($head->released_balance, 2) }}</td>
                                            <td class="no-print">
                                                <form id="del-rel-head-{{ $head->id }}" method="POST" action="{{ route('budget-heads.destroy', $head) }}" style="margin:0;display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            class="rs-circle-act rs-act-del"
                                                            title="Delete Budget Head"
                                                            onclick="const f=document.getElementById('del-rel-head-{{ $head->id }}'); window.openConfirmDeleteModal('Are you sure you want to remove this budget head?', ()=>f.submit());">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" style="padding:24px;color:#64748B;">No detail object heads recorded yet for this department.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if($detailObjectHeads->isNotEmpty())
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" style="text-align:right;padding-right:16px;">Total</td>
                                            <td>{{ number_format($detailObjectHeads->sum('original_budget'), 2) }}</td>
                                            <td style="color:#DC2626;font-weight:900;">{{ number_format($detailObjectHeads->sum('expenditure'), 2) }}</td>
                                            <td style="color:#0052B4;">{{ number_format($detailObjectHeads->sum('released_budget'), 2) }}</td>
                                            <td style="color:#15803D;">{{ number_format($detailObjectHeads->sum(fn($h) => $h->released_balance), 2) }}</td>
                                            <td class="no-print"></td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 5. INDIVIDUAL RELEASE TRANCHES & SANCTION ORDERS -->
            <div class="rs-lock-section">
                <div class="rs-section-strip">
                    <div class="rs-tab-group">
                        <div class="rs-section-tab">
                            <span class="rs-tab-ico"><i class="fa-solid fa-clock-rotate-left"></i></span>
                            <span>Individual Release Tranches &amp; Sanction Orders</span>
                        </div>
                        <svg class="rs-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    @if(Auth::user()->isAdmin())
                        <div class="rs-strip-right no-print" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            @if($releases->count() > 0)
                                <button type="button"
                                        class="erp-bulk-del-btn"
                                        style="height:33px;padding:0 13px;font-size:12px;"
                                        data-erp-bulk-btn
                                        data-target="#releasesTranchesTable"
                                        data-action="{{ route('releases.bulk-destroy') }}"
                                        data-label="release(s)">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span class="erp-bulk-btn-label">Bulk Delete</span>
                                </button>
                            @endif
                            <button type="button" onclick="openReleaseModal()" class="rs-btn rs-btn-primary">
                                <i class="fa-solid fa-plus"></i>
                                <span>Release New Funds</span>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="rs-table-body">
                    <div class="rs-table-outer">
                        <table id="releasesTranchesTable" class="rs-lock-table">
                            <thead>
                                <tr>
                                    @if(Auth::user()->isAdmin() && $releases->count() > 0)
                                        <th class="erp-bulk-cell no-print" style="display:none;width:40px;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                        </th>
                                    @endif
                                    <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                    <th>Release Date</th>
                                    <th>Department</th>
                                    <th>Quarter / Tranche</th>
                                    <th>Sanction Ref #</th>
                                    <th>Released Amount (PKR)</th>
                                    <th>Remarks / Head</th>
                                    <th style="width:84px;" class="no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($releases as $rIdx => $rel)
                                    <tr>
                                        @if(Auth::user()->isAdmin() && $releases->count() > 0)
                                            <td class="erp-bulk-cell no-print" style="display:none;">
                                                <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $rel->id }}">
                                            </td>
                                        @endif
                                        <td style="font-weight:700;">{{ str_pad((string) ($releases->firstItem() + $rIdx), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="white-space:nowrap;font-weight:600;">{{ $rel->release_date->format('d M, Y') }}</td>
                                        <td>
                                            <strong style="color:#0B2863;">{{ $rel->department->name }}</strong>
                                            <span class="rs-cc-badge" style="margin-left:4px;">{{ $rel->department->code }}</span>
                                        </td>
                                        <td><span class="rs-cc-badge">{{ $rel->quarter }} ({{ \App\Models\DepartmentBudgetHeadQuarter::stripFyPrefix($rel->financial_year) }})</span></td>
                                        <td style="font-weight:600;">{{ $rel->reference_no ?: '-' }}</td>
                                        <td style="font-weight:800;color:#0052B4;">PKR {{ number_format($rel->amount, 2) }}</td>
                                        <td style="color:#475569;">{{ $rel->remarks ?: 'General Authorized Release' }}</td>
                                        <td class="no-print">
                                            @if(Auth::user()->isAdmin())
                                                <form id="del-tranche-{{ $rel->id }}" method="POST" action="{{ route('releases.destroy', $rel) }}" style="margin:0;display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            class="rs-circle-act rs-act-del"
                                                            title="Revoke Release"
                                                            onclick="const f=document.getElementById('del-tranche-{{ $rel->id }}'); window.openConfirmDeleteModal('Are you sure you want to revoke this fund release?', ()=>f.submit());">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span style="color:#94A3B8;">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td data-base-colspan="8" colspan="8" style="padding:26px;color:#64748B;">No release tranches recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($releases->total() > 0)
                        <div style="margin-top:12px;">
                            <x-erp-pagination :paginator="$releases" label="releases" />
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- LOCK PDF ISSUE BUDGET RELEASE MODAL -->
    @if(Auth::user()->isAdmin())
        <div id="release-modal-overlay" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" onclick="if(event.target === this) closeReleaseModal()">
            <div style="width:100%;max-width:860px;background:#FFFFFF;border-radius:16px;border:2px solid #1565C0;box-shadow:0 24px 48px rgba(11,40,99,0.28);overflow:hidden;display:flex;flex-direction:column;max-height:92vh;margin:auto;">
                <div class="rs-banner" style="border-radius:0;border-width:0 0 2px 0;min-height:70px;padding:12px 20px;">
                    <svg class="rs-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    </svg>
                    <div class="rs-banner-left">
                        <div class="rs-banner-icon" style="width:40px;height:40px;font-size:18px;background:#16A34A;"><i class="fa-solid fa-coins"></i></div>
                        <div class="rs-banner-divider" style="height:34px;"></div>
                        <div>
                            <h3 class="rs-title" style="font-size:16.5px;">Issue Budget Release Tranche</h3>
                            <p class="rs-subtitle" style="font-size:11.5px;">Authorize Quarterly Fund Releases Per Detail Object Head</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeReleaseModal()" style="position:relative;z-index:3;border:none;background:rgba(255,255,255,0.18);color:#FFFFFF;width:32px;height:32px;border-radius:8px;font-size:19px;font-weight:700;cursor:pointer;">&times;</button>
                </div>

                <form method="POST" action="{{ route('releases.store') }}" class="p-5 space-y-4 overflow-y-auto flex-1" id="global-release-form">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#0B2863] mb-1">Target Department <span class="text-rose-500">*</span></label>
                            <select name="department_id" id="modal-dept-select" required onchange="onModalDeptChange()" class="rs-select w-full">
                                <option value="">-- Choose Department --</option>
                                @foreach($dropdownDepartments as $dept)
                                    <option value="{{ $dept->id }}" data-unreleased="{{ $dept->unreleasedBudget() }}" data-heads="{{ $dept->budgetHeads->count() }}">
                                        {{ $dept->code }} - {{ $dept->name }} (Unreleased: PKR {{ number_format($dept->unreleasedBudget()) }})
                                    </option>
                                @endforeach
                            </select>
                            <div id="modal-unreleased-hint" class="text-[11px] text-slate-500 mt-1"></div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Quarter / Tranche <span class="text-rose-500">*</span></label>
                                <select name="quarter" required class="rs-select w-full">
                                    <option value="Q1 (Jul - Sep)">Q1 (Jul - Sep)</option>
                                    <option value="Q2 (Oct - Dec)">Q2 (Oct - Dec)</option>
                                    <option value="Q3 (Jan - Mar)">Q3 (Jan - Mar)</option>
                                    <option value="Q4 (Apr - Jun)">Q4 (Apr - Jun)</option>
                                    <option value="Special Supplementary Tranche">Special Supplementary Tranche</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#0B2863] mb-1">Financial Year <span class="text-rose-500">*</span></label>
                                <input type="text" name="financial_year" value="2026-2027" required class="w-full text-xs rounded-lg border-slate-300 h-9 font-bold">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#0B2863] mb-1">Release Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="release_date" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-lg border-slate-300 h-9">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0B2863] mb-1">Sanction / Notification Reference No.</label>
                            <input type="text" name="reference_no" placeholder="e.g. FD/EXP/2026/049" class="w-full text-xs rounded-lg border-slate-300 h-9">
                        </div>
                    </div>

                    <div id="modal-heads-allocation-wrapper" class="space-y-2 pt-2 border-t border-slate-200">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <label class="block text-xs font-extrabold text-[#0B2863]">Detail Object Head Allocation</label>
                            <div id="modal-heads-quick-btns" class="hidden flex flex-wrap items-center gap-1.5">
                                <div class="inline-flex items-center rounded border border-slate-300 bg-white overflow-hidden">
                                    <span class="px-1.5 py-0.5 text-[10px] font-bold text-slate-500 bg-slate-50 border-r border-slate-200">Auto %</span>
                                    <input type="number" id="modal-custom-release-pct" step="0.01" min="0" max="100" placeholder="25" class="w-12 px-1 py-0.5 text-[11px] font-bold text-right border-0" oninput="applyCustomModalPercentage(this.value)">
                                    <span class="px-1 py-0.5 text-[10px] font-bold text-slate-500">%</span>
                                </div>
                                <button type="button" onclick="setCustomModalPercentage(25)" class="rs-btn rs-btn-white" style="height:26px;font-size:11px;padding:0 8px;">Auto 25% (Q1)</button>
                                <button type="button" onclick="setCustomModalPercentage(38.75)" class="rs-btn rs-btn-white" style="height:26px;font-size:11px;padding:0 8px;">Auto 38.75%</button>
                                <button type="button" onclick="clearModalHeads()" class="rs-btn rs-btn-white" style="height:26px;font-size:11px;padding:0 8px;color:#DC2626;">Clear</button>
                            </div>
                        </div>

                        <div id="modal-heads-container" class="border border-[#9DC0EC] rounded-xl overflow-hidden max-h-60 overflow-y-auto">
                            <div class="p-4 text-center text-xs text-slate-400">Select a target department above to load its Detail Object Heads.</div>
                        </div>

                        <div id="modal-lump-sum-row" class="hidden">
                            <label class="block text-xs font-bold text-[#0B2863] mb-1">Release Amount (PKR) <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="1" id="modal-amount-input" name="amount" placeholder="e.g. 5000000" class="w-full text-xs rounded-lg border-slate-300 font-bold h-9">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0B2863] mb-1">Remarks / Purpose</label>
                        <input type="text" name="remarks" placeholder="Notes on this release..." class="w-full text-xs rounded-lg border-slate-300 h-9">
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-200">
                        <div class="text-xs font-extrabold text-emerald-700" id="modal-release-live-total">Total Release: PKR 0.00</div>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="closeReleaseModal()" class="rs-btn rs-btn-white">Cancel</button>
                            <button type="submit" id="btn-modal-confirm-release" class="rs-btn rs-btn-primary">Confirm Fund Release</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- LOCK PDF BUDGET DETAIL & OBJECT HEADS ALLOCATION MODAL -->
    <div id="budget-detail-modal-overlay" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto" onclick="if(event.target === this) closeBudgetDetailModal()">
        <div style="width:100%;max-width:980px;background:#FFFFFF;border-radius:16px;border:2px solid #1565C0;box-shadow:0 24px 48px rgba(11,40,99,0.28);overflow:hidden;display:flex;flex-direction:column;max-height:92vh;margin:auto;">
            <div class="rs-banner" style="border-radius:0;border-width:0 0 2px 0;min-height:70px;padding:12px 20px;">
                <svg class="rs-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                </svg>
                <div class="rs-banner-left">
                    <div class="rs-banner-icon" style="width:40px;height:40px;font-size:16px;background:#0866D9;">
                        <span id="modal-head-dept-code" style="font-weight:800;font-size:12px;">DEPT</span>
                    </div>
                    <div class="rs-banner-divider" style="height:34px;"></div>
                    <div>
                        <h3 class="rs-title" style="font-size:16.5px;" id="modal-head-dept-name">Department</h3>
                        <p class="rs-subtitle" style="font-size:11.5px;">Detail Object Desc &amp; Head-Wise Budget Allocation (Original &amp; Released Breakdown)</p>
                    </div>
                </div>
                <button type="button" onclick="closeBudgetDetailModal()" style="position:relative;z-index:3;border:none;background:rgba(255,255,255,0.18);color:#FFFFFF;width:32px;height:32px;border-radius:8px;font-size:19px;font-weight:700;cursor:pointer;">&times;</button>
            </div>

            <div class="px-5 py-3 bg-[#F4F8FF] border-b border-[#B6D4F6] grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs shrink-0">
                <div class="p-2.5 bg-white rounded-xl border border-[#9DC0EC]">
                    <span class="text-[11px] font-bold text-[#0B2863] block">Sanctioned Ceiling</span>
                    <span class="text-sm font-extrabold text-slate-900" id="modal-dept-allocated-badge">PKR 0</span>
                </div>
                <div class="p-2.5 bg-white rounded-xl border border-[#93C5FD]">
                    <span class="text-[11px] font-bold text-[#0052B4] block">Allocated in Heads</span>
                    <span class="text-sm font-extrabold text-[#0052B4]" id="modal-dept-heads-sum">PKR 0.00</span>
                </div>
                <div class="p-2.5 bg-white rounded-xl border border-[#FDBA74]">
                    <span class="text-[11px] font-bold text-[#C2410C] block">Unallocated Ceiling</span>
                    <span class="text-sm font-extrabold text-[#C2410C]" id="modal-dept-unallocated">PKR 0.00</span>
                </div>
                <div class="p-2.5 bg-white rounded-xl border border-[#6EE7B7]">
                    <span class="text-[11px] font-bold text-[#15803D] block">Total Released in Heads</span>
                    <span class="text-sm font-extrabold text-[#15803D]" id="modal-dept-heads-released">PKR 0.00</span>
                </div>
            </div>

            <div class="p-5 overflow-y-auto space-y-4 flex-1">
                <div class="rs-table-outer">
                    <table class="rs-lock-table">
                        <thead>
                            <tr>
                                <th style="width:68px;">Year</th>
                                <th>Detail Object Desc</th>
                                <th>Original Budget</th>
                                <th>Expenditure</th>
                                <th>Released Budget</th>
                                <th>Released Balance</th>
                                <th style="width:88px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="modal-heads-tbody"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" style="text-align:right;padding-right:12px;">Total:</td>
                                <td id="modal-foot-original">0</td>
                                <td id="modal-foot-expenditure" style="color:#DC2626;">0</td>
                                <td id="modal-foot-released" style="color:#0052B4;">0</td>
                                <td id="modal-foot-balance" style="color:#15803D;">0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="p-4 bg-[#F8FBFF] rounded-xl border border-[#9DC0EC] space-y-3">
                    <div class="flex items-center justify-between border-b border-[#DCE8F8] pb-2">
                        <h4 class="font-bold text-xs text-[#0B2863]">+ Add / Allocate Budget to Object Head</h4>
                        <span class="text-[11px] text-slate-500">Assign ceiling &amp; released funds</span>
                    </div>
                    <form id="add-head-form" onsubmit="submitAddHeadForm(event)" class="space-y-3">
                        <input type="hidden" id="form-dept-id" value="">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            <div class="sm:col-span-5">
                                <label class="block text-[11px] font-bold text-[#0B2863] mb-1">Select Detail Object Desc / Head</label>
                                <select id="form-head-preset" onchange="onHeadPresetChange(this.value)" class="rs-select w-full">
                                    <option value="">-- Choose Standard Object Head --</option>
                                    <option value="A03302-WATER">A03302-WATER</option>
                                    <option value="A03806-TRANSPORTATION OF GOODS">A03806-TRANSPORTATION OF GOODS</option>
                                    <option value="A03901-STATIONERY">A03901-STATIONERY</option>
                                    <option value="A03902-PRINTING AND PUBLICATION">A03902-PRINTING AND PUBLICATION</option>
                                    <option value="A03905-NEWSPAPERS, PERIODICALS AND BOOKS">A03905-NEWSPAPERS, PERIODICALS AND BOOKS</option>
                                    <option value="A03906-UNIFORMS AND PROTECTIVE CLOTHING">A03906-UNIFORMS AND PROTECTIVE CLOTHING</option>
                                    <option value="A03919-PAYMENTS TO OTHER FOR SERVICES RENDER">A03919-PAYMENTS TO OTHER FOR SERVICES RENDER</option>
                                    <option value="A03942-COST OF OTHER STORES">A03942-COST OF OTHER STORES</option>
                                    <option value="A03955-OTHER STORE - TEAR GAS/ COMPUTER STATS">A03955-OTHER STORE - TEAR GAS/ COMPUTER STATS</option>
                                    <option value="A03970-OTHERS">A03970-OTHERS</option>
                                    <option value="A12101-MACHINERY AND EQUIPMENT">A12101-MACHINERY AND EQUIPMENT</option>
                                    <option value="A12201-FURNITURE AND FIXTURES">A12201-FURNITURE AND FIXTURES</option>
                                    <option value="A12701-HARDWARE">A12701-HARDWARE</option>
                                    <option value="A12702-SOFTWARE">A12702-SOFTWARE</option>
                                    <option value="A12703-I.T. EQUIPMENT">A12703-I.T. EQUIPMENT</option>
                                    <option value="CUSTOM">-- Custom Object Head --</option>
                                </select>
                                <input type="text" id="form-head-custom" placeholder="e.g. A03999-SPECIAL PROCUREMENT" class="hidden w-full text-xs rounded-lg border-slate-300 mt-1 py-1.5 font-bold">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-bold text-[#0B2863] mb-1">Total Original Budget (PKR) <span class="text-rose-500">*</span></label>
                                <input type="number" step="0.01" min="0" id="form-head-original" placeholder="0" required class="w-full text-xs rounded-lg border-slate-300 py-1.5 font-bold text-right h-9">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-[#0B2863] mb-1">Released Budget (PKR)</label>
                                <input type="number" step="0.01" min="0" id="form-head-released" placeholder="0" class="w-full text-xs rounded-lg border-slate-300 py-1.5 font-bold text-right text-[#0052B4] h-9">
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" id="btn-save-head" class="rs-btn rs-btn-primary w-full" style="background:#087A20;">+ Add Head</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="px-5 py-3 bg-[#F4F8FF] border-t border-[#B6D4F6] flex items-center justify-between">
                <span class="text-[11.5px] text-slate-500 font-semibold">Changes are saved directly to this department's ledger.</span>
                <button type="button" onclick="closeBudgetDetailModal()" class="rs-btn rs-btn-primary">Done / Close</button>
            </div>
        </div>
    </div>

    <script>
        function openReleaseModal() {
            document.getElementById('release-modal-overlay')?.classList.remove('hidden');
            onModalDeptChange();
        }
        function closeReleaseModal() {
            document.getElementById('release-modal-overlay')?.classList.add('hidden');
        }
        function openReleaseModalForDept(deptId) {
            const select = document.getElementById('modal-dept-select');
            if (select) select.value = deptId;
            openReleaseModal();
        }
        function onModalDeptChange() {
            const select = document.getElementById('modal-dept-select');
            if (!select) return;
            const opt = select.options[select.selectedIndex];
            const deptId = select.value;
            const unreleased = opt ? opt.getAttribute('data-unreleased') : null;
            const hint = document.getElementById('modal-unreleased-hint');
            const container = document.getElementById('modal-heads-container');
            const quickBtns = document.getElementById('modal-heads-quick-btns');
            const lumpSumRow = document.getElementById('modal-lump-sum-row');
            const lumpSumInput = document.getElementById('modal-amount-input');

            if (hint) {
                hint.textContent = (unreleased && parseFloat(unreleased) > 0)
                    ? ('Maximum available to release: PKR ' + Number(unreleased).toLocaleString())
                    : (unreleased ? 'Ceiling exhausted: 100% of budget already released.' : '');
            }
            if (!deptId) {
                container.innerHTML = '<div class="p-4 text-center text-xs text-slate-400">Select a target department above to load its Detail Object Heads.</div>';
                quickBtns.classList.add('hidden');
                lumpSumRow.classList.add('hidden');
                recalculateModalReleaseTotal();
                return;
            }
            container.innerHTML = '<div class="p-4 text-center text-xs text-slate-400">Loading Detail Object Heads...</div>';
            fetch(`/departments/${deptId}/budget-heads?year=2026`, { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    const heads = data.heads || [];
                    if (heads.length > 0) {
                        quickBtns.classList.remove('hidden');
                        lumpSumRow.classList.add('hidden');
                        if (lumpSumInput) lumpSumInput.removeAttribute('required');
                        let html = `<table class="rs-lock-table" style="font-size:12px;"><thead><tr><th>Detail Object Desc</th><th>Original Budget</th><th>Expenditure</th><th>Released Budget</th><th>Released Balance</th><th style="width:140px;">Tranche Release (PKR)</th></tr></thead><tbody>`;
                        heads.forEach(h => {
                            const exp = parseFloat(h.expenditure) || 0;
                            const rel = parseFloat(h.released_budget) || 0;
                            const bal = Math.max(0, rel - exp);
                            html += `<tr>
                                <td style="text-align:left;font-weight:700;">${escapeHtml(h.head_name)}</td>
                                <td>${Number(h.original_budget).toLocaleString()}</td>
                                <td style="color:${exp > 0 ? '#DC2626' : '#64748B'};font-weight:700;">${exp.toLocaleString()}</td>
                                <td style="color:#0052B4;font-weight:700;">${rel.toLocaleString()}</td>
                                <td style="color:#15803D;font-weight:700;">${bal.toLocaleString()}</td>
                                <td><input type="number" step="0.01" min="0" name="heads[${h.id}][amount]" data-orig="${h.original_budget}" placeholder="0" class="modal-head-release-input w-full text-xs rounded-lg border-slate-300 py-1 font-bold text-right text-emerald-700" oninput="recalculateModalReleaseTotal()"></td>
                            </tr>`;
                        });
                        html += `</tbody></table>`;
                        container.innerHTML = html;
                    } else {
                        quickBtns.classList.add('hidden');
                        lumpSumRow.classList.remove('hidden');
                        if (lumpSumInput) {
                            lumpSumInput.setAttribute('required', 'required');
                            if (unreleased) lumpSumInput.max = unreleased;
                        }
                        container.innerHTML = '<div class="p-4 text-center text-xs text-slate-500">No detail object heads configured yet for this department. Enter total release amount below.</div>';
                    }
                    recalculateModalReleaseTotal();
                })
                .catch(err => {
                    container.innerHTML = `<div class="p-4 text-center text-xs text-rose-500">Error loading heads: ${err.message}</div>`;
                    lumpSumRow.classList.remove('hidden');
                });
        }
        function recalculateModalReleaseTotal() {
            const inputs = document.querySelectorAll('.modal-head-release-input');
            let total = 0;
            if (inputs.length > 0) {
                inputs.forEach(inp => { total += parseFloat(inp.value) || 0; });
            } else {
                const lump = document.getElementById('modal-amount-input');
                total = lump ? (parseFloat(lump.value) || 0) : 0;
            }
            const formatted = 'PKR ' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const liveTotal = document.getElementById('modal-release-live-total');
            const confirmBtn = document.getElementById('btn-modal-confirm-release');
            if (liveTotal) liveTotal.textContent = 'Total Release: ' + formatted;
            if (confirmBtn) confirmBtn.textContent = total > 0 ? ('Confirm Release (' + formatted + ')') : 'Confirm Fund Release';
        }
        function applyCustomModalPercentage(val) {
            const pct = parseFloat(val);
            if (isNaN(pct) || pct < 0) { clearModalHeads(false); return; }
            const ratio = pct / 100;
            document.querySelectorAll('.modal-head-release-input').forEach(inp => {
                const orig = parseFloat(inp.getAttribute('data-orig')) || 0;
                if (orig > 0) inp.value = Math.round(orig * ratio);
            });
            recalculateModalReleaseTotal();
        }
        function setCustomModalPercentage(pct) {
            const input = document.getElementById('modal-custom-release-pct');
            if (input) input.value = pct;
            applyCustomModalPercentage(pct);
        }
        function clearModalHeads(clearPctInput = true) {
            if (clearPctInput) {
                const input = document.getElementById('modal-custom-release-pct');
                if (input) input.value = '';
            }
            document.querySelectorAll('.modal-head-release-input').forEach(inp => { inp.value = ''; });
            recalculateModalReleaseTotal();
        }

        let currentModalDeptId = null;
        let loadedHeads = [];
        let editingHeadId = null;

        function openBudgetDetailModal(deptId, deptName, deptCode, originalBudget) {
            currentModalDeptId = deptId;
            document.getElementById('form-dept-id').value = deptId;
            document.getElementById('modal-head-dept-name').textContent = deptName;
            document.getElementById('modal-head-dept-code').textContent = deptCode;
            document.getElementById('modal-dept-allocated-badge').textContent = 'PKR ' + Number(originalBudget).toLocaleString();
            document.getElementById('budget-detail-modal-overlay').classList.remove('hidden');
            loadBudgetHeads(deptId);
        }
        function closeBudgetDetailModal() {
            document.getElementById('budget-detail-modal-overlay').classList.add('hidden');
        }
        function onHeadPresetChange(val) {
            const customInput = document.getElementById('form-head-custom');
            if (val === 'CUSTOM') { customInput.classList.remove('hidden'); customInput.focus(); }
            else { customInput.classList.add('hidden'); }
        }
        function loadBudgetHeads(deptId) {
            const tbody = document.getElementById('modal-heads-tbody');
            tbody.innerHTML = '<tr><td colspan="7" style="padding:24px;color:#64748B;">Loading budget heads...</td></tr>';
            fetch(`/departments/${deptId}/budget-heads?year=2026`, { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => renderModalHeads(data))
                .catch(() => { tbody.innerHTML = '<tr><td colspan="7" style="padding:18px;color:#DC2626;">Error loading heads.</td></tr>'; });
        }
        function renderModalHeads(data) {
            const tbody = document.getElementById('modal-heads-tbody');
            const heads = data.heads || [];
            loadedHeads = heads;
            const totals = data.totals || {};

            document.getElementById('modal-dept-heads-sum').textContent = 'PKR ' + Number(totals.original_budget || 0).toLocaleString();
            document.getElementById('modal-dept-unallocated').textContent = 'PKR ' + Number(totals.unallocated || 0).toLocaleString();
            document.getElementById('modal-dept-heads-released').textContent = 'PKR ' + Number(totals.released_budget || 0).toLocaleString();

            document.getElementById('modal-foot-original').textContent = Number(totals.original_budget || 0).toLocaleString();
            document.getElementById('modal-foot-expenditure').textContent = Number(totals.expenditure || 0).toLocaleString();
            document.getElementById('modal-foot-released').textContent = Number(totals.released_budget || 0).toLocaleString();
            document.getElementById('modal-foot-balance').textContent = Number(totals.released_balance || 0).toLocaleString();

            if (heads.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="padding:22px;color:#64748B;">No budget heads added yet.</td></tr>';
                return;
            }
            tbody.innerHTML = heads.map(h => {
                const bal = Math.max(0, (parseFloat(h.released_budget) || 0) - (parseFloat(h.expenditure) || 0));
                return `<tr>
                    <td style="font-weight:700;">${escapeHtml(String(h.year || '2026'))}</td>
                    <td style="text-align:left;font-weight:700;">${escapeHtml(h.head_name)}</td>
                    <td style="font-weight:700;">${Number(h.original_budget).toLocaleString()}</td>
                    <td style="font-weight:800;color:${h.expenditure > 0 ? '#DC2626' : '#64748B'};">${Number(h.expenditure).toLocaleString()}</td>
                    <td style="font-weight:700;color:#0052B4;">${Number(h.released_budget).toLocaleString()}</td>
                    <td style="font-weight:700;color:#15803D;">${Number(bal).toLocaleString()}</td>
                    <td>
                        <div style="display:inline-flex;align-items:center;gap:5px;">
                            <button type="button" onclick="editBudgetHead(${h.id})" class="rs-circle-act rs-act-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                            <button type="button" onclick="deleteBudgetHead(${h.id})" class="rs-circle-act rs-act-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                        </div>
                    </td>
                </tr>`;
            }).join('');
        }
        function editBudgetHead(id) {
            const h = loadedHeads.find(item => item.id == id);
            if (!h) return;
            editingHeadId = id;
            const presetSelect = document.getElementById('form-head-preset');
            const customInput = document.getElementById('form-head-custom');
            let found = false;
            for (let i = 0; i < presetSelect.options.length; i++) {
                if (presetSelect.options[i].value === h.head_name) { presetSelect.selectedIndex = i; found = true; break; }
            }
            if (!found) { presetSelect.value = 'CUSTOM'; customInput.value = h.head_name; customInput.classList.remove('hidden'); }
            else { customInput.classList.add('hidden'); }
            document.getElementById('form-head-original').value = h.original_budget;
            document.getElementById('form-head-released').value = h.released_budget;
            const btn = document.getElementById('btn-save-head');
            btn.textContent = 'Update Head';
            btn.style.background = '#0866D9';
        }
        function resetHeadForm() {
            editingHeadId = null;
            document.getElementById('form-head-preset').value = '';
            const custom = document.getElementById('form-head-custom');
            custom.value = '';
            custom.classList.add('hidden');
            document.getElementById('form-head-original').value = '';
            document.getElementById('form-head-released').value = '';
            const btn = document.getElementById('btn-save-head');
            btn.textContent = '+ Add Head';
            btn.style.background = '#087A20';
        }
        function submitAddHeadForm(e) {
            e.preventDefault();
            const deptId = currentModalDeptId;
            if (!deptId) return;
            const presetSelect = document.getElementById('form-head-preset');
            const customInput = document.getElementById('form-head-custom');
            const headName = presetSelect.value === 'CUSTOM' ? customInput.value.trim() : presetSelect.value;
            if (!headName) { window.erpPopup.warning('Please select or specify a Detail Object Head.'); return; }
            const originalBudget = document.getElementById('form-head-original').value;
            const releasedBudget = document.getElementById('form-head-released').value || 0;
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const url = editingHeadId ? `/budget-heads/${editingHeadId}` : `/departments/${deptId}/budget-heads`;
            const method = editingHeadId ? 'PUT' : 'POST';
            const wasEdit = Boolean(editingHeadId);
            fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ head_name: headName, original_budget: originalBudget, released_budget: releasedBudget, year: '2026' })
            }).then(res => res.json()).then(res => {
                if (res && res.success === false && res.message) {
                    window.erpPopup.warning(res.message);
                } else {
                    resetHeadForm();
                    window.erpPopup.success(wasEdit ? 'Budget head updated successfully.' : 'Budget head created successfully.');
                }
                loadBudgetHeads(deptId);
            });
        }
        function deleteBudgetHead(headId) {
            const runDelete = function () {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                fetch(`/budget-heads/${headId}`, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token } })
                    .then(res => res.json()).then(() => {
                        if (currentModalDeptId) loadBudgetHeads(currentModalDeptId);
                        window.erpPopup.success('Detail Object Head deleted successfully.');
                    });
            };
            window.openConfirmDeleteModal('Are you sure you want to delete this Detail Object Head?', runDelete);
        }
        function escapeHtml(text) {
            if (!text) return '';
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }
    </script>
</x-app-layout>
