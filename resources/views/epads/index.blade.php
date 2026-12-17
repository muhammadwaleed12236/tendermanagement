<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ep-page,
        .ep-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .ep-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }
        .ep-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            --ep-tab-w: 280px;
        }
        .ep-shell {
            max-width: 1380px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .ep-banner {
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
        .ep-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .ep-banner-secretariat {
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
            .ep-banner-secretariat { display: block; }
        }
        .ep-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .ep-banner-icon {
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
        .ep-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .ep-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .ep-banner-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .ep-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            position: relative;
            z-index: 3;
        }
        .ep-btn-create {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 17px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.48);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.15s ease;
            white-space: nowrap;
        }
        .ep-btn-create:hover {
            background: rgba(255, 255, 255, 0.28);
            color: #FFFFFF;
        }

        .ep-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 2. 6 LOCK PDF CURVED WAVE KPI CARDS */
        .ep-kpi-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }
        .ep-kpi-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 11px 17px;
            border-radius: 22px;
            border: 2px solid #5900B8;
            background: #FFFFFF;
            text-decoration: none;
            min-height: 98px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        .ep-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(15, 23, 42, 0.10);
        }
        .ep-kpi-card.is-active {
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.34), 0 8px 18px rgba(15, 23, 42, 0.14);
            transform: translateY(-2px);
        }
        .ep-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 25px;
            pointer-events: none;
            z-index: 1;
        }
        .ep-kpi-blue   { background: #EAF0FA; border-color: #173870; }
        .ep-kpi-green  { background: #EDF5E9; border-color: #315D32; }
        .ep-kpi-amber  { background: #FFF0DF; border-color: #B94E00; }
        .ep-kpi-red    { background: #FCEBF0; border-color: #881E3F; }
        .ep-kpi-purple { background: #F3E8FF; border-color: #5900B8; }
        .ep-kpi-teal   { background: #E4F4F8; border-color: #08718A; }

        .ep-kpi-icon {
            position: relative;
            z-index: 2;
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.16);
        }
        .ep-kpi-icon i { font-size: 22px; color: #FFFFFF; }
        .ep-kpi-icon svg { width: 25px; height: 25px; display: block; }
        .ep-kpi-blue .ep-kpi-icon   { background: #173870; }
        .ep-kpi-green .ep-kpi-icon  { background: #315D32; }
        .ep-kpi-amber .ep-kpi-icon  { background: #B94E00; }
        .ep-kpi-red .ep-kpi-icon    { background: #881E3F; }
        .ep-kpi-purple .ep-kpi-icon { background: #5900B8; }
        .ep-kpi-teal .ep-kpi-icon   { background: #08718A; }

        .ep-kpi-content {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .ep-kpi-label {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 3px;
        }
        .ep-kpi-blue .ep-kpi-label,   .ep-kpi-blue .ep-kpi-wave   { color: #173870; }
        .ep-kpi-green .ep-kpi-label,  .ep-kpi-green .ep-kpi-wave  { color: #315D32; }
        .ep-kpi-amber .ep-kpi-label,  .ep-kpi-amber .ep-kpi-wave  { color: #B94E00; }
        .ep-kpi-red .ep-kpi-label,    .ep-kpi-red .ep-kpi-wave    { color: #881E3F; }
        .ep-kpi-purple .ep-kpi-label, .ep-kpi-purple .ep-kpi-wave { color: #5900B8; }
        .ep-kpi-teal .ep-kpi-label,   .ep-kpi-teal .ep-kpi-wave   { color: #08718A; }
        .ep-kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: #111111;
            line-height: 1.1;
            margin: 2px 0;
        }
        .ep-kpi-teal .ep-kpi-val { font-size: 17px; white-space: nowrap; }

        /* 3. LOCKED CURVED-TAB SECTION CARD (Pages 1-3) */
        .ep-section {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: visible;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .ep-section-bar {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            min-height: 48px;
            padding-right: 14px;
            gap: 10px;
        }
        .ep-tab-group {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
            max-width: 100%;
        }
        .ep-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            line-height: 20px;
            padding: 7px 14px;
            border-top-left-radius: 11px;
            width: var(--ep-tab-w, 280px);
            white-space: nowrap;
        }
        .ep-tab-ico {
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
        .ep-tab-ico i { font-size: 16px; color: #0866D9; }
        .ep-tab-ico svg { width: 20px; height: 20px; display: block; }
        .ep-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        @media (max-width: 640px) {
            .ep-tab-group { width: 100%; }
            .ep-section-tab { width: auto; flex: 1; }
        }

        /* Filter Form */
        .ep-filter-body {
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .ep-filter-row {
            display: grid;
            grid-template-columns: 1.25fr 1.25fr 1fr 1fr 0.95fr 0.95fr;
            gap: 10px;
        }
        .ep-field label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 4px;
        }
        .ep-input,
        .ep-select {
            width: 100%;
            height: 34px;
            border: 1.5px solid #9DC0EC;
            border-radius: 7px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 500;
            color: #0F172A;
            background-color: #FFFFFF;
            outline: none;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
        }
        .ep-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 28px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23334155' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center;
            cursor: pointer;
            font-weight: 600 !important;
        }
        .ep-select option { font-weight: 600; }
        .ep-input:focus,
        .ep-select:focus {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }

        .ep-search-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ep-search-wrap {
            position: relative;
            flex: 1;
        }
        .ep-search-wrap svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            pointer-events: none;
        }
        .ep-search-input {
            width: 100%;
            height: 35px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            padding: 0 12px 0 34px;
            font-size: 12.5px;
            color: #0F172A;
            outline: none;
        }
        .ep-search-input:focus {
            border-color: #0052B4;
            box-shadow: 0 0 0 3px rgba(0, 82, 180, 0.12);
        }
        .ep-btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 35px;
            padding: 0 18px;
            border-radius: 7px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: #0F172A;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .ep-btn-reset:hover { background: #E2E8F0; }
        .ep-btn-search {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 35px;
            padding: 0 22px;
            border-radius: 7px;
            border: none;
            background: linear-gradient(180deg, #1E6BE3 0%, #0052B4 100%);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(0, 82, 180, 0.22);
        }
        .ep-btn-search:hover { background: linear-gradient(180deg, #1D5ED6 0%, #004396 100%); }

        /* Export Dropdown Button */
        .ep-export-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .ep-btn-export {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 34px;
            padding: 0 15px;
            border-radius: 8px;
            border: 1px solid #15803D;
            background: linear-gradient(180deg, #22C55E 0%, #16A34A 100%);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(21, 128, 61, 0.22);
        }
        .ep-export-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 5px);
            width: 190px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.14);
            padding: 5px;
            z-index: 40;
        }
        .ep-export-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #1E293B;
            text-decoration: none;
        }
        .ep-export-item:hover {
            background: #EFF6FF;
            color: #0052B4;
        }

        /* Locked Record List Table (Matching /tenders/reports + Theme Scrollbar) */
        .ep-table-wrap {
            padding: 12px 14px 14px;
        }
        .ep-table-scroll {
            overflow-x: auto;
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
        }
        .ep-table-scroll::-webkit-scrollbar { height: 9px; width: 9px; }
        .ep-table-scroll::-webkit-scrollbar-track {
            background: #EAF2FD;
            border-radius: 999px;
            border: 1px solid #CFE3FA;
        }
        .ep-table-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #1E6BE3 0%, #0866D9 100%);
            border-radius: 999px;
            border: 2px solid #EAF2FD;
        }
        .ep-table-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(90deg, #0052B4 0%, #003A9B 100%);
        }
        .ep-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            min-width: 1080px;
            background: #FFFFFF;
        }
        .ep-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 600;
            padding: 10px 8px;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            text-align: center;
            vertical-align: middle;
            line-height: 1.25;
        }
        .ep-table tbody td {
            background: #FFFFFF;
            color: #111111;
            font-size: 12px;
            font-weight: 400;
            padding: 9px 8px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }
        .ep-table tbody tr:hover td {
            background: #F5F9FF;
        }
        .ep-ref-link {
            color: #0B5ED7;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 2px;
            white-space: nowrap;
        }
        .ep-ref-link:hover { color: #003A9B; }

        /* Document link & icon in column 9 */
        .ep-doc-cell {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
        }
        .ep-doc-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 9.5px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: 0.02em;
        }
        .ep-doc-pdf { background: #DC2626; }
        .ep-doc-zip { background: #D97706; }
        .ep-doc-doc { background: #2563EB; }
        .ep-doc-name {
            color: #0B5ED7;
            font-weight: 600;
            font-size: 11.5px;
            text-decoration: underline;
            max-width: 105px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: inline-block;
        }
        .ep-doc-dl {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #0284C7;
            width: 22px;
            height: 22px;
            border-radius: 5px;
        }
        .ep-doc-dl:hover { background: #E0F2FE; }

        /* Status Badges */
        .ep-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }
        .ep-st-accepted { background: #DCFCE7; color: #14532D; border: 1px solid #86EFAC; box-shadow: 0 1px 3px rgba(22, 101, 52, 0.08); }
        .ep-st-pending { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
        .ep-st-rejected { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
        .ep-st-draft { background: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE; }

        /* Circular Action Buttons (Locked Global Standard matching /tenders/reports) */
        .ep-actions-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .ep-act-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .ep-act-btn svg { width: 15px; height: 15px; display: block; }
        .ep-act-btn:hover { transform: scale(1.07); filter: brightness(0.95); }
        .ep-act-view { background: #DCFCE7; color: #15803D; }
        .ep-act-edit { background: #FEF9C3; color: #B45309; }
        .ep-act-del { background: #FEE2E2; color: #DC2626; }

        /* Pagination Bar (Locked Page 12 Design) */
        .ep-pagi-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
            padding: 10px 14px;
            background: #F8FBFF;
            border: 1.5px solid #E3F2FD;
            border-radius: 10px;
        }
        .ep-pagi-info {
            font-size: 12.5px;
            font-weight: 700;
            color: #111827;
        }
        .ep-pagi-btns {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .ep-pg-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .ep-pg-btn:hover:not(.is-disabled):not(.is-active) { background: #F1F5F9; }
        .ep-pg-btn.is-active {
            background: #1565C0;
            border-color: #1565C0;
            color: #FFFFFF;
        }
        .ep-pg-btn.is-disabled {
            color: #94A3B8;
            background: #F8FAFC;
            pointer-events: none;
        }

        .ep-alert {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
        }
        .ep-alert-ok { background: #ECFDF5; border: 1px solid #86EFAC; color: #166534; }
        .ep-alert-err { background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; }

        @media (max-width: 1180px) {
            .ep-kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .ep-filter-row { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .ep-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .ep-filter-row { grid-template-columns: 1fr; }
            .ep-search-row { flex-direction: column; align-items: stretch; }
        }
    </style>

    <div class="ep-page" x-data="{ exportOpen: false }">
        <div class="ep-shell">

            <!-- Master Header Banner (Locked PDF Standard) -->
            <div class="ep-banner">
                <svg class="ep-banner-wave" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>

                <div class="ep-banner-secretariat" aria-hidden="true">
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

                <div class="ep-banner-left">
                    <div class="ep-banner-icon" aria-hidden="true">
                        <svg width="31" height="31" viewBox="0 0 28 28" fill="none">
                            <path d="M6.5 4.5C6.5 3.67157 7.17157 3 8 3H16L21 8V22C21 22.8284 20.3284 23.5 19.5 23.5H8C7.17157 23.5 6.5 22.8284 6.5 22V4.5Z" fill="#FFFFFF" />
                            <path d="M16 3L21 8H17C16.4477 8 16 7.55228 16 7V3Z" fill="#FFE0B2" />
                            <rect x="9.5" y="10.5" width="7.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <rect x="9.5" y="14" width="5.5" height="1.8" rx="0.9" fill="#FF9800" />
                            <circle cx="19.5" cy="19.5" r="5" fill="#FFFFFF" stroke="#FF9800" stroke-width="1.5" />
                            <path d="M17.3 19.5L18.9 21.1L21.9 18.1" stroke="#FF9800" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="ep-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="ep-banner-title">e-PADS Procurement Records</h1>
                        <p class="ep-banner-sub">Manage, search and track all e-PADS bid submissions &amp; award reports</p>
                    </div>
                </div>

                <div class="ep-banner-actions">
                    <a href="{{ route('epads.reports') }}" class="ep-btn-create">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2z"/></svg>
                        <span>EPADS Reports</span>
                    </a>
                    @if($canEdit)
                        <a href="{{ route('epads.create') }}" class="ep-btn-create">
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m4-4H8"/></svg>
                            <span>Create e-PADS</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="ep-body">
                @if(session('success'))
                    <div class="ep-alert ep-alert-ok">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="ep-alert ep-alert-err">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="ep-alert ep-alert-err">{{ $errors->first() }}</div>
                @endif

                <!-- 6 Lock PDF Curved Wave KPI Cards -->
                <div class="ep-kpi-grid">
                    <a href="{{ route('epads.index', array_filter(request()->except(['card_filter', 'page']))) }}"
                       class="ep-kpi-card ep-kpi-blue {{ empty($cardFilter) ? '' : '' }}">
                        <div class="ep-kpi-icon" aria-hidden="true">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div class="ep-kpi-content">
                            <div class="ep-kpi-label">Total EPADS<br>Records</div>
                            <div class="ep-kpi-val">{{ str_pad((string) ($stats['total_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <svg class="ep-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'accepted' ? null : 'accepted'])) }}"
                       class="ep-kpi-card ep-kpi-green {{ $cardFilter === 'accepted' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon" aria-hidden="true">
                            <i class="fa-solid fa-trophy"></i>
                        </div>
                        <div class="ep-kpi-content">
                            <div class="ep-kpi-label">Accepted /<br>Awarded</div>
                            <div class="ep-kpi-val">{{ str_pad((string) ($stats['accepted_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <svg class="ep-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'under_evaluation' ? null : 'under_evaluation'])) }}"
                       class="ep-kpi-card ep-kpi-amber {{ $cardFilter === 'under_evaluation' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon" aria-hidden="true">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="ep-kpi-content">
                            <div class="ep-kpi-label">Under<br>Evaluation</div>
                            <div class="ep-kpi-val">{{ str_pad((string) ($stats['under_eval_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <svg class="ep-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'rejected' ? null : 'rejected'])) }}"
                       class="ep-kpi-card ep-kpi-red {{ $cardFilter === 'rejected' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon" aria-hidden="true">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                        <div class="ep-kpi-content">
                            <div class="ep-kpi-label">Rejected /<br>Disqualified</div>
                            <div class="ep-kpi-val">{{ str_pad((string) ($stats['rejected_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <svg class="ep-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                    </a>

                    <a href="{{ route('epads.index', array_merge(request()->except('page'), ['card_filter' => $cardFilter === 'pending_docs' ? null : 'pending_docs'])) }}"
                       class="ep-kpi-card ep-kpi-purple {{ $cardFilter === 'pending_docs' ? 'is-active' : '' }}">
                        <div class="ep-kpi-icon" aria-hidden="true">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <div class="ep-kpi-content">
                            <div class="ep-kpi-label">Documents<br>Pending</div>
                            <div class="ep-kpi-val">{{ str_pad((string) ($stats['pending_docs_count'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <svg class="ep-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                    </a>

                    <div class="ep-kpi-card ep-kpi-teal">
                        <div class="ep-kpi-icon" aria-hidden="true">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <div class="ep-kpi-content">
                            <div class="ep-kpi-label">Total Bid Amount<br>(PKR)</div>
                            <div class="ep-kpi-val">{{ number_format($stats['total_bid_amount'], 0) }}</div>
                        </div>
                        <svg class="ep-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                    </div>
                </div>

                <!-- Search & Filter Curved Section -->
                <div class="ep-section">
                    <div class="ep-section-bar">
                        <div class="ep-tab-group">
                            <div class="ep-section-tab">
                                <span class="ep-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-filter"></i>
                                </span>
                                <span>Search &amp; Filter</span>
                            </div>
                            <svg class="ep-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('epads.index') }}" class="ep-filter-body">
                        @if($cardFilter)
                            <input type="hidden" name="card_filter" value="{{ $cardFilter }}">
                        @endif
                        <div class="ep-filter-row">
                            <div class="ep-field">
                                <label>Vendor Name</label>
                                <select name="vendor_id" class="ep-select">
                                    <option value="">-- All Vendors --</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ (string) request('vendor_id') === (string) $company->id ? 'selected' : '' }}>
                                            {{ $company->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>Department Name</label>
                                <select name="department_id" class="ep-select">
                                    <option value="">-- All Departments --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ (string) request('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>Procurement Type</label>
                                <select name="procurement_type" class="ep-select">
                                    <option value="">-- All Types --</option>
                                    @foreach($procurementFilterOptions as $pt)
                                        <option value="{{ $pt }}" {{ request('procurement_type') === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>Bid Status</label>
                                <select name="status" class="ep-select">
                                    <option value="">-- All Status --</option>
                                    <option value="Under Evaluation / Pending" {{ request('status') === 'Under Evaluation / Pending' ? 'selected' : '' }}>Under Evaluation / Pending</option>
                                    <option value="Accepted / Awarded" {{ request('status') === 'Accepted / Awarded' ? 'selected' : '' }}>Accepted / Awarded</option>
                                    <option value="Rejected / Disqualified" {{ request('status') === 'Rejected / Disqualified' ? 'selected' : '' }}>Rejected / Disqualified</option>
                                    <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                            </div>

                            <div class="ep-field">
                                <label>From Date</label>
                                <input type="date" name="date_from" value="{{ request('date_from') }}" class="ep-input">
                            </div>

                            <div class="ep-field">
                                <label>To Date</label>
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="ep-input">
                            </div>
                        </div>

                        <div class="ep-search-row">
                            <div class="ep-search-wrap">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                                <input type="text" name="search" value="{{ request('search') }}" class="ep-search-input"
                                       placeholder="Search by Ref. No. / Bid ID / Vendor / Department / Keywords...">
                            </div>
                            <a href="{{ route('epads.index') }}" class="ep-btn-reset">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span>Reset</span>
                            </a>
                            <button type="submit" class="ep-btn-search">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                                <span>Search</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- e-PADS Record List Curved Section -->
                <div class="ep-section">
                    <div class="ep-section-bar">
                        <div class="ep-tab-group">
                            <div class="ep-section-tab">
                                <span class="ep-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-list"></i>
                                </span>
                                <span>e-PADS Record List</span>
                            </div>
                            <svg class="ep-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>

                        <div class="ep-export-wrap" @click.outside="exportOpen = false">
                            <button type="button" class="ep-btn-export" @click="exportOpen = !exportOpen">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Export</span>
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="ep-export-menu" x-show="exportOpen" x-cloak style="display:none;">
                                <a href="{{ route('epads.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}" class="ep-export-item">
                                    <span>Excel (.xlsx)</span>
                                </a>
                                <a href="{{ route('epads.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="ep-export-item">
                                    <span>CSV (.csv)</span>
                                </a>
                                <a href="{{ route('epads.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" target="_blank" class="ep-export-item">
                                    <span>PDF / Print (A4)</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="ep-table-wrap">
                        <div class="ep-table-scroll">
                            <table class="ep-table">
                                <thead>
                                    <tr>
                                        <th style="width:58px;">Sr. No.</th>
                                        <th style="width:118px;">e-PADS Ref. /<br>Bid ID</th>
                                        <th style="width:135px;">Vendor Name</th>
                                        <th style="width:125px;">Department Name</th>
                                        <th style="width:105px;">Procurement<br>Type</th>
                                        <th style="min-width:210px;">Items / Work Description</th>
                                        <th style="width:105px;">Bid Amount<br>(PKR)</th>
                                        <th style="width:115px;">Closing Date &amp;<br>Time</th>
                                        <th style="width:148px;">Documents</th>
                                        <th style="width:130px;">Bid Status</th>
                                        <th style="width:112px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($epads as $idx => $epad)
                                        @php
                                            $rowNum = ($epads->firstItem() ?? 1) + $idx;
                                            $closing = $epad->displayClosingDate();
                                            $primaryDoc = $epad->primaryDocument();
                                            $extraDocsCount = max(0, $epad->attachments->count() - 1);
                                            $ext = $primaryDoc ? strtoupper($primaryDoc->file_type) : ($epad->letter_of_intent_file ? strtoupper(pathinfo($epad->letter_of_intent_file, PATHINFO_EXTENSION) ?: 'PDF') : '');
                                            $badgeCls = $ext === 'ZIP' ? 'ep-doc-zip' : (in_array($ext, ['DOC', 'DOCX']) ? 'ep-doc-doc' : 'ep-doc-pdf');
                                        @endphp
                                        <tr>
                                            <td style="text-align:center; font-weight:500;">{{ $rowNum }}</td>
                                            <td style="text-align:center;">
                                                <a href="{{ route('epads.show', $epad) }}" class="ep-ref-link">
                                                    {{ $epad->displayRefNo() }}
                                                </a>
                                            </td>
                                            <td style="text-align:center; font-weight:500;">{{ $epad->vendor_name }}</td>
                                            <td style="text-align:center;">{{ $epad->department?->name ?: '—' }}</td>
                                            <td style="text-align:center;">
                                                <div style="font-weight:500; color:#0F172A;">{{ $epad->category ?: '—' }}</div>
                                                @if(!empty($epad->procurement_method) && $epad->procurement_method !== $epad->category)
                                                    <div style="font-size:10.5px; color:#64748B;">{{ $epad->procurement_method }}</div>
                                                @endif
                                            </td>
                                            <td style="text-align:center; line-height:1.35;">{{ \Illuminate\Support\Str::limit($epad->items_description ?: '—', 95) }}</td>
                                            <td style="text-align:center; font-weight:500; color:#0F172A;">{{ number_format((float) ($epad->budget ?? 0), 0) }}</td>
                                            <td style="text-align:center; white-space:nowrap;">
                                                @if($closing)
                                                    <div style="font-weight:600;">{{ $closing->format('d-M-Y') }}</div>
                                                    <div style="font-size:11px; color:#475569;">{{ $closing->format('h:i A') }}</div>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                @if($primaryDoc)
                                                    <div class="ep-doc-cell">
                                                        <span class="ep-doc-badge {{ $badgeCls }}">{{ $ext ?: 'PDF' }}</span>
                                                        <a href="{{ route('epads.attachments.view', [$epad, $primaryDoc]) }}" target="_blank" class="ep-doc-name" title="{{ $primaryDoc->file_name }}">
                                                            {{ $primaryDoc->file_name }}
                                                        </a>
                                                        <a href="{{ route('epads.attachments.download', [$epad, $primaryDoc]) }}" class="ep-doc-dl" title="Download {{ $primaryDoc->file_name }}">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                                                        </a>
                                                    </div>
                                                    @if($extraDocsCount > 0)
                                                        <div style="font-size:10.5px; color:#0B5ED7; font-weight:600; margin-top:2px;">+{{ $extraDocsCount }} more file(s)</div>
                                                    @endif
                                                @elseif(!empty($epad->letter_of_intent_file))
                                                    <div class="ep-doc-cell">
                                                        <span class="ep-doc-badge {{ $badgeCls }}">{{ $ext ?: 'PDF' }}</span>
                                                        <a href="{{ route('epads.download-loi', $epad) }}" class="ep-doc-name">{{ basename($epad->letter_of_intent_file) }}</a>
                                                        <a href="{{ route('epads.download-loi', $epad) }}" class="ep-doc-dl" title="Download Document">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg>
                                                        </a>
                                                    </div>
                                                @else
                                                    <span style="font-size:11px; color:#94A3B8; font-weight:600;">No Document</span>
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                @if($epad->isDraft())
                                                    <span class="ep-status-pill ep-st-draft">
                                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        <span>Draft</span>
                                                    </span>
                                                @elseif($epad->isAccepted())
                                                    <span class="ep-status-pill ep-st-accepted">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#15803D" aria-hidden="true" style="flex-shrink:0;">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5 3a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9 6.02 6.02 0 0 0 3 3.9V18H8.5a1.5 1.5 0 0 0-1.5 1.5V21h10v-1.5A1.5 1.5 0 0 0 15.5 18H13v-3.2a6.02 6.02 0 0 0 3-3.9A5 5 0 0 0 20 6V4a1 1 0 0 0-1-1H5zm0 2h2v3.9A3.001 3.001 0 0 1 5 6V5zm14 0v1a3.001 3.001 0 0 1-2 2.9V5h2zm-7 .4 1.02 2.07 2.28.33-1.65 1.61.39 2.27L12 10.6l-2.04 1.08.39-2.27L8.7 7.8l2.28-.33L12 5.4z"/>
                                                        </svg>
                                                        <span>Accepted /<br>Awarded</span>
                                                    </span>
                                                @elseif($epad->isRejected())
                                                    <span class="ep-status-pill ep-st-rejected">
                                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        <span>Rejected /<br>Disqualified</span>
                                                    </span>
                                                @else
                                                    <span class="ep-status-pill ep-st-pending">
                                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                                        <span>Under<br>Evaluation</span>
                                                    </span>
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                <div class="ep-actions-wrap">
                                                    <a href="{{ route('epads.show', $epad) }}" class="ep-act-btn ep-act-view" title="View Record Details">
                                                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </a>
                                                    @if($canEdit)
                                                        <a href="{{ route('epads.edit', $epad) }}" class="ep-act-btn ep-act-edit" title="Edit Record">
                                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </a>
                                                    @endif
                                                    @if($canDelete)
                                                        <form method="POST" action="{{ route('epads.destroy', $epad) }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete record {{ $epad->displayRefNo() }}? It will be archived safely.');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="ep-act-btn ep-act-del" title="Delete Record">
                                                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" style="text-align:center; padding:28px; color:#64748B; font-weight:600;">
                                                No e-PADS procurement records match your filter criteria.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer (5 per page, Locked Page 12 style) -->
                        <div class="ep-pagi-bar">
                            <div class="ep-pagi-info">
                                @if($epads->total() > 0)
                                    Showing {{ $epads->firstItem() }} to {{ $epads->lastItem() }} of {{ $epads->total() }} records
                                @else
                                    Showing 0 records
                                @endif
                            </div>
                            @if($epads->lastPage() >= 1 && $epads->total() > 0)
                                @php
                                    $cur = $epads->currentPage();
                                    $last = $epads->lastPage();
                                    $startPg = max(1, $cur - 2);
                                    $endPg = min($last, $cur + 2);
                                @endphp
                                <div class="ep-pagi-btns">
                                    <a href="{{ $epads->url(1) }}" class="ep-pg-btn {{ $epads->onFirstPage() ? 'is-disabled' : '' }}" title="First">&laquo;</a>
                                    <a href="{{ $epads->previousPageUrl() ?: '#' }}" class="ep-pg-btn {{ $epads->onFirstPage() ? 'is-disabled' : '' }}" title="Previous">&lsaquo;</a>
                                    @for($p = $startPg; $p <= $endPg; $p++)
                                        <a href="{{ $epads->url($p) }}" class="ep-pg-btn {{ $p === $cur ? 'is-active' : '' }}">{{ $p }}</a>
                                    @endfor
                                    <a href="{{ $epads->nextPageUrl() ?: '#' }}" class="ep-pg-btn {{ !$epads->hasMorePages() ? 'is-disabled' : '' }}" title="Next">&rsaquo;</a>
                                    <a href="{{ $epads->url($last) }}" class="ep-pg-btn {{ !$epads->hasMorePages() ? 'is-disabled' : '' }}" title="Last">&raquo;</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
