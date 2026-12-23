<x-app-layout>
    @php
        $latestP = $latestRate && $latestRate->premier_rate !== null ? (float) $latestRate->premier_rate : null;
        $prevP = $previousRate && $previousRate->premier_rate !== null ? (float) $previousRate->premier_rate : null;
        $deltaP = ($latestP !== null && $prevP !== null) ? round($latestP - $prevP, 2) : 0.0;

        $latestD = $latestRate && $latestRate->diesel_rate !== null ? (float) $latestRate->diesel_rate : null;
        $prevD = $previousRate && $previousRate->diesel_rate !== null ? (float) $previousRate->diesel_rate : null;
        $deltaD = ($latestD !== null && $prevD !== null) ? round($latestD - $prevD, 2) : 0.0;
    @endphp

    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + DAILY FUEL RATES & EXCEL IMPORTER
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .fr-page {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 16px 16px 34px;
            color: #0b2863;
            overflow-x: clip;
            box-sizing: border-box;
        }

        .fr-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .fr-page *::before,
        .fr-page *::after {
            box-sizing: border-box;
            font-style: normal !important;
        }

        .fr-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .fr-shell {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .fr-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #1E40AF;
        }

        .fr-breadcrumb a {
            color: #1565C0;
            text-decoration: none;
        }

        .fr-breadcrumb a:hover {
            text-decoration: underline;
        }

        /* Lock PDF Master Header Banner */
        .fr-master-banner {
            width: 100%;
            min-height: 84px;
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

        .fr-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .fr-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }

        .fr-header-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #0052B4;
            font-size: 20px;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }

        .fr-banner-divider {
            width: 2px;
            height: 38px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }

        .fr-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.2;
        }

        .fr-subtitle {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }

        .fr-hbtn-white {
            background: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            color: #0b2863;
            border-radius: 9px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }

        .fr-hbtn-orange {
            background: linear-gradient(180deg, #FF9800 0%, #F57C00 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #ffffff;
            border-radius: 9px;
            padding: 8px 15px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(0, 35, 85, 0.22);
        }

        /* 4 Lock PDF Wave KPI Cards */
        .fr-kpi-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 14px;
        }

        @media (min-width: 640px) {
            .fr-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (min-width: 1220px) {
            .fr-kpi-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }

        .tr-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 14px 15px 22px;
            display: flex;
            align-items: center;
            gap: 14px;
            border: 2px solid #173870;
            background: #FFFFFF;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            min-height: 94px;
        }

        .tr-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 24px;
            pointer-events: none;
            z-index: 1;
        }

        .tr-kpi-blue { background: linear-gradient(180deg, #FFFFFF 0%, #EAF0FA 100%); border-color: #173870; }
        .tr-kpi-blue .tr-kpi-icon-box { background: #173870; border-bottom: 4px solid #0b1c3b; box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35); }
        .tr-kpi-blue .tr-kpi-label { color: #173870; }

        .tr-kpi-green { background: linear-gradient(180deg, #FFFFFF 0%, #EDF5E9 100%); border-color: #315D32; }
        .tr-kpi-green .tr-kpi-icon-box { background: #315D32; border-bottom: 4px solid #183219; box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35); }
        .tr-kpi-green .tr-kpi-label { color: #315D32; }

        .tr-kpi-purple { background: linear-gradient(180deg, #FFFFFF 0%, #F3E8FF 100%); border-color: #5900B8; }
        .tr-kpi-purple .tr-kpi-icon-box { background: #5900B8; border-bottom: 4px solid #300066; box-shadow: 0 8px 18px rgba(89, 0, 184, 0.35); }
        .tr-kpi-purple .tr-kpi-label { color: #5900B8; }

        .tr-kpi-sky { background: linear-gradient(180deg, #FFFFFF 0%, #E0F2FE 100%); border-color: #0369A1; }
        .tr-kpi-sky .tr-kpi-icon-box { background: #0369A1; border-bottom: 4px solid #0c4a6e; box-shadow: 0 8px 18px rgba(3, 105, 161, 0.35); }
        .tr-kpi-sky .tr-kpi-label { color: #0369A1; }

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

        .tr-kpi-icon-box i { font-size: 22px; color: #FFFFFF; }

        .tr-kpi-content { position: relative; z-index: 2; min-width: 0; flex: 1; text-align: center; }
        .tr-kpi-label { font-size: 14px; font-weight: 700; line-height: 1.2; }
        .tr-kpi-val { font-size: 23px; font-weight: 900; color: #0B2863; line-height: 1.2; margin-top: 3px; }
        .tr-kpi-sub { font-size: 11px; font-weight: 700; margin-top: 2px; }

        /* Lock PDF Curved Tab Cards */
        .fr-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: visible;
            display: flex;
            flex-direction: column;
        }

        .fr-section-bar {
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

        .fr-tab-left { display: flex; align-items: stretch; flex-shrink: 0; }

        .fr-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .fr-tab-circle {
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

        .fr-curved-tab-cap { width: 25px; height: 42px; flex-shrink: 0; display: block; margin-left: -1px; }

        .fr-bar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .fr-card-body { padding: 14px 16px; background: #ffffff; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; flex: 1; }

        /* Inputs */
        .fr-input, .fr-select {
            width: 100%;
            height: 36px;
            background: #ffffff;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
        }

        .fr-input:focus, .fr-select:focus {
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
        }

        .tr-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            text-align: center;
            background: #FFFFFF;
        }

        .tr-table th {
            background: #E3F2FD;
            padding: 8px 8px;
            font-size: 12px;
            font-weight: 700;
            color: #111827;
            text-align: center;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            white-space: nowrap;
        }

        .tr-table tbody tr:hover td { background: #F5F9FF; }

        .tr-table td {
            background: #FFFFFF;
            padding: 7px 8px;
            font-size: 12.5px;
            font-weight: 500;
            color: #111827;
            text-align: center;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }

        /* Circular Pastel Actions */
        .tr-act-btn {
            width: 29px;
            height: 29px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .tr-act-btn:hover { transform: scale(1.08); filter: brightness(0.95); }
        .tr-act-edit { background: #FEF9C3; color: #B45309; }
        .tr-act-delete { background: #FEE2E2; color: #DC2626; }

        /* Fuel Type Selector Tabs inside Right Form */
        .fr-fuel-tab {
            flex: 1;
            height: 34px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            color: #334155;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }
        .fr-fuel-tab.active {
            background: linear-gradient(180deg, #1E7BE5 0%, #0866D9 100%);
            border-color: #0052B4;
            color: #FFFFFF;
        }

        /* Main Upper & Lower Responsive Split Layout (Explicit Grid - No Tailwind Reliance) */
        .fr-split-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .fr-split-grid {
                grid-template-columns: minmax(0, 8fr) minmax(0, 4fr);
            }
        }
        .fr-lower-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .fr-lower-grid {
                grid-template-columns: minmax(0, 4fr) minmax(0, 5fr) minmax(0, 3fr);
            }
        }

        /* Quick Action Tiles */
        .fr-qa-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .fr-qa-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 7px;
            min-height: 88px;
            padding: 12px 10px;
            border-radius: 12px;
            border: 1.5px solid #BFDBFE;
            background: #F8FBFF;
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.14s ease;
        }
        .fr-qa-tile:hover {
            background: #EFF6FF;
            border-color: #1565C0;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(21, 101, 192, 0.12);
        }
        .fr-cal17-badge {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            border: 1.5px solid #1E293B;
            background: #FFFFFF;
            display: inline-flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.14);
        }
        .fr-cal17-top {
            height: 9px;
            background: #DC2626;
            border-bottom: 1px solid #1E293B;
        }
        .fr-cal17-body {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 900;
            color: #0F172A;
            line-height: 1;
        }

        /* Lock PDF Pagination */
        .tr-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 14px;
            background: #F8FBFF;
            border: 1.5px solid #E3F2FD;
            border-radius: 10px;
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
        .tr-pg-btn.active { background: #0866D9; border-color: #0052B4; color: #FFFFFF; }
        .tr-pg-btn.disabled { opacity: 0.45; pointer-events: none; }
    </style>

    <div class="fr-page">
        <div class="fr-shell">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-800 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-bold text-red-800 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Breadcrumb -->
            <div class="fr-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house mr-1"></i>Home</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('bills.create-pol') }}">Fuel Management</a>
                <span class="text-slate-400">/</span>
                <span class="text-[#0B2863]">Daily Fuel Rates &amp; Excel Importer</span>
            </div>

            <!-- 1. Lock PDF Master Header Banner -->
            <div class="fr-master-banner">
                <svg class="fr-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="fr-header-left">
                    <div class="fr-header-icon" aria-hidden="true">
                        <i class="fa-solid fa-gas-pump"></i>
                    </div>
                    <div class="fr-banner-divider"></div>
                    <div>
                        <h1 class="fr-title">Daily Fuel Rates &amp; Excel Importer</h1>
                        <p class="fr-subtitle">Manage Daily Fuel Rates, Update Prices &amp; Import Data From Excel File</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 relative z-10">
                    <a href="{{ route('fuel-rates.holidays') }}" class="fr-hbtn-white">
                        <i class="fa-solid fa-calendar-xmark text-red-600"></i>
                        <span>Manage Holidays</span>
                    </a>
                    <a href="{{ route('fuel-rates.settings') }}" class="fr-hbtn-white">
                        <i class="fa-solid fa-gear text-blue-700"></i>
                        <span>Settings</span>
                    </a>
                    <a href="{{ route('bills.create-pol') }}" class="fr-hbtn-orange">
                        <i class="fa-solid fa-plus"></i>
                        <span>Create POL Bill</span>
                    </a>
                </div>
            </div>

            <!-- 2. 4 Lock PDF Wave KPI Cards -->
            <div class="fr-kpi-grid">
                <div class="tr-kpi-card tr-kpi-blue">
                    <div class="tr-kpi-icon-box"><i class="fa-solid fa-gas-pump"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Total Records</div>
                        <div class="tr-kpi-val">{{ str_pad((string) ($totalDays ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.95"/>
                    </svg>
                </div>

                <div class="tr-kpi-card tr-kpi-green">
                    <div class="tr-kpi-icon-box"><i class="fa-solid fa-calendar-check"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Last Updated</div>
                        <div class="tr-kpi-val text-[19px]">{{ $latestRate?->rate_date?->format('d-m-Y') ?: '—' }}</div>
                        <div class="tr-kpi-sub text-emerald-700">{{ $latestRate?->updated_at?->format('(h:i A)') ?: 'No entries yet' }}</div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.95"/>
                    </svg>
                </div>

                <div class="tr-kpi-card tr-kpi-purple">
                    <div class="tr-kpi-icon-box"><i class="fa-solid fa-gas-pump"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Latest Petrol Rate</div>
                        <div class="tr-kpi-val text-[20px]">{{ $latestP !== null ? 'Rs. ' . number_format($latestP, 2) : '—' }}</div>
                        <div class="tr-kpi-sub {{ $deltaP > 0 ? 'text-red-600' : ($deltaP < 0 ? 'text-emerald-700' : 'text-slate-500') }}">
                            @if($deltaP > 0)
                                +Rs. {{ number_format($deltaP, 2) }} vs prev
                            @elseif($deltaP < 0)
                                -Rs. {{ number_format(abs($deltaP), 2) }} vs prev
                            @else
                                &mdash; No change
                            @endif
                        </div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#DFC9F5" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#DFC9F5" fill-opacity="0.95"/>
                    </svg>
                </div>

                <div class="tr-kpi-card tr-kpi-sky">
                    <div class="tr-kpi-icon-box"><i class="fa-solid fa-oil-can"></i></div>
                    <div class="tr-kpi-content">
                        <div class="tr-kpi-label">Latest Diesel Rate</div>
                        <div class="tr-kpi-val text-[20px]">{{ $latestD !== null ? 'Rs. ' . number_format($latestD, 2) : '—' }}</div>
                        <div class="tr-kpi-sub {{ $deltaD > 0 ? 'text-red-600' : ($deltaD < 0 ? 'text-emerald-700' : 'text-slate-500') }}">
                            @if($deltaD > 0)
                                +Rs. {{ number_format($deltaD, 2) }} vs prev
                            @elseif($deltaD < 0)
                                -Rs. {{ number_format(abs($deltaD), 2) }} vs prev
                            @else
                                &mdash; No change
                            @endif
                        </div>
                    </div>
                    <svg class="tr-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.65"/>
                        <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.95"/>
                    </svg>
                </div>
            </div>

            <!-- 3. Upper Row: Daily Fuel Rates Table (8 cols) + Add / Update Daily Rate Form (4 cols) -->
            <div class="fr-split-grid">
                <!-- Left: Daily Fuel Rates Table -->
                <div class="fr-card">
                    <div class="fr-section-bar">
                        <div class="fr-tab-left">
                            <div class="fr-curved-tab">
                                <span class="fr-tab-circle"><i class="fa-regular fa-calendar-days"></i></span>
                                <span>Daily Fuel Rates</span>
                            </div>
                            <svg class="fr-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>

                        <div class="fr-bar-right">
                            <form method="GET" action="{{ route('fuel-rates.index') }}" class="flex items-center gap-2">
                                <div class="relative">
                                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[11px]"></i>
                                    <input type="text" name="search" value="{{ $search }}" placeholder="Search Date..."
                                           style="height:31px;width:155px;border-radius:8px;border:1.5px solid #9DC0EC;padding:0 8px 0 26px;font-size:11.5px;font-weight:600;color:#0F172A;">
                                </div>
                            </form>

                            <a href="{{ route('fuel-rates.export', ['search' => $search]) }}"
                               style="height:31px;padding:0 12px;border-radius:8px;background:#16A34A;color:#FFFFFF;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                                <i class="fa-solid fa-file-excel"></i> Export Excel
                            </a>
                            <button type="button" onclick="openViewReportsModal()"
                                    style="height:31px;padding:0 12px;border-radius:8px;background:#DC2626;color:#FFFFFF;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:6px;border:none;cursor:pointer;">
                                <i class="fa-solid fa-file-pdf"></i> Export PDF
                            </button>
                            @if(Auth::user()?->isAdmin())
                                <button type="button" id="frBulkDelBtn" onclick="submitBulkFuelDelete()" disabled
                                        style="height:31px;padding:0 11px;border-radius:8px;background:#B91C1C;color:#FFFFFF;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px;border:none;cursor:not-allowed;opacity:0.45;">
                                    <i class="fa-solid fa-trash-can"></i> Delete Selected (<span id="frSelectedCount">0</span>)
                                </button>
                                <form id="frBulkDelForm" action="{{ route('fuel-rates.bulk-destroy') }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                    <div id="frBulkIdsInputs"></div>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="fr-card-body flex flex-col justify-between gap-3">
                        <div class="tr-table-wrap">
                            <table class="tr-table">
                                <thead>
                                    <tr>
                                        @if(Auth::user()?->isAdmin())
                                            <th style="width:38px;"><input type="checkbox" id="frSelectAll" onclick="toggleAllFuelChecks(this)" title="Select All Rows" style="width:15px;height:15px;accent-color:#1565C0;cursor:pointer;"></th>
                                        @endif
                                        <th style="width:64px;white-space:nowrap;">Sr. No.</th>
                                        <th><i class="fa-regular fa-calendar mr-1 text-blue-700"></i>Date</th>
                                        <th><i class="fa-regular fa-clock mr-1 text-blue-700"></i>Day</th>
                                        <th><i class="fa-solid fa-gas-pump mr-1 text-blue-700"></i>Petrol Rate (Rs.)</th>
                                        <th><i class="fa-solid fa-oil-can mr-1 text-blue-700"></i>Diesel Rate (Rs.)</th>
                                        <th><i class="fa-solid fa-fire-flame-simple mr-1 text-blue-700"></i>CNG Rate (Rs.)</th>
                                        <th><i class="fa-solid fa-signal mr-1 text-blue-700"></i>Status</th>
                                        <th><i class="fa-solid fa-gear mr-1 text-blue-700"></i>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $startSr = $rates->firstItem() ? ($rates->firstItem() - 1) : 0; @endphp
                                    @forelse($rates as $idx => $r)
                                        @php
                                            $sr = $startSr + $idx + 1;
                                            $delFuelFormId = 'del-fuel-row-' . $r->id;
                                        @endphp
                                        <tr>
                                            @if(Auth::user()?->isAdmin())
                                                <td><input type="checkbox" class="fr-row-cb" value="{{ $r->id }}" onchange="updateFuelBulkBar()" style="width:15px;height:15px;accent-color:#DC2626;cursor:pointer;"></td>
                                            @endif
                                            <td class="font-semibold text-slate-700">{{ str_pad((string) $sr, 2, '0', STR_PAD_LEFT) }}</td>
                                            <td class="font-semibold whitespace-nowrap">{{ $r->rate_date->format('d-m-Y') }}</td>
                                            <td>{{ $r->rate_date->format('l') }}</td>
                                            <td class="font-semibold">{{ $r->premier_rate !== null ? number_format((float) $r->premier_rate, 2) : '-' }}</td>
                                            <td class="font-semibold">{{ $r->diesel_rate !== null ? number_format((float) $r->diesel_rate, 2) : '-' }}</td>
                                            <td class="font-semibold">{{ $r->cng_rate !== null ? number_format((float) $r->cng_rate, 2) : '-' }}</td>
                                            <td>
                                                @if($r->is_holiday)
                                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-bold">Holiday</span>
                                                @else
                                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold">Working</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="inline-flex items-center justify-center gap-1.5">
                                                    <button type="button"
                                                            onclick='loadRateIntoForm(@json($r->rate_date->toDateString()), @json($r->premier_rate), @json($r->diesel_rate), @json($r->cng_rate), {{ $r->is_holiday ? "true" : "false" }}, @json($r->remarks ?? ""))'
                                                            class="tr-act-btn tr-act-edit" title="Edit Rate in Form">
                                                        <i class="fa-solid fa-pen text-[11px]"></i>
                                                    </button>
                                                    <form id="{{ $delFuelFormId }}" action="{{ route('fuel-rates.destroy', $r) }}" method="POST" style="display:inline;margin:0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                class="tr-act-btn tr-act-delete"
                                                                title="Delete Rate"
                                                                onclick="const f=document.getElementById('{{ $delFuelFormId }}'); if(typeof window.openConfirmDeleteModal==='function'){window.openConfirmDeleteModal('Are you sure you want to delete fuel rate record for {{ $r->rate_date->format('d-m-Y') }}?',()=>f.submit());}else if(confirm('Are you sure you want to delete this fuel rate record?')){f.submit();}">
                                                            <i class="fa-regular fa-trash-can text-[12px]"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ Auth::user()?->isAdmin() ? 9 : 8 }}" class="py-8 text-slate-500 font-semibold">No fuel rates recorded yet. Add one on the right or import an Excel sheet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <x-erp-pagination :paginator="$rates" label="entries" />
                    </div>
                </div>

                @if(Auth::user()?->isAdmin())
                    <script>
                        function updateFuelBulkBar() {
                            const checked = Array.from(document.querySelectorAll('.fr-row-cb:checked')).map(c => c.value);
                            const allBoxes = document.querySelectorAll('.fr-row-cb');
                            const selectAll = document.getElementById('frSelectAll');
                            if (selectAll) {
                                selectAll.checked = allBoxes.length > 0 && checked.length === allBoxes.length;
                            }
                            const btn = document.getElementById('frBulkDelBtn');
                            const cnt = document.getElementById('frSelectedCount');
                            if (cnt) cnt.textContent = checked.length;
                            if (btn) {
                                btn.disabled = checked.length === 0;
                                btn.style.opacity = checked.length === 0 ? '0.45' : '1';
                                btn.style.cursor = checked.length === 0 ? 'not-allowed' : 'pointer';
                            }
                        }
                        function toggleAllFuelChecks(master) {
                            document.querySelectorAll('.fr-row-cb').forEach(cb => { cb.checked = master.checked; });
                            updateFuelBulkBar();
                        }
                        function submitBulkFuelDelete() {
                            const checked = Array.from(document.querySelectorAll('.fr-row-cb:checked')).map(c => c.value);
                            if (!checked.length) return;
                            const doSubmit = () => {
                                const box = document.getElementById('frBulkIdsInputs');
                                const form = document.getElementById('frBulkDelForm');
                                if (!box || !form) return;
                                box.innerHTML = '';
                                checked.forEach(id => {
                                    const inp = document.createElement('input');
                                    inp.type = 'hidden';
                                    inp.name = 'ids[]';
                                    inp.value = id;
                                    box.appendChild(inp);
                                });
                                form.submit();
                            };
                            if (typeof window.openConfirmDeleteModal === 'function') {
                                window.openConfirmDeleteModal('Are you sure you want to delete ' + checked.length + ' selected fuel rate record(s)?', doSubmit);
                            } else if (confirm('Delete ' + checked.length + ' selected fuel rate record(s)?')) {
                                doSubmit();
                            }
                        }
                    </script>
                @endif

                <!-- Right: Add / Update Daily Rate Form -->
                <div class="fr-card">
                    <div class="fr-section-bar">
                        <div class="fr-tab-left">
                            <div class="fr-curved-tab">
                                <span class="fr-tab-circle"><i class="fa-solid fa-pen-to-square"></i></span>
                                <span>Add / Update Daily Rate</span>
                            </div>
                            <svg class="fr-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>
                    </div>

                    <form action="{{ route('fuel-rates.store') }}" method="POST" id="rate_entry_form" class="fr-card-body flex flex-col justify-between gap-3">
                        @csrf
                        <input type="hidden" name="active_fuel_tab" id="active_fuel_tab_input" value="{{ strtolower($fuelSettings['default_fuel_type'] ?? 'petrol') }}">
                        <div class="space-y-3">
                            <!-- Petrol / Diesel / CNG Exclusive Tabs -->
                            <div class="flex items-center gap-2">
                                <button type="button" id="ftab_petrol" onclick="switchFuelInputTab('petrol')" class="fr-fuel-tab active">
                                    <i class="fa-solid fa-gas-pump"></i> <span>Petrol</span>
                                </button>
                                <button type="button" id="ftab_diesel" onclick="switchFuelInputTab('diesel')" class="fr-fuel-tab">
                                    <i class="fa-solid fa-oil-can"></i> <span>Diesel</span>
                                </button>
                                <button type="button" id="ftab_cng" onclick="switchFuelInputTab('cng')" class="fr-fuel-tab">
                                    <i class="fa-solid fa-fire-flame-simple"></i> <span>CNG</span>
                                </button>
                            </div>

                            <div>
                                <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Date</label>
                                <input type="date" name="rate_date" id="form_rate_date" required value="{{ old('rate_date', date('Y-m-d')) }}" class="fr-input">
                            </div>

                            <div>
                                <div id="wrap_premier_rate">
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Petrol Rate (Rs.)</label>
                                    <input type="number" step="0.01" min="0" name="premier_rate" id="form_premier_rate"
                                           value="{{ old('premier_rate', $latestP) }}" placeholder="e.g. 313.50" class="fr-input">
                                </div>
                                <div id="wrap_diesel_rate" style="display: none;">
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Diesel Rate (Rs.)</label>
                                    <input type="number" step="0.01" min="0" name="diesel_rate" id="form_diesel_rate"
                                           value="{{ old('diesel_rate', $latestD) }}" placeholder="e.g. 341.00" class="fr-input">
                                </div>
                                <div id="wrap_cng_rate" style="display: none;">
                                    <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">CNG Rate (Rs.)</label>
                                    <input type="number" step="0.01" min="0" name="cng_rate" id="form_cng_rate"
                                           value="{{ old('cng_rate', $latestRate?->cng_rate) }}" placeholder="e.g. 210.00" class="fr-input">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Status</label>
                                <div class="flex items-center gap-5 pt-1 text-xs font-bold text-slate-800">
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" name="is_holiday" value="0" id="form_status_working" checked class="accent-blue-600">
                                        <span>Working Day</span>
                                    </label>
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" name="is_holiday" value="1" id="form_status_holiday" class="accent-amber-600">
                                        <span>Holiday</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">Remarks (Optional)</label>
                                <input type="text" name="remarks" id="form_remarks" value="{{ old('remarks') }}"
                                       placeholder="Rate as per official notification" class="fr-input">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-slate-100">
                            <button type="submit"
                                    style="height:38px;border-radius:9px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);border:1px solid #0052B4;color:#FFFFFF;font-size:12.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                                <i class="fa-solid fa-floppy-disk"></i> Save Rate
                            </button>
                            <button type="button" onclick="resetRateForm()"
                                    style="height:38px;border-radius:9px;background:#EFF5FD;border:1.5px solid #C7D9F2;color:#0B2863;font-size:12.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 4. Lower Row: Excel Importer (4 cols) + Preview Panel (5 cols) + Quick Actions (3 cols) -->
            <div class="fr-lower-grid">
                <!-- Excel Importer -->
                <div class="fr-card">
                    <div class="fr-section-bar">
                        <div class="fr-tab-left">
                            <div class="fr-curved-tab">
                                <span class="fr-tab-circle"><i class="fa-solid fa-file-excel"></i></span>
                                <span>Excel Importer</span>
                            </div>
                            <svg class="fr-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>
                        <div class="fr-bar-right">
                            <a href="{{ route('fuel-rates.sample') }}" class="text-[11px] font-extrabold text-blue-700 hover:underline no-underline">Sample Sheet</a>
                        </div>
                    </div>

                    <form action="{{ route('fuel-rates.import.parse') }}" method="POST" enctype="multipart/form-data" class="fr-card-body grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                        @csrf
                        <label for="rate_file_input"
                               class="border-2 border-dashed border-blue-300 bg-blue-50/50 hover:bg-blue-50 rounded-xl p-4 text-center cursor-pointer flex flex-col items-center justify-center gap-1.5">
                            <i class="fa-solid fa-cloud-arrow-up text-2xl text-blue-600"></i>
                            <span class="text-[11px] font-bold text-slate-700">Drag &amp; Drop Excel File or</span>
                            <span class="px-3 py-1.5 rounded-lg bg-[#0866D9] text-white text-[11px] font-bold inline-flex items-center gap-1">
                                <i class="fa-regular fa-folder-open"></i> Browse File
                            </span>
                            <span id="chosen_file_name" class="text-[10px] font-semibold text-slate-500 mt-0.5 truncate max-w-full">Supported: .xlsx, .csv (Max 10 MB)</span>
                            <input type="file" name="rate_file" id="rate_file_input" accept=".xlsx,.csv,.txt" required class="hidden"
                                   onchange="document.getElementById('chosen_file_name').textContent = this.files[0]?.name || 'File ready'">
                        </label>

                        <div class="space-y-2.5 text-xs">
                            <div class="font-extrabold text-[#0B2863]">Import Options</div>
                            <label class="flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" id="opt_update_existing" checked class="accent-blue-600 rounded">
                                <span>Update Existing Records</span>
                            </label>
                            <label class="flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" checked class="accent-blue-600 rounded">
                                <span>Skip Duplicates</span>
                            </label>
                            <label class="flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" checked class="accent-blue-600 rounded">
                                <span>Validate Before Import</span>
                            </label>
                            <button type="submit"
                                    style="width:100%;height:36px;border-radius:9px;background:linear-gradient(180deg,#16A34A 0%,#15803D 100%);color:#FFFFFF;font-size:12px;font-weight:800;border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                                <i class="fa-solid fa-play"></i> Start Import
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Live Import Preview / Validation Queue -->
                <div class="fr-card">
                    <div class="fr-section-bar">
                        <div class="fr-tab-left">
                            <div class="fr-curved-tab">
                                <span class="fr-tab-circle"><i class="fa-solid fa-list-check"></i></span>
                                <span>Import Validation &amp; Preview</span>
                            </div>
                            <svg class="fr-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>
                        @if(!empty($previewRows))
                            <div class="fr-bar-right text-[11px] font-extrabold text-blue-800">
                                Preview ({{ count($previewRows) }} Records)
                            </div>
                        @endif
                    </div>

                    <div class="fr-card-body space-y-2.5">
                        @if(!empty($previewRows))
                            <div id="preview_pane_ok" class="tr-table-wrap max-h-44 overflow-y-auto">
                                <table class="tr-table">
                                    <thead>
                                        <tr>
                                            <th><i class="fa-regular fa-calendar-days text-[#0866D9] mr-1"></i>Date</th>
                                            <th><i class="fa-solid fa-gas-pump text-[#0866D9] mr-1"></i>Petrol Rate</th>
                                            <th><i class="fa-solid fa-oil-can text-[#0866D9] mr-1"></i>Diesel Rate</th>
                                            <th><i class="fa-solid fa-signal text-[#0866D9] mr-1"></i>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(array_slice($previewRows, 0, 50) as $pr)
                                            <tr>
                                                <td class="font-semibold">{{ \Carbon\Carbon::parse($pr['rate_date'])->format('d-m-Y') }}</td>
                                                <td>{{ $pr['premier_rate'] !== null ? number_format($pr['premier_rate'], 2) : '-' }}</td>
                                                <td>{{ $pr['diesel_rate'] !== null ? number_format($pr['diesel_rate'], 2) : '-' }}</td>
                                                <td class="font-bold {{ !empty($pr['is_holiday']) ? 'text-amber-600' : (($pr['status'] ?? '') === 'duplicate_db' ? 'text-blue-700' : 'text-emerald-700') }}">
                                                    {{ !empty($pr['is_holiday']) ? 'Holiday' : (($pr['status'] ?? '') === 'duplicate_db' ? 'Duplicate' : 'OK') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                <span class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold">
                                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $previewStats['duplicate_db_count'] ?? 0 }} Duplicate Date(s) Found
                                </span>
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('fuel-rates.import.cancel') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-slate-700 cursor-pointer">Discard</button>
                                    </form>
                                    <form action="{{ route('fuel-rates.import.confirm') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="update_existing" value="1">
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#16A34A] text-white text-xs font-bold cursor-pointer">Confirm &amp; Save</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="h-full min-h-[148px] flex flex-col items-center justify-center text-center text-xs text-slate-500 gap-2">
                                <i class="fa-solid fa-table text-3xl text-blue-200"></i>
                                <div class="font-bold text-slate-700">Upload an Excel/CSV file on the left to inspect parsed rates &amp; duplicate conflicts here before saving.</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="fr-card">
                    <div class="fr-section-bar">
                        <div class="fr-tab-left">
                            <div class="fr-curved-tab">
                                <span class="fr-tab-circle"><i class="fa-solid fa-bolt"></i></span>
                                <span>Quick Actions</span>
                            </div>
                            <svg class="fr-curved-tab-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>
                    </div>

                    <div class="fr-card-body">
                        <div class="fr-qa-grid">
                            <button type="button" onclick="openViewReportsModal()" class="fr-qa-tile">
                                <span class="fr-cal17-badge" aria-hidden="true">
                                    <span class="fr-cal17-top"></span>
                                    <span class="fr-cal17-body">17</span>
                                </span>
                                <span>View Reports<br>(PDF/Excel)</span>
                            </button>

                            <form action="{{ route('fuel-rates.import.undo') }}" method="POST"
                                  style="display:flex;"
                                  onsubmit="return confirm('Rollback the last Excel fuel rate import?')">
                                @csrf
                                <button type="submit" {{ empty($canUndoImport) ? 'disabled' : '' }}
                                        style="width:100%;"
                                        class="fr-qa-tile {{ empty($canUndoImport) ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    <i class="fa-solid fa-arrows-left-right text-xl text-blue-900"></i>
                                    <span>Undo Import</span>
                                </button>
                            </form>

                            <a href="{{ route('fuel-rates.holidays') }}" class="fr-qa-tile">
                                <i class="fa-solid fa-calendar-check text-xl text-blue-700"></i>
                                <span>Manage<br>Holidays</span>
                            </a>

                            <a href="{{ route('fuel-rates.settings') }}" class="fr-qa-tile">
                                <i class="fa-solid fa-gear text-xl text-blue-700"></i>
                                <span>Settings</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Reports Popup Modal -->
    <div id="view_reports_modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 items-center justify-center p-4" style="backdrop-filter: blur(2px);">
        <div class="bg-white border-2 border-[#1565C0] rounded-2xl max-w-4xl w-full overflow-hidden shadow-2xl" style="background:#FFFFFF;border:2px solid #1565C0;border-radius:16px;">
            <div style="background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; padding: 13px 18px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #003E92;">
                <div style="display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 15px; color: #FFFFFF;">
                    <span style="width: 30px; height: 30px; border-radius: 8px; background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.45); display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-chart-column"></i>
                    </span>
                    <span>View Reports</span>
                </div>
                <button type="button" onclick="closeViewReportsModal()" aria-label="Close modal"
                        style="width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,0.18); border: 1.5px solid rgba(255,255,255,0.65); color: #FFFFFF; font-size: 20px; font-weight: 700; line-height: 1; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">&times;</button>
            </div>

            <div class="p-4 space-y-3" style="padding: 16px;">
                <div style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px;">
                    <div>
                        <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">From Date:</label>
                        <input type="date" id="rep_from_date" value="{{ date('Y-m-01') }}" class="fr-input" style="width: 155px;">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-[#0B2863] mb-1">To Date:</label>
                        <input type="date" id="rep_to_date" value="{{ date('Y-m-t') }}" class="fr-input" style="width: 155px;">
                    </div>
                    <button type="button" onclick="loadFuelReportRows()"
                            style="height:36px;padding:0 16px;border-radius:9px;background:#0866D9;color:#FFFFFF;font-size:12px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-magnifying-glass"></i> Generate Report
                    </button>
                    <button type="button" onclick="window.print()"
                            style="height:36px;padding:0 14px;border-radius:9px;background:#DC2626;color:#FFFFFF;font-size:12px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </button>
                    <button type="button" onclick="exportReportExcel()"
                            style="height:36px;padding:0 14px;border-radius:9px;background:#16A34A;color:#FFFFFF;font-size:12px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-file-excel"></i> Export Excel
                    </button>
                </div>

                <div class="tr-table-wrap max-h-72 overflow-y-auto">
                    <table class="tr-table">
                        <thead>
                            <tr>
                                <th style="width:54px;">#</th>
                                <th><i class="fa-regular fa-calendar-days text-[#0866D9] mr-1"></i>Date</th>
                                <th><i class="fa-regular fa-calendar text-[#0866D9] mr-1"></i>Day</th>
                                <th><i class="fa-solid fa-gas-pump text-[#0866D9] mr-1"></i>Petrol Rate (Rs.)</th>
                                <th><i class="fa-solid fa-oil-can text-[#0866D9] mr-1"></i>Diesel Rate (Rs.)</th>
                                <th><i class="fa-solid fa-fire-flame-simple text-[#0866D9] mr-1"></i>CNG Rate (Rs.)</th>
                                <th><i class="fa-solid fa-signal text-[#0866D9] mr-1"></i>Status</th>
                                <th><i class="fa-regular fa-note-sticky text-[#0866D9] mr-1"></i>Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="rep_table_body">
                            <tr><td colspan="8" class="py-6 text-slate-500">Click Generate Report to load records.</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                    <span id="rep_count_lbl">Showing 0 entries</span>
                    <button type="button" onclick="closeViewReportsModal()" style="padding: 7px 16px; border-radius: 8px; border: 1.5px solid #CBD5E1; background: #F8FAFC; color: #0B2863; font-weight: 700; cursor: pointer;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchFuelInputTab(tab) {
            const activeInp = document.getElementById('active_fuel_tab_input');
            if (activeInp) activeInp.value = tab;

            document.getElementById('ftab_petrol')?.classList.toggle('active', tab === 'petrol');
            document.getElementById('ftab_diesel')?.classList.toggle('active', tab === 'diesel');
            document.getElementById('ftab_cng')?.classList.toggle('active', tab === 'cng');

            const wP = document.getElementById('wrap_premier_rate');
            const wD = document.getElementById('wrap_diesel_rate');
            const wC = document.getElementById('wrap_cng_rate');
            if (wP) wP.style.display = tab === 'petrol' ? 'block' : 'none';
            if (wD) wD.style.display = tab === 'diesel' ? 'block' : 'none';
            if (wC) wC.style.display = tab === 'cng' ? 'block' : 'none';

            if (tab === 'petrol') document.getElementById('form_premier_rate')?.focus();
            else if (tab === 'diesel') document.getElementById('form_diesel_rate')?.focus();
            else document.getElementById('form_cng_rate')?.focus();
        }

        function loadRateIntoForm(isoDate, premier, diesel, cng, isHoliday, remarks) {
            document.getElementById('form_rate_date').value = isoDate || '';
            document.getElementById('form_premier_rate').value = premier ?? '';
            document.getElementById('form_diesel_rate').value = diesel ?? '';
            if (document.getElementById('form_cng_rate')) {
                document.getElementById('form_cng_rate').value = cng ?? '';
            }
            document.getElementById('form_remarks').value = remarks || '';
            document.getElementById(isHoliday ? 'form_status_holiday' : 'form_status_working').checked = true;
            if ((cng !== null && cng !== '') && (premier === null || premier === '') && (diesel === null || diesel === '')) {
                switchFuelInputTab('cng');
            } else if ((diesel !== null && diesel !== '') && (premier === null || premier === '')) {
                switchFuelInputTab('diesel');
            } else {
                switchFuelInputTab('petrol');
            }
            document.getElementById('rate_entry_form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function resetRateForm() {
            document.getElementById('form_rate_date').value = '{{ date("Y-m-d") }}';
            document.getElementById('form_premier_rate').value = '';
            document.getElementById('form_diesel_rate').value = '';
            if (document.getElementById('form_cng_rate')) {
                document.getElementById('form_cng_rate').value = '';
            }
            document.getElementById('form_remarks').value = '';
            document.getElementById('form_status_working').checked = true;
            switchFuelInputTab(@json(strtolower($fuelSettings['default_fuel_type'] ?? 'petrol')));
        }

        document.addEventListener('DOMContentLoaded', function () {
            const defTab = @json(strtolower($fuelSettings['default_fuel_type'] ?? 'petrol'));
            switchFuelInputTab(['petrol', 'diesel', 'cng'].includes(defTab) ? defTab : 'petrol');
        });

        function openViewReportsModal() {
            const m = document.getElementById('view_reports_modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
            loadFuelReportRows();
        }

        function closeViewReportsModal() {
            const m = document.getElementById('view_reports_modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        async function loadFuelReportRows() {
            const fromD = document.getElementById('rep_from_date').value;
            const toD = document.getElementById('rep_to_date').value;
            const tbody = document.getElementById('rep_table_body');
            const lbl = document.getElementById('rep_count_lbl');
            tbody.innerHTML = '<tr><td colspan="8" class="py-5 font-semibold text-slate-500">Loading...</td></tr>';

            try {
                const res = await fetch(`{{ route('fuel-rates.reports') }}?from_date=${encodeURIComponent(fromD)}&to_date=${encodeURIComponent(toD)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                const rows = data.rows || [];
                lbl.textContent = `Showing 1 to ${rows.length} of ${rows.length} entries`;
                if (!rows.length) {
                    tbody.innerHTML = '<tr><td colspan="8" class="py-6 text-slate-500">No fuel rates found in this date range.</td></tr>';
                    return;
                }
                tbody.innerHTML = rows.map(r => `
                    <tr>
                        <td>${r.sr}</td>
                        <td>${r.date}</td>
                        <td>${r.day}</td>
                        <td>${r.premier_rate}</td>
                        <td>${r.diesel_rate}</td>
                        <td>${r.cng_rate ?? '-'}</td>
                        <td><span class="px-2 py-0.5 rounded-full text-[11px] font-bold ${r.status === 'Holiday' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700'}">${r.status}</span></td>
                        <td>${r.remarks}</td>
                    </tr>
                `).join('');
            } catch (e) {
                tbody.innerHTML = '<tr><td colspan="8" class="py-6 text-red-600 font-bold">Failed to load report.</td></tr>';
            }
        }

        function exportReportExcel() {
            const fromD = document.getElementById('rep_from_date').value;
            const toD = document.getElementById('rep_to_date').value;
            window.location.href = `{{ route('fuel-rates.export') }}?from_date=${encodeURIComponent(fromD)}&to_date=${encodeURIComponent(toD)}`;
        }
    </script>
</x-app-layout>
