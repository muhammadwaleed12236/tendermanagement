<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .epr-page,
        .epr-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .epr-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }
        .epr-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            --epr-tab-w: 280px;
        }
        .epr-container {
            max-width: 1380px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .epr-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0px 4px 12px rgba(0, 65, 130, 0.15);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .epr-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .epr-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 900px) {
            .epr-banner-secretariat { display: block; }
        }
        .epr-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .epr-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .epr-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .epr-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .epr-banner-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .epr-banner-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            position: relative;
            z-index: 3;
        }
        .epr-hdr-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 37px;
            padding: 0 15px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.48);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .epr-hdr-btn:hover { background: rgba(255, 255, 255, 0.28); color: #FFFFFF; }
        .epr-hdr-btn-green {
            background: linear-gradient(180deg, #16A34A 0%, #15803D 100%);
            border-color: #22C55E;
        }

        /* 2. 4 LOCK PDF CURVED WAVE KPI CARDS (Sidebar-Aware Grid) */
        .epr-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1200px) {
            .epr-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .epr-kpi-grid { grid-template-columns: 1fr; }
        }
        .epr-kpi-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 14px 22px;
            border-radius: 20px;
            border: 2px solid #5900B8;
            min-height: 102px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        .epr-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 25px;
            pointer-events: none;
            z-index: 1;
        }
        .epr-kpi-ico {
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .epr-kpi-card:hover .epr-kpi-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .epr-kpi-ico i { font-size: 22px; color: #FFFFFF; }
        .epr-kpi-ico svg { width: 25px; height: 25px; display: block; }
        .epr-kpi-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .epr-kpi-lbl { font-size: 14px; font-weight: 700; line-height: 1.2; margin-bottom: 3px; }
        .epr-kpi-val { font-size: 23px; font-weight: 800; color: #111111; line-height: 1.15; }
        .epr-kpi-sub { font-size: 10.5px; font-weight: 600; color: #0B2863; margin-top: 2px; }

        .epr-pal-navy     { background: #EAF0FA; border-color: #173870; }
        .epr-pal-navy .epr-kpi-ico { background: #173870; border-bottom: 4px solid #0b1c3b; box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35); }
        .epr-pal-navy .epr-kpi-lbl, .epr-pal-navy .epr-kpi-wave { color: #173870; }

        .epr-pal-green    { background: #EDF5E9; border-color: #315D32; }
        .epr-pal-green .epr-kpi-ico { background: #315D32; border-bottom: 4px solid #183219; box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35); }
        .epr-pal-green .epr-kpi-lbl, .epr-pal-green .epr-kpi-wave { color: #315D32; }

        .epr-pal-burgundy { background: #FCEBF0; border-color: #881E3F; }
        .epr-pal-burgundy .epr-kpi-ico { background: #881E3F; border-bottom: 4px solid #4c0d21; box-shadow: 0 8px 18px rgba(136, 30, 63, 0.35); }
        .epr-pal-burgundy .epr-kpi-lbl, .epr-pal-burgundy .epr-kpi-wave { color: #881E3F; }

        .epr-pal-cyan     { background: #E4F4F8; border-color: #08718A; }
        .epr-pal-cyan .epr-kpi-ico { background: #08718A; border-bottom: 4px solid #044150; box-shadow: 0 8px 18px rgba(8, 113, 138, 0.35); }
        .epr-pal-cyan .epr-kpi-lbl, .epr-pal-cyan .epr-kpi-wave { color: #08718A; }

        /* 3. LOCKED CURVED TAB CARD (Equal Width) */
        .epr-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .epr-card-strip {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            padding-right: 14px;
            gap: 10px;
            flex-wrap: wrap;
        }
        .epr-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; max-width: 100%; }
        .epr-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            width: var(--epr-tab-w, 280px);
            white-space: nowrap;
        }
        .epr-tab-ico {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .epr-tab-ico i { font-size: 16px; color: #0866D9; }
        .epr-tab-ico svg { width: 20px; height: 20px; display: block; }
        .epr-curved-cap { width: 34px; height: auto; min-height: 48px; flex-shrink: 0; display: block; margin-left: -1px; }

        .epr-filter-body { padding: 14px 16px; display: flex; flex-direction: column; gap: 12px; }
        .epr-filter-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 11px; }
        @media (max-width: 1020px) { .epr-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px)  { .epr-filter-grid { grid-template-columns: 1fr; } }
        .epr-lbl { display: block; font-size: 11.5px; font-weight: 700; color: #0B2863; margin-bottom: 4px; }
        .epr-input, .epr-select {
            width: 100%;
            height: 37px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: #FFFFFF;
            outline: none;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
        }
        .epr-select { font-weight: 600 !important; cursor: pointer; }
        .epr-select option { font-weight: 600; }
        .epr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 18px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .epr-btn-blue { background: linear-gradient(180deg, #1D75F0, #0C52C9); border-color: #0B4AB8; color: #FFFFFF; box-shadow: 0 2px 7px rgba(13, 82, 201, 0.22); }
        .epr-btn-white { background: #FFFFFF; border-color: #CBD5E1; color: #0B2863; }
        .epr-btn-white:hover { background: #EFF6FF; }

        /* 4. LOCKED ROUNDED MASTER TABLE */
        .epr-table-outer { padding: 12px 14px 14px; }
        .epr-table-scroll {
            overflow-x: auto;
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
        }
        .epr-table-scroll::-webkit-scrollbar { height: 9px; width: 9px; }
        .epr-table-scroll::-webkit-scrollbar-track { background: #EAF2FD; border-radius: 999px; border: 1px solid #CFE3FA; }
        .epr-table-scroll::-webkit-scrollbar-thumb { background: linear-gradient(90deg, #1E6BE3 0%, #0866D9 100%); border-radius: 999px; border: 2px solid #EAF2FD; }
        .epr-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            min-width: 1020px;
            background: #FFFFFF;
        }
        .epr-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 8px;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            text-align: center;
            vertical-align: middle;
            line-height: 1.22;
            white-space: nowrap;
        }
        .epr-table tbody td {
            background: #FFFFFF;
            color: #111111;
            font-size: 12px;
            font-weight: 400;
            padding: 7px 8px;
            text-align: center;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }
        .epr-table tbody tr:hover td { background: #F5F9FF; }
        .epr-table tfoot td {
            background: #E3F2FD;
            color: #0B2863;
            font-size: 12.5px;
            font-weight: 700;
            text-align: center;
            padding: 10px;
            border: 1px solid #C5DDF7;
            border-radius: 6px;
        }
        @media print {
            .epr-no-print { display: none !important; }
            .epr-page { background: #FFFFFF !important; padding: 0 !important; }
            .epr-card, .epr-table-scroll { box-shadow: none !important; }
        }
    </style>

    <div class="epr-page">
        <div class="epr-container">

            {{-- MASTER HEADER BANNER (Locked PDF Standard) --}}
            <div class="epr-banner epr-no-print">
                <svg class="epr-banner-wave" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="epr-banner-secretariat" aria-hidden="true">
                    <svg width="210" height="78" viewBox="0 0 240 86" fill="none">
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <rect x="91" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="101" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="111" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="124" y="51" width="5" height="21" fill="#FFFFFF" />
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

                <div class="epr-banner-left">
                    <div class="epr-banner-icon" aria-hidden="true">
                        <svg width="31" height="31" viewBox="0 0 28 28" fill="none">
                            <path d="M6.5 4.5C6.5 3.67157 7.17157 3 8 3H16L21 8V22C21 22.8284 20.3284 23.5 19.5 23.5H8C7.17157 23.5 6.5 22.8284 6.5 22V4.5Z" fill="#FFFFFF" />
                            <path d="M16 3L21 8H17C16.4477 8 16 7.55228 16 7V3Z" fill="#FFE0B2" />
                            <rect x="9.5" y="10.5" width="7.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="14" width="5.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <circle cx="19.5" cy="19.5" r="5" fill="#FFFFFF" stroke="#FF9800" stroke-width="1.5" />
                            <path d="M17.3 19.5L18.9 21.1L21.9 18.1" stroke="#FF9800" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="epr-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="epr-banner-title">EPADS Reports &amp; Awards</h1>
                        <p class="epr-banner-sub">Comprehensive Audit Reports For Digital e-Procurements, Bid Statuses &amp; Submitted Values</p>
                    </div>
                </div>

                <div class="epr-banner-actions">
                    <a href="{{ route('epads.reports.export', request()->query()) }}" class="epr-hdr-btn epr-hdr-btn-green">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Export CSV / Excel</span>
                    </a>
                    <button type="button" onclick="window.print()" class="epr-hdr-btn">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Print Report</span>
                    </button>
                    <a href="{{ route('epads.index') }}" class="epr-hdr-btn">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/></svg>
                        <span>EPADS Records &amp; Reports</span>
                    </a>
                </div>
            </div>

            <!-- Print Header (Visible Only When Printing) -->
            <div class="hidden print:block pb-4 mb-4 border-b border-slate-300">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-black text-slate-900">EPADS 2.0 Digital Procurement Report</h1>
                        <p class="text-xs text-slate-600 mt-0.5">Generated on {{ date('d F, Y \a\t h:i A') }}</p>
                    </div>
                    <div class="text-right text-xs text-slate-600">
                        <div><strong>Total Records:</strong> {{ $stats['total_count'] }}</div>
                        <div><strong>Total Bid Amount:</strong> PKR {{ number_format($stats['total_bid_amount'], 2) }}</div>
                    </div>
                </div>
            </div>

            {{-- 4 LOCK PDF CURVED WAVE KPI CARDS --}}
            <div class="epr-kpi-grid">
                <div class="epr-kpi-card epr-pal-navy">
                    <div class="epr-kpi-ico" aria-hidden="true"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="epr-kpi-body">
                        <div class="epr-kpi-lbl">Total Records</div>
                        <div class="epr-kpi-val">{{ str_pad($stats['total_count'], 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="epr-kpi-sub">Filtered report count</div>
                    </div>
                    <svg class="epr-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>

                @php
                    $accPct = $stats['total_count'] > 0 ? min(100, round(($stats['accepted_count'] / $stats['total_count']) * 100)) : 0;
                    $rejPct = $stats['total_count'] > 0 ? min(100, round(($stats['rejected_count'] / $stats['total_count']) * 100)) : 0;
                @endphp
                <div class="epr-kpi-card epr-pal-green">
                    <div class="epr-kpi-ico" aria-hidden="true"><i class="fa-solid fa-trophy"></i></div>
                    <div class="epr-kpi-body">
                        <div class="epr-kpi-lbl">Total Accepted</div>
                        <div class="epr-kpi-val">{{ str_pad($stats['accepted_count'], 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="epr-kpi-sub">{{ $accPct }}% Accepted bid count</div>
                    </div>
                    <svg class="epr-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>

                <div class="epr-kpi-card epr-pal-burgundy">
                    <div class="epr-kpi-ico" aria-hidden="true"><i class="fa-solid fa-circle-xmark"></i></div>
                    <div class="epr-kpi-body">
                        <div class="epr-kpi-lbl">Total Rejected</div>
                        <div class="epr-kpi-val">{{ str_pad($stats['rejected_count'], 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="epr-kpi-sub">{{ $rejPct }}% Rejected bid count</div>
                    </div>
                    <svg class="epr-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>

                <div class="epr-kpi-card epr-pal-cyan">
                    <div class="epr-kpi-ico" aria-hidden="true"><i class="fa-solid fa-coins"></i></div>
                    <div class="epr-kpi-body">
                        <div class="epr-kpi-lbl">Total Bid Amount</div>
                        <div class="epr-kpi-val" style="font-size:18px;">PKR {{ number_format($stats['total_bid_amount'], 0) }}</div>
                        <div class="epr-kpi-sub">Sum of filtered bids</div>
                    </div>
                    <svg class="epr-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
            </div>

            {{-- REPORT FILTER CARD (Locked Curved Tab) --}}
            <div class="epr-card epr-no-print">
                <div class="epr-card-strip">
                    <div class="epr-tab-group">
                        <div class="epr-tab">
                            <span class="epr-tab-ico" aria-hidden="true"><i class="fa-solid fa-filter"></i></span>
                            <span>Filter Reports</span>
                        </div>
                        <svg class="epr-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                </div>
                <form method="GET" action="{{ route('epads.reports') }}" class="epr-filter-body">
                    <div class="epr-filter-grid">
                        <div>
                            <label class="epr-lbl">From Date</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="epr-input">
                        </div>
                        <div>
                            <label class="epr-lbl">To Date</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="epr-input">
                        </div>
                        <div>
                            <label class="epr-lbl">Department Name</label>
                            <select name="department_id" class="epr-select">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="epr-lbl">Procurement Type</label>
                            <select name="procurement_type" class="epr-select">
                                <option value="">All Types</option>
                                <option value="Petty Purchase" {{ request('procurement_type') == 'Petty Purchase' ? 'selected' : '' }}>Petty Purchase</option>
                                <option value="Request for Quotation" {{ request('procurement_type') == 'Request for Quotation' ? 'selected' : '' }}>Request for Quotation</option>
                            </select>
                        </div>
                        <div>
                            <label class="epr-lbl">Status</label>
                            <select name="status" class="epr-select">
                                <option value="">All Statuses</option>
                                <option value="Accepted" {{ request('status') == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                    </div>

                    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by items, description, or Ref #..." class="epr-input" style="flex:1; min-width:260px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <button type="submit" class="epr-btn epr-btn-blue">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                                <span>Generate Report</span>
                            </button>
                            <a href="{{ route('epads.reports') }}" class="epr-btn epr-btn-white">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span>Reset</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- REPORT TABLE (Locked Rounded Table Design) --}}
            <div class="epr-card">
                <div class="epr-card-strip epr-no-print">
                    <div class="epr-tab-group">
                        <div class="epr-tab">
                            <span class="epr-tab-ico" aria-hidden="true"><i class="fa-solid fa-list"></i></span>
                            <span>EPADS Report Records</span>
                        </div>
                        <svg class="epr-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                </div>
                <div class="epr-table-outer">
                    <div class="epr-table-scroll">
                        <table class="epr-table">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap;">Sr. No.</th>
                                    <th style="white-space:nowrap;">Ref #</th>
                                    <th style="white-space:nowrap;">Items / Work<br>Description</th>
                                    <th style="white-space:nowrap;">Department<br>Name</th>
                                    <th style="white-space:nowrap;">Procurement<br>Type</th>
                                    <th style="white-space:nowrap;">Closing Date &amp;<br>Time</th>
                                    <th style="white-space:nowrap;">Status</th>
                                    <th style="white-space:nowrap;">Bid Amount<br>(PKR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($epads as $index => $epad)
                                    <tr>
                                        <td style="text-align:center;">{{ $epads->firstItem() + $index }}</td>
                                        <td style="text-align:center;">
                                            @if(!empty($epad->reference_no))
                                                <span style="display:inline-flex; padding:3px 8px; border-radius:6px; background:#EFF6FF; border:1px solid #BFDBFE; color:#0B2863; font-weight:500;">
                                                    {{ $epad->reference_no }}
                                                </span>
                                            @else
                                                <span style="color:#64748B;">Pending Submission</span>
                                            @endif
                                        </td>
                                        <td style="text-align:center;">
                                            <div style="font-weight:500; color:#0F172A;">{{ $epad->title }}</div>
                                            @if(!empty($epad->description) && $epad->description !== $epad->title)
                                                <div style="font-size:11px; color:#64748B; margin-top:2px;">{{ \Illuminate\Support\Str::limit($epad->description, 75) }}</div>
                                            @endif
                                        </td>
                                        <td style="text-align:center;">{{ $epad->department?->name ?: 'General' }}</td>
                                        <td style="text-align:center;">
                                            <span style="display:inline-flex; padding:3px 9px; border-radius:6px; font-size:11px; font-weight:600; background:{{ $epad->category === 'Request for Quotation' ? '#EEF2FF' : '#FFFBEB' }}; color:{{ $epad->category === 'Request for Quotation' ? '#3730A3' : '#92400E' }}; border:1px solid {{ $epad->category === 'Request for Quotation' ? '#C7D2FE' : '#FDE68A' }};">
                                                {{ $epad->category ?: 'Petty Purchase' }}
                                            </span>
                                        </td>
                                        <td style="text-align:center;">
                                            <div>{{ $epad->closing_date ? $epad->closing_date->format('d/m/Y') : '-' }}</div>
                                            <div style="font-size:10.5px; color:#64748B;">{{ $epad->closing_date ? $epad->closing_date->format('h:i A') : '' }}</div>
                                        </td>
                                        <td style="text-align:center;">
                                            @if($epad->isAccepted())
                                                <span style="display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:700; background:#DCFCE7; color:#14532D; border:1px solid #86EFAC;">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="#15803D" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M5 3a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9 6.02 6.02 0 0 0 3 3.9V18H8.5a1.5 1.5 0 0 0-1.5 1.5V21h10v-1.5A1.5 1.5 0 0 0 15.5 18H13v-3.2a6.02 6.02 0 0 0 3-3.9A5 5 0 0 0 20 6V4a1 1 0 0 0-1-1H5zm0 2h2v3.9A3.001 3.001 0 0 1 5 6V5zm14 0v1a3.001 3.001 0 0 1-2 2.9V5h2zm-7 .4 1.02 2.07 2.28.33-1.65 1.61.39 2.27L12 10.6l-2.04 1.08.39-2.27L8.7 7.8l2.28-.33L12 5.4z"/></svg>
                                                    <span>Accepted</span>
                                                </span>
                                            @else
                                                <span style="display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; background:#FEF2F2; color:#B91C1C; border:1px solid #FCA5A5;">
                                                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    <span>Rejected</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align:center; font-weight:500;">
                                            PKR {{ number_format((float) $epad->budget, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" style="padding:26px; text-align:center; color:#64748B;">
                                            No ePads records match the selected filter criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($epads->isNotEmpty())
                                <tfoot>
                                    <tr>
                                        <td colspan="4" style="text-align:center;">
                                            Total Records: {{ $stats['total_count'] }} &nbsp;|&nbsp;
                                            <span style="color:#166534;">Accepted: {{ $stats['accepted_count'] }}</span> &nbsp;|&nbsp;
                                            <span style="color:#B91C1C;">Rejected: {{ $stats['rejected_count'] }}</span>
                                        </td>
                                        <td colspan="3" style="text-align:center;">Total Filtered Bid Value:</td>
                                        <td style="text-align:center; background:#DCFCE7; color:#14532D;">PKR {{ number_format($stats['total_bid_amount'], 2) }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                    <div class="epr-no-print" style="margin-top:12px;">
                        <x-erp-pagination :paginator="$epads" label="records" extraClass="epr-no-print" />
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
