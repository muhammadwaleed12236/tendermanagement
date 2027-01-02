<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .tdl-page,
        .tdl-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            box-sizing: border-box;
        }
        .tdl-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }
        .tdl-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            --tdl-tab-w: 280px;
        }
        .tdl-shell {
            max-width: 1380px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .tdl-banner {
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
        .tdl-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .tdl-banner-secretariat {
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
            .tdl-banner-secretariat { display: block; }
        }
        .tdl-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .tdl-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .tdl-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .tdl-banner-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .tdl-banner-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .tdl-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            position: relative;
            z-index: 3;
        }
        .tdl-btn-banner {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 18px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            color: #0052B4;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
            transition: transform 0.12s ease, background 0.12s ease;
        }
        .tdl-btn-banner:hover {
            background: #EFF6FF;
            transform: translateY(-1px);
        }
        .tdl-btn-banner i {
            font-size: 15px;
            color: #0052B4;
        }

        /* 2. 5 SUMMARY CARDS (Sidebar-Aware Balanced Grid + Large Font Awesome Icons) */
        .tdl-cards-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1360px) {
            .tdl-cards-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 780px) {
            .tdl-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 480px) {
            .tdl-cards-grid { grid-template-columns: 1fr; }
        }
        .tdl-stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 10px 14px 16px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 13px;
            border: 2px solid #93C5FD;
            text-decoration: none;
            min-height: 86px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .tdl-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.10);
        }
        .tdl-stat-card.is-active {
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.30), 0 8px 18px rgba(15, 23, 42, 0.12);
            transform: translateY(-2px);
        }
        .tdl-stat-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 18px;
            pointer-events: none;
            z-index: 1;
        }

        .tdl-card-blue   { background: #EAF3FF; border-color: #60A5FA; }
        .tdl-card-green  { background: #E9FBF0; border-color: #4ADE80; }
        .tdl-card-amber  { background: #FFF8E1; border-color: #FBBF24; }
        .tdl-card-purple { background: #F4ECFF; border-color: #A855F7; }
        .tdl-card-red    { background: #FFEBEE; border-color: #F87171; }

        .tdl-card-blue   .tdl-stat-wave { color: #1D4ED8; }
        .tdl-card-green  .tdl-stat-wave { color: #16A34A; }
        .tdl-card-amber  .tdl-stat-wave { color: #D97706; }
        .tdl-card-purple .tdl-stat-wave { color: #7C3AED; }
        .tdl-card-red    .tdl-stat-wave { color: #DC2626; }

        .tdl-stat-icon {
            position: relative;
            z-index: 2;
            width: 50px;
            height: 50px;
            border-radius: 13px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.25);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .tdl-stat-card:hover .tdl-stat-icon {
            transform: scale(1.08) rotate(-4deg);
        }
        .tdl-card-blue   .tdl-stat-icon { background: #CFE2FF; color: #1D4ED8; border-bottom: 4px solid #60A5FA; box-shadow: 0 8px 18px rgba(29, 78, 216, 0.28); }
        .tdl-card-green  .tdl-stat-icon { background: #22C55E; color: #FFFFFF; border-bottom: 4px solid #15803D; box-shadow: 0 8px 18px rgba(22, 163, 74, 0.35); }
        .tdl-card-amber  .tdl-stat-icon { background: #F59E0B; color: #FFFFFF; border-bottom: 4px solid #B45309; box-shadow: 0 8px 18px rgba(217, 119, 6, 0.35); }
        .tdl-card-purple .tdl-stat-icon { background: #7C3AED; color: #FFFFFF; border-bottom: 4px solid #4C1D95; box-shadow: 0 8px 18px rgba(124, 58, 237, 0.35); }
        .tdl-card-red    .tdl-stat-icon { background: #EF4444; color: #FFFFFF; border-bottom: 4px solid #991B1B; box-shadow: 0 8px 18px rgba(220, 38, 38, 0.35); }

        .tdl-stat-body {
            position: relative;
            z-index: 2;
            flex: 1 1 auto;
            min-width: 0;
            text-align: center;
        }
        .tdl-stat-label { font-size: 15.5px; font-weight: 800; color: #0B2863; line-height: 1.25; }
        .tdl-card-green  .tdl-stat-label { color: #14532D; }
        .tdl-card-amber  .tdl-stat-label { color: #78350F; }
        .tdl-card-purple .tdl-stat-label { color: #4C1D95; }
        .tdl-card-red    .tdl-stat-label { color: #991B1B; }

        .tdl-stat-val { font-size: 26px; font-weight: 800; color: #0B2863; line-height: 1.08; margin-top: 2px; text-align: center; }
        .tdl-card-green  .tdl-stat-val { color: #064E3B; }
        .tdl-card-amber  .tdl-stat-val { color: #78350F; }
        .tdl-card-purple .tdl-stat-val { color: #4C1D95; }
        .tdl-card-red    .tdl-stat-val { color: #7F1D1D; }

        .tdl-filter-card {
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 14px;
            padding: 12px 14px;
            box-shadow: 0 3px 10px rgba(21, 101, 192, 0.08);
        }

        /* 3. LOCKED CURVED-TAB SECTION CONTAINER */
        .tdl-section {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: visible;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .tdl-section-bar {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            min-height: 48px;
            padding-right: 16px;
            gap: 10px;
            flex-wrap: wrap;
        }
        .tdl-tab-group {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
            max-width: 100%;
        }
        .tdl-section-tab {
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
            width: var(--tdl-tab-w, 280px);
            white-space: nowrap;
        }
        .tdl-tab-ico {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 17px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .tdl-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        @media (max-width: 640px) {
            .tdl-tab-group { width: 100%; }
            .tdl-section-tab { width: auto; flex: 1; }
        }
        .tdl-section-meta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            padding: 6px 0;
        }
        .tdl-section-meta i { color: #0866D9; font-size: 14px; }

        .tdl-body {
            padding: 16px 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Toolbar */
        .tdl-toolbar {
            display: grid;
            grid-template-columns: auto 1fr 1fr 1fr 1.35fr;
            gap: 10px;
            align-items: center;
        }
        @media (max-width: 1020px) {
            .tdl-toolbar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .tdl-toolbar { grid-template-columns: 1fr; }
        }
        .tdl-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.25);
            white-space: nowrap;
            transition: filter 0.12s ease;
        }
        .tdl-btn-add:hover { filter: brightness(1.06); }
        .tdl-btn-add i { font-size: 14px; }

        .tdl-ctrl-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            border-radius: 10px;
            height: 40px;
            padding: 0 12px;
            transition: border-color 0.14s ease, box-shadow 0.14s ease;
        }
        .tdl-ctrl-wrap:focus-within {
            border-color: #0866D9;
            box-shadow: 0 0 0 3px rgba(8, 102, 217, 0.12);
        }
        .tdl-ctrl-icon {
            color: #0B2863;
            flex-shrink: 0;
            margin-right: 9px;
            font-size: 14px;
        }
        .tdl-select,
        .tdl-search {
            width: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            padding: 0;
        }
        .tdl-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 2px center;
            padding-right: 22px;
            cursor: pointer;
            font-weight: 600 !important;
        }
        .tdl-select option { font-weight: 600; }

        /* LOCKED GLOBAL MASTER TABLE DESIGN (Rounded Outer Border + Separated Cells + Theme Scrollbar) */
        .tdl-table-scroll {
            width: 100%;
            overflow-x: auto;
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            background: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #EAF2FD;
        }
        .tdl-table-scroll::-webkit-scrollbar { height: 9px; width: 9px; }
        .tdl-table-scroll::-webkit-scrollbar-track {
            background: #EAF2FD;
            border-radius: 999px;
            border: 1px solid #CFE3FA;
        }
        .tdl-table-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #1E6BE3 0%, #0866D9 100%);
            border-radius: 999px;
            border: 2px solid #EAF2FD;
        }
        .tdl-table-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(90deg, #0052B4 0%, #003A9B 100%);
        }
        .tdl-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            min-width: 860px;
            background: #FFFFFF;
        }
        .tdl-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12.5px;
            font-weight: 600;
            padding: 11px 10px;
            text-align: center;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            white-space: nowrap;
            vertical-align: middle;
        }
        .tdl-table thead th i {
            margin-right: 5px;
            color: #0866D9;
            font-size: 12.5px;
        }
        .tdl-table thead th.left,
        .tdl-table tbody td.left { text-align: center; }
        .tdl-table tbody td {
            background: #FFFFFF;
            padding: 10px 10px;
            font-size: 13px;
            font-weight: 400;
            color: #111111;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
        }
        .tdl-table tbody tr:hover td { background: #F5F9FF; }

        /* Priority & Status Badges */
        .tdl-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }
        .tdl-badge i { font-size: 12px; }
        .tdl-prio-high   { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
        .tdl-prio-medium { background: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE; }
        .tdl-prio-low    { background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }

        .tdl-st-progress  { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
        .tdl-st-pending   { background: #F3E8FF; color: #6D28D9; border: 1px solid #C4B5FD; }
        .tdl-st-completed { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .tdl-st-overdue   { background: #FEE2E2; color: #B91C1C; border: 1px solid #FCA5A5; }

        /* Borderless Circular Master Action Buttons (Lock PDF) */
        .tdl-act-group { display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
        .tdl-circle-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            font-size: 13.5px;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .tdl-circle-btn:hover { transform: scale(1.07); filter: brightness(0.95); }
        .tdl-circle-view { background: #DBEAFE; color: #1D4ED8; }
        .tdl-circle-rem  { background: #E0F2FE; color: #0284C7; }
        .tdl-circle-edit { background: #FEF9C3; color: #B45309; }
        .tdl-circle-del  { background: #FEE2E2; color: #DC2626; }

        /* Page 12 Locked Pagination */
        .tdl-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            background: #F8FBFF;
            border: 1.5px solid #E3F2FD;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #111827;
        }
        .tdl-pagination { display: inline-flex; align-items: center; gap: 6px; }
        .tdl-pg-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 6px;
            border: 1px solid #D1D5DB;
            background: #FFFFFF;
            color: #374151;
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .tdl-pg-btn:hover { background: #EFF6FF; border-color: #93C5FD; color: #0866D9; }
        .tdl-pg-btn.active { background: #1565C0; border-color: #1565C0; color: #FFFFFF; }
        .tdl-pg-btn.disabled { color: #9CA3AF; background: #F9FAFB; pointer-events: none; }

        .tdl-alert {
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .tdl-alert-ok { background: #ECFDF5; border: 1px solid #86EFAC; color: #14532D; }
        .tdl-alert-warn { background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; }
    </style>

    <div class="tdl-page">
        <div class="tdl-shell">

            {{-- 1. MASTER HEADER BANNER (Lock PDF Standard) --}}
            <div class="tdl-banner">
                <svg class="tdl-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="tdl-banner-secretariat" aria-hidden="true">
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

                <div class="tdl-banner-left">
                    <div class="tdl-banner-icon" aria-hidden="true">
                        <x-master-icon type="todos" />
                    </div>
                    <div class="tdl-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="tdl-banner-title">To-Do List</h1>
                        <p class="tdl-banner-sub">Manage, Track &amp; Prioritize Tasks, Deadlines &amp; Daily Tender Activities</p>
                    </div>
                </div>

                <div class="tdl-banner-actions">
                    <a href="{{ route('todos.create') }}" class="tdl-btn-banner">
                        <i class="fa-solid fa-circle-plus"></i>
                        <span>Add New Task</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="tdl-alert tdl-alert-ok">
                    <span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                </div>
            @endif

            @if(session('warning'))
                <div class="tdl-alert tdl-alert-warn">
                    <span><i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i>{{ session('warning') }}</span>
                </div>
            @endif

            {{-- 2. FOUR SUMMARY CARDS (Large Font Awesome Icons + Lock PDF Wave Cards) --}}
            <div class="tdl-cards-grid">
                <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}"
                   class="tdl-stat-card tdl-card-blue {{ $status === 'all' ? 'is-active' : '' }}">
                    <div class="tdl-stat-icon" aria-hidden="true">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div class="tdl-stat-body">
                        <div class="tdl-stat-label">Total Tasks</div>
                        <div class="tdl-stat-val">{{ str_pad((string) ($counts['all'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tdl-stat-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </a>

                <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'completed'])) }}"
                   class="tdl-stat-card tdl-card-green {{ $status === 'completed' ? 'is-active' : '' }}">
                    <div class="tdl-stat-icon" aria-hidden="true">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="tdl-stat-body">
                        <div class="tdl-stat-label">Completed</div>
                        <div class="tdl-stat-val">{{ str_pad((string) ($counts['completed'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tdl-stat-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </a>

                <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'in_progress'])) }}"
                   class="tdl-stat-card tdl-card-amber {{ $status === 'in_progress' ? 'is-active' : '' }}">
                    <div class="tdl-stat-icon" aria-hidden="true">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <div class="tdl-stat-body">
                        <div class="tdl-stat-label">In Progress</div>
                        <div class="tdl-stat-val">{{ str_pad((string) ($counts['in_progress'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tdl-stat-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </a>

                <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'pending'])) }}"
                   class="tdl-stat-card tdl-card-purple {{ $status === 'pending' ? 'is-active' : '' }}">
                    <div class="tdl-stat-icon" aria-hidden="true">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div class="tdl-stat-body">
                        <div class="tdl-stat-label">Pending</div>
                        <div class="tdl-stat-val">{{ str_pad((string) ($counts['pending'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tdl-stat-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </a>

                <a href="{{ route('todos.index', array_merge(request()->except('status', 'page'), ['status' => 'overdue'])) }}"
                   class="tdl-stat-card tdl-card-red {{ $status === 'overdue' ? 'is-active' : '' }}">
                    <div class="tdl-stat-icon" aria-hidden="true">
                        <i class="fa-solid fa-calendar-xmark"></i>
                    </div>
                    <div class="tdl-stat-body">
                        <div class="tdl-stat-label">Overdue</div>
                        <div class="tdl-stat-val">{{ str_pad((string) ($counts['overdue'] ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <svg class="tdl-stat-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </a>
            </div>

            {{-- TOOLBAR ABOVE TASK REGISTER & LIST (ADD BUTTON + 3 FILTERS + SEARCH) --}}
            <div class="tdl-filter-card">
                <form method="GET" action="{{ route('todos.index') }}" id="tdlFilterForm" class="tdl-toolbar">
                    <a href="{{ route('todos.create') }}" class="tdl-btn-add">
                        <i class="fa-solid fa-plus"></i>
                        <span>Add New Task</span>
                    </a>

                    <div class="tdl-ctrl-wrap">
                        <i class="fa-solid fa-filter tdl-ctrl-icon"></i>
                        <select name="status" class="tdl-select" onchange="this.form.submit()">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                    </div>

                    <div class="tdl-ctrl-wrap">
                        <i class="fa-solid fa-flag tdl-ctrl-icon"></i>
                        <select name="priority" class="tdl-select" onchange="this.form.submit()">
                            <option value="all" {{ $priority === 'all' ? 'selected' : '' }}>All Priority</option>
                            <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>High</option>
                            <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>Low</option>
                        </select>
                    </div>

                    <div class="tdl-ctrl-wrap">
                        <i class="fa-solid fa-layer-group tdl-ctrl-icon"></i>
                        <select name="type" class="tdl-select" onchange="this.form.submit()">
                            <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All Types</option>
                            @foreach($taskTypes as $tKey => $tLabel)
                                <option value="{{ $tKey }}" {{ $type === $tKey ? 'selected' : '' }}>{{ $tLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="tdl-ctrl-wrap">
                        <i class="fa-solid fa-magnifying-glass tdl-ctrl-icon"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search Task..." class="tdl-search" oninput="tdlDebouncedSearch()">
                    </div>
                </form>
            </div>

            {{-- 3. LOCKED CURVED-TAB SECTION: TASK LIST --}}
            <div class="tdl-section">
                <div class="tdl-section-bar">
                    <div class="tdl-tab-group">
                        <div class="tdl-section-tab">
                            <span class="tdl-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-clipboard-list"></i>
                            </span>
                            <span>Task Register &amp; List</span>
                        </div>
                        <svg class="tdl-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:6px 0;">
                        <div class="tdl-section-meta">
                            <i class="fa-solid fa-table-list"></i>
                            <span>Showing {{ $todos->total() }} {{ $todos->total() === 1 ? 'task' : 'tasks' }}</span>
                        </div>
                        @if($todos->count() > 0)
                            <button type="button"
                                    class="erp-bulk-del-btn"
                                    style="height:31px;padding:0 12px;font-size:11.5px;border-radius:8px;"
                                    data-erp-bulk-btn
                                    data-target="#todosListTable"
                                    data-action="{{ route('todos.bulk-destroy') }}"
                                    data-label="task(s)">
                                <i class="fa-solid fa-trash-can"></i>
                                <span class="erp-bulk-btn-label">Bulk Delete</span>
                            </button>
                        @endif
                    </div>
                </div>

                <div class="tdl-body">
                    {{-- TASK TABLE (Lock PDF Rounded #5B9BD5 Style) --}}
                    <div class="tdl-table-scroll">
                        <table id="todosListTable" class="tdl-table">
                            <thead>
                                <tr>
                                    <th class="erp-bulk-cell" style="display:none;width:40px;">
                                        <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                    </th>
                                    <th style="white-space:nowrap;">Sr. No.</th>
                                    <th class="left"><i class="fa-solid fa-list-check"></i>Task / Activity</th>
                                    <th style="width:130px;"><i class="fa-solid fa-layer-group"></i>Task Type</th>
                                    <th style="width:135px;"><i class="fa-solid fa-flag"></i>Priority</th>
                                    <th style="width:145px;"><i class="fa-solid fa-calendar-days"></i>Due Date</th>
                                    <th style="width:155px;"><i class="fa-solid fa-circle-info"></i>Status</th>
                                    <th style="width:140px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todos as $idx => $todo)
                                    @php
                                        $serial = ($todos->firstItem() ?? 1) + $idx;
                                        $effStatus = $todo->effective_status;
                                        $prio = strtolower((string) $todo->priority);
                                    @endphp
                                    <tr>
                                        <td class="erp-bulk-cell" style="display:none;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $todo->id }}">
                                        </td>
                                        <td style="font-weight:600; color:#0B2863;">{{ str_pad((string) $serial, 2, '0', STR_PAD_LEFT) }}</td>

                                        @php
                                            $assignedName = $todo->assignee?->name ?? $todo->creator?->name ?? Auth::user()?->name ?? 'System Admin';
                                            $viewTaskPayload = [
                                                'title' => $todo->title,
                                                'category' => $todo->category_label,
                                                'priority' => ucfirst((string) $todo->priority),
                                                'status' => $effStatus === 'in_progress' ? 'In Progress' : ucfirst((string) $effStatus),
                                                'create_date' => $todo->created_at ? $todo->created_at->format('d-M-Y') : '—',
                                                'due_date' => $todo->due_date ? $todo->due_date->format('d-M-Y') : '—',
                                                'assigned' => $assignedName,
                                                'description' => trim((string) ($todo->description ?? '')) ?: 'No description provided.',
                                                'remarks' => trim((string) ($todo->remarks ?? '')) ?: 'No remarks recorded.',
                                                'edit_url' => route('todos.edit', $todo),
                                            ];
                                            $remTaskPayload = [
                                                'heading' => $effStatus === 'overdue' ? 'Overdue Task' : 'Upcoming Task',
                                                'message' => $todo->title,
                                                'dueDate' => $todo->due_date ? $todo->due_date->format('d M Y') : 'No due date',
                                                'primaryUrl' => route('todos.edit', $todo),
                                                'primaryText' => 'View Task',
                                                'secondaryText' => 'Snooze',
                                            ];
                                        @endphp
                                        <td class="left">
                                            <div style="font-weight:500; color:#0F172A;">{{ $todo->title }}</div>
                                            <div style="font-size:11px; color:#64748B; margin-top:2px;">
                                                <i class="fa-solid fa-user" style="font-size:10px; margin-right:4px; color:#0866D9;"></i>Assigned: {{ $assignedName }}
                                            </div>
                                        </td>

                                        <td>
                                            <span style="padding:3px 9px; border-radius:6px; background:#F1F5F9; border:1px solid #CBD5E1; font-size:11.5px; font-weight:500; color:#334155;">
                                                {{ $todo->category_label }}
                                            </span>
                                        </td>

                                        <td>
                                            @if(in_array($prio, ['high', 'urgent'], true))
                                                <span class="tdl-badge tdl-prio-high">
                                                    <i class="fa-solid fa-angles-up"></i>
                                                    <span>High</span>
                                                </span>
                                            @elseif($prio === 'low')
                                                <span class="tdl-badge tdl-prio-low">
                                                    <i class="fa-solid fa-chevron-down"></i>
                                                    <span>Low</span>
                                                </span>
                                            @else
                                                <span class="tdl-badge tdl-prio-medium">
                                                    <i class="fa-solid fa-equals"></i>
                                                    <span>Medium</span>
                                                </span>
                                            @endif
                                        </td>

                                        <td style="font-weight:500; color:#0F172A;">
                                            {{ $todo->due_date ? $todo->due_date->format('d-M-Y') : '—' }}
                                        </td>

                                        <td>
                                            @if($effStatus === 'completed')
                                                <span class="tdl-badge tdl-st-completed">
                                                    <i class="fa-solid fa-circle-check"></i>
                                                    <span>Completed</span>
                                                </span>
                                            @elseif($effStatus === 'overdue')
                                                <span class="tdl-badge tdl-st-overdue">
                                                    <i class="fa-solid fa-circle-exclamation"></i>
                                                    <span>Overdue</span>
                                                </span>
                                            @elseif($effStatus === 'in_progress')
                                                <span class="tdl-badge tdl-st-progress">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                    <span>In Progress</span>
                                                </span>
                                            @else
                                                <span class="tdl-badge tdl-st-pending">
                                                    <i class="fa-solid fa-clock"></i>
                                                    <span>Pending</span>
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="tdl-act-group">
                                                @if($todo->status !== 'completed')
                                                    <button type="button"
                                                            onclick='window.erpPopup.reminder(@json($remTaskPayload))'
                                                            class="tdl-circle-btn tdl-circle-rem"
                                                            title="Task Reminder">
                                                        <i class="fa-solid fa-bell"></i>
                                                    </button>
                                                @endif

                                                <button type="button"
                                                        onclick='tdlOpenViewModal(@json($viewTaskPayload))'
                                                        class="tdl-circle-btn tdl-circle-view"
                                                        title="View Task Details">
                                                    <i class="fa-solid fa-eye"></i>
                                                </button>

                                                <a href="{{ route('todos.edit', $todo) }}" class="tdl-circle-btn tdl-circle-edit" title="Edit Task">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                <form method="POST" action="{{ route('todos.destroy', $todo) }}" data-confirm-delete="Are you sure you want to delete this record?" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tdl-circle-btn tdl-circle-del" title="Delete Task">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td data-base-colspan="7" colspan="7" style="padding:32px; color:#64748B; font-weight:500;">
                                            <i class="fa-solid fa-folder-open" style="margin-right:6px;"></i>No tasks found matching the selected filters.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- FOOTER & LOCKED PAGINATION --}}
                    <div style="margin-top:12px;">
                        <x-erp-pagination :paginator="$todos" label="tasks" />
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- View Task Details Modal (Full Description & Remarks) --}}
    <div id="tdlViewModal"
         style="display:none;position:fixed;inset:0;z-index:9990;background:rgba(15,23,42,0.58);backdrop-filter:blur(2px);align-items:center;justify-content:center;padding:16px;"
         onclick="if(event.target===this) tdlCloseViewModal()">
        <div style="width:100%;max-width:680px;max-height:90vh;background:#FFFFFF;border-radius:16px;border:2px solid #1565C0;box-shadow:0 24px 48px rgba(11,40,99,0.28);display:flex;flex-direction:column;overflow:hidden;">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);padding:13px 20px;color:#FFFFFF;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <span style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.2);display:inline-flex;align-items:center;justify-content:center;font-size:15px;">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </span>
                    <div>
                        <div style="font-size:15.5px;font-weight:800;">Task Overview &amp; Details</div>
                        <div id="tdl_v_sub" style="font-size:11.5px;color:#DCEEFF;font-weight:600;"></div>
                    </div>
                </div>
                <button type="button" onclick="tdlCloseViewModal()"
                        style="width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.45);background:rgba(255,255,255,0.18);color:#FFFFFF;font-size:17px;font-weight:700;cursor:pointer;">&times;</button>
            </div>
            <div style="padding:18px 20px;overflow-y:auto;background:#F8FBFF;display:flex;flex-direction:column;gap:14px;">
                <div style="background:#FFFFFF;border:1.5px solid #BBD6F2;border-radius:12px;padding:14px 16px;">
                    <div style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;">Task / Activity</div>
                    <div id="tdl_v_title" style="font-size:15px;font-weight:800;color:#0B2863;margin-top:2px;"></div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;background:#FFFFFF;border:1.5px solid #BBD6F2;border-radius:12px;padding:12px 16px;font-size:12.5px;">
                    <div><span style="display:block;font-size:11px;font-weight:700;color:#64748B;">Task Type</span><strong id="tdl_v_category" style="color:#0B2863;"></strong></div>
                    <div><span style="display:block;font-size:11px;font-weight:700;color:#64748B;">Priority</span><strong id="tdl_v_priority" style="color:#0B2863;"></strong></div>
                    <div><span style="display:block;font-size:11px;font-weight:700;color:#64748B;">Status</span><strong id="tdl_v_status" style="color:#0866D9;"></strong></div>
                    <div><span style="display:block;font-size:11px;font-weight:700;color:#64748B;">Create Date</span><strong id="tdl_v_create_date" style="color:#0B2863;"></strong></div>
                    <div><span style="display:block;font-size:11px;font-weight:700;color:#64748B;">Due Date</span><strong id="tdl_v_due_date" style="color:#0B2863;"></strong></div>
                    <div><span style="display:block;font-size:11px;font-weight:700;color:#64748B;">Assigned To</span><strong id="tdl_v_assigned" style="color:#15803D;"></strong></div>
                </div>
                <div style="background:#FFFFFF;border:1.5px solid #93C5FD;border-radius:12px;padding:12px 15px;">
                    <div style="font-size:12px;font-weight:800;color:#0866D9;margin-bottom:5px;"><i class="fa-solid fa-align-left" style="margin-right:6px;"></i>Description / Details</div>
                    <div id="tdl_v_desc" style="font-size:13px;font-weight:500;color:#0F172A;white-space:pre-line;line-height:1.55;"></div>
                </div>
                <div style="background:#FFFFFF;border:1.5px solid #CBD5E1;border-radius:12px;padding:12px 15px;">
                    <div style="font-size:12px;font-weight:800;color:#D97706;margin-bottom:5px;"><i class="fa-solid fa-comment-dots" style="margin-right:6px;"></i>Remarks</div>
                    <div id="tdl_v_remarks" style="font-size:13px;font-weight:500;color:#334155;white-space:pre-line;line-height:1.55;"></div>
                </div>
            </div>
            <div style="padding:12px 20px;background:#FFFFFF;border-top:1.5px solid #BBD6F2;display:flex;justify-content:flex-end;gap:10px;">
                <a id="tdl_v_edit_link" href="#"
                   style="height:36px;padding:0 16px;border-radius:8px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);border:1px solid #0052B4;color:#FFFFFF;font-size:12.5px;font-weight:700;display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                    <i class="fa-solid fa-pen-to-square"></i><span>Edit Task</span>
                </a>
                <button type="button" onclick="tdlCloseViewModal()"
                        style="height:36px;padding:0 16px;border-radius:8px;background:#EFF5FD;border:1.5px solid #C7D9F2;color:#0B2863;font-size:12.5px;font-weight:700;cursor:pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function tdlOpenViewModal(data) {
            document.getElementById('tdl_v_title').textContent = data.title || '—';
            document.getElementById('tdl_v_sub').textContent = (data.category || '') + ' • Assigned to ' + (data.assigned || '');
            document.getElementById('tdl_v_category').textContent = data.category || '—';
            document.getElementById('tdl_v_priority').textContent = data.priority || '—';
            document.getElementById('tdl_v_status').textContent = data.status || '—';
            document.getElementById('tdl_v_create_date').textContent = data.create_date || '—';
            document.getElementById('tdl_v_due_date').textContent = data.due_date || '—';
            document.getElementById('tdl_v_assigned').textContent = data.assigned || '—';
            document.getElementById('tdl_v_desc').textContent = data.description || '—';
            document.getElementById('tdl_v_remarks').textContent = data.remarks || '—';
            document.getElementById('tdl_v_edit_link').href = data.edit_url || '#';
            document.getElementById('tdlViewModal').style.display = 'flex';
        }
        function tdlCloseViewModal() {
            document.getElementById('tdlViewModal').style.display = 'none';
        }

        var tdlTimer = null;
        function tdlDebouncedSearch() {
            clearTimeout(tdlTimer);
            tdlTimer = setTimeout(function () {
                document.getElementById('tdlFilterForm').submit();
            }, 450);
        }
    </script>
</x-app-layout>
