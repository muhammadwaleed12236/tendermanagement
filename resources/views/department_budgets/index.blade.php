<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .dba-shell,
        .dba-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            box-sizing: border-box;
        }
        .dba-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }
        .dba-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 40px;
            color: #0b2863;
            overflow-x: clip;
        }
        .dba-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .dba-alert-success {
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            color: #14532D;
            border-radius: 12px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .dba-alert-error {
            background: #FEF2F2;
            border: 1.5px solid #FCA5A5;
            color: #991B1B;
            border-radius: 12px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .dba-banner {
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
        .dba-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .dba-banner-secretariat {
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
            .dba-banner-secretariat { display: block; }
        }
        .dba-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .dba-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 23px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .dba-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .dba-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }
        .dba-subtitle {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .dba-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }
        .dba-banner-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 15px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            color: #0052B4;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
            cursor: pointer;
            transition: background 0.14s ease, transform 0.12s ease;
        }
        .dba-banner-btn:hover { background: #EFF6FF; transform: translateY(-1px); }

        /* 2. TOOLBAR BAR (Search, Status, Sort, Grid/List Toggle, + Import Budget, Doc/Releases Icon) */
        .dba-toolbar-card {
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 14px;
            padding: 12px 14px;
            box-shadow: 0 3px 10px rgba(21, 101, 192, 0.08);
        }
        .dba-controls-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .dba-controls-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            flex: 1 1 auto;
        }
        .dba-controls-right {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }
        .dba-search-wrap {
            position: relative;
            width: 280px;
            max-width: 100%;
            flex: 1 1 230px;
        }
        .dba-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #16489E;
            pointer-events: none;
        }
        .dba-search-input {
            width: 100%;
            height: 40px;
            padding: 0 12px 0 36px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #0B2863;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
            outline: none;
        }
        .dba-search-input::placeholder { color: #64748B; font-weight: 500; }
        .dba-search-input:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }

        /* Custom downward flush-aligned filter dropdowns */
        .dba-cselect { position: relative; min-width: 195px; }
        .dba-cselect-sort { min-width: 255px; }
        .dba-cselect-btn {
            width: 100%;
            height: 40px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0B2863;
            padding: 0 12px;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            text-align: left;
            cursor: pointer;
        }
        .dba-cselect-btn span.dba-cselect-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
        }
        .dba-cselect.open .dba-cselect-btn,
        .dba-cselect-btn:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .dba-cselect-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            min-width: 100%;
            width: max-content;
            max-width: 320px;
            max-height: 260px;
            overflow-y: auto;
            background: #FFFFFF;
            border: 1.5px solid #7CA9E6;
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(15, 41, 74, 0.18);
            padding: 4px 0;
            z-index: 80;
        }
        .dba-cselect.open .dba-cselect-menu { display: block; }
        .dba-cselect-opt {
            display: block;
            width: 100%;
            text-align: left;
            padding: 7px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0F172A;
            background: transparent;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .dba-cselect-opt:hover { background: #EFF6FF; color: #0B2863; }
        .dba-cselect-opt.is-selected { background: #0A58CA; color: #FFFFFF; }

        .dba-btn-reset {
            height: 40px;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #F8FBFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            text-decoration: none;
        }
        .dba-btn-reset:hover { background: #EFF6FF; }

        .dba-toggle-group {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            padding: 3px;
            height: 40px;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
        }
        .dba-toggle-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .dba-toggle-btn.is-active {
            background: linear-gradient(180deg, #1E78F0 0%, #0A54C2 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(10, 84, 194, 0.28);
        }
        .dba-toggle-btn:not(.is-active) {
            background: transparent;
            color: #475569;
        }
        .dba-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            background: linear-gradient(180deg, #1E78F0 0%, #0A54C2 100%);
            color: #FFFFFF;
            border: 1.5px solid #0B4AB8;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(10, 84, 194, 0.28);
            cursor: pointer;
            white-space: nowrap;
        }
        .dba-btn-primary:hover { filter: brightness(1.06); }
        .dba-btn-doc {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            color: #0052B4;
            font-size: 16px;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
            text-decoration: none;
        }
        .dba-btn-doc:hover { background: #EFF6FF; border-color: #1565C0; }

        /* 3. LOCKED CURVED WAVE 5 KPI CARDS */
        .dba-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1200px) { .dba-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 720px)  { .dba-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 480px)  { .dba-stats-grid { grid-template-columns: 1fr; } }

        .dba-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 14px 14px 18px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 11px;
            border: 2px solid #93C5FD;
            min-height: 104px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.07);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .dba-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(15, 23, 42, 0.11); }
        .dba-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 26px;
            pointer-events: none;
            z-index: 1;
        }
        .dba-kpi-icon {
            position: relative;
            z-index: 2;
            width: 52px;
            height: 52px;
            border-radius: 15px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 24px;
            color: #FFFFFF;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .dba-kpi-card:hover .dba-kpi-icon {
            transform: scale(1.08) rotate(-4deg);
        }
        .dba-kpi-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .dba-kpi-label {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }
        .dba-kpi-val {
            font-size: clamp(14px, 1.22vw, 18.5px);
            font-weight: 800;
            line-height: 1.15;
            margin-top: 3px;
            word-break: break-word;
        }
        .dba-kpi-val-lg {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.1;
            margin-top: 2px;
        }
        .dba-kpi-sub {
            font-size: 11px;
            font-weight: 600;
            margin-top: 3px;
            opacity: 0.85;
        }

        .dba-pal-green  { background: #E9FBF0; border-color: #4ADE80; color: #14532D; }
        .dba-pal-green  .dba-kpi-icon { background: #22C55E; border-bottom: 4px solid #15803D; box-shadow: 0 8px 18px rgba(34, 197, 94, 0.35); }
        .dba-pal-green  .dba-kpi-wave { color: #16A34A; }

        .dba-pal-blue   { background: #EAF3FF; border-color: #60A5FA; color: #0B2863; }
        .dba-pal-blue   .dba-kpi-icon { background: #1D4ED8; border-bottom: 4px solid #07255e; box-shadow: 0 8px 18px rgba(29, 78, 216, 0.35); }
        .dba-pal-blue   .dba-kpi-wave { color: #1D4ED8; }

        .dba-pal-purple { background: #F4ECFF; border-color: #A855F7; color: #4C1D95; }
        .dba-pal-purple .dba-kpi-icon { background: #7C3AED; border-bottom: 4px solid #4c1d95; box-shadow: 0 8px 18px rgba(124, 58, 237, 0.35); }
        .dba-pal-purple .dba-kpi-wave { color: #7C3AED; }

        .dba-pal-navy   { background: #EDF2FF; border-color: #6366F1; color: #1E3A8A; }
        .dba-pal-navy   .dba-kpi-icon { background: #1E40AF; border-bottom: 4px solid #0f215e; box-shadow: 0 8px 18px rgba(30, 64, 175, 0.35); }
        .dba-pal-navy   .dba-kpi-wave { color: #1E40AF; }

        .dba-pal-teal   { background: #E6FAF8; border-color: #2DD4BF; color: #115E59; }
        .dba-pal-teal   .dba-kpi-icon { background: #0D9488; border-bottom: 4px solid #064e3b; box-shadow: 0 8px 18px rgba(13, 148, 136, 0.35); }
        .dba-pal-teal   .dba-kpi-wave { color: #0D9488; }

        /* 4. DEPARTMENT BUDGET SUMMARY CAROUSEL CARDS */
        .dba-cards-section { position: relative; }
        .dba-cards-strip {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding: 3px 2px 6px;
        }
        .dba-cards-strip::-webkit-scrollbar { display: none; }
        .dba-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1200px) { .dba-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px)  { .dba-cards-grid { grid-template-columns: 1fr; } }

        .dba-dept-card {
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-bottom: 3.5px solid #1565C0;
            border-radius: 16px;
            padding: 15px 16px 13px;
            box-shadow: 0 4px 12px rgba(21, 101, 192, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.14s ease, box-shadow 0.14s ease;
        }
        .dba-dept-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(21, 101, 192, 0.14);
        }
        .dba-dept-carousel { flex: 0 0 calc(25% - 10.5px); min-width: 280px; }
        .dba-border-blue   { border-bottom-color: #1D4ED8; }
        .dba-border-purple { border-bottom-color: #7C3AED; }
        .dba-border-cyan   { border-bottom-color: #0891B2; }
        .dba-border-indigo { border-bottom-color: #4338CA; }

        .dba-cc-pill {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 7px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .dba-cc-blue   { background: #E8F1FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
        .dba-cc-purple { background: #F3E8FF; color: #6D28D9; border: 1px solid #DDD6FE; }
        .dba-cc-cyan   { background: #E0F7FA; color: #0E7490; border: 1px solid #A5F3FC; }
        .dba-cc-indigo { background: #E0E7FF; color: #3730A3; border: 1px solid #C7D2FE; }

        .dba-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .dba-status-active   { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .dba-status-over     { background: #FEE2E2; color: #B91C1C; border: 1px solid #FCA5A5; }
        .dba-status-inactive { background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }

        .dba-progress-track {
            width: 100%;
            height: 6px;
            background: #E2E8F0;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 4px;
        }
        .dba-progress-fill { height: 100%; border-radius: 999px; }
        .dba-bar-blue   { background: #2563EB; }
        .dba-bar-green  { background: #16A34A; }
        .dba-bar-orange { background: #F59E0B; }
        .dba-bar-red    { background: #DC2626; }

        .dba-card-footer {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #E8EEF6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .dba-view-link {
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .dba-view-link:hover { color: #0866D9; }

        .dba-carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 20;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            color: #0B2863;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(15, 41, 74, 0.16);
            cursor: pointer;
        }
        .dba-carousel-arrow:hover { background: #EFF6FF; border-color: #1565C0; }
        .dba-carousel-arrow.left { left: -12px; }
        .dba-carousel-arrow.right { right: -12px; }

        /* 5. LOCKED CURVED-TAB SECTION & TABLE (Master PDF Standard) */
        .dba-section-card {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .dba-section-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 16px;
        }
        .dba-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .dba-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            padding: 7px 14px;
            min-width: 280px;
            white-space: nowrap;
        }
        .dba-tab-ico {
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
        .dba-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .dba-strip-right {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
        }
        .dba-per-page-sel {
            height: 32px;
            padding: 0 26px 0 10px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 7px center;
            appearance: none;
            -webkit-appearance: none;
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            cursor: pointer;
        }

        .dba-table-body { padding: 14px 16px 6px; }
        .dba-table-outer {
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            padding: 6px;
            background: #FFFFFF;
            overflow-x: auto;
        }
        .dba-table {
            width: 100%;
            min-width: 1080px;
            border-collapse: separate;
            border-spacing: 3px;
            font-size: 12.5px;
        }
        .dba-table th {
            background: #D6E7FA;
            color: #0B2863;
            font-weight: 700;
            font-size: 12px;
            text-align: center;
            padding: 9px 10px;
            border-radius: 7px;
            border: 1px solid #BBD6F2;
            vertical-align: middle;
        }
        .dba-table td {
            background: #FFFFFF;
            color: #111111;
            font-weight: 500;
            text-align: center;
            padding: 9px 10px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }
        .dba-table tbody tr:hover td { background: #F5F9FF; }
        .dba-table tbody tr.is-overutilized td { background: #FFF1F2; border-color: #FECDD3; }

        /* Circular Lock PDF Action Buttons */
        .dba-act-group { display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
        .dba-circle-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 13.5px;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .dba-circle-btn:hover { transform: scale(1.07); filter: brightness(0.95); }
        .dba-circle-view { background: #DCFCE7; color: #15803D; }
        .dba-circle-edit { background: #FEF9C3; color: #B45309; }

        .dba-pagination-wrap { padding: 12px 16px 16px; }

        /* Import Budget Choice Modal */
        .dba-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.56);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .dba-modal-backdrop.is-open { display: flex; }
        .dba-modal-box {
            width: 100%;
            max-width: 600px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.30);
        }
        .dba-modal-header {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #FFFFFF;
        }
        .dba-modal-body {
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 580px) { .dba-modal-body { grid-template-columns: 1fr; } }
        .dba-opt-bulk,
        .dba-opt-ind {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 18px;
            border-radius: 14px;
            text-decoration: none;
            transition: transform 0.14s ease, box-shadow 0.14s ease;
        }
        .dba-opt-bulk { border: 2px solid #93C5FD; background: linear-gradient(180deg, #EFF6FF 0%, #E0EDFF 100%); }
        .dba-opt-bulk:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(31, 98, 214, 0.18); }
        .dba-opt-bulk-icon {
            width: 46px; height: 46px; border-radius: 12px; background: #0866D9; color: #FFFFFF;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .dba-opt-ind { border: 2px solid #86EFAC; background: linear-gradient(180deg, #ECFDF5 0%, #DCFCE7 100%); }
        .dba-opt-ind:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(21, 128, 61, 0.16); }
        .dba-opt-ind-icon {
            width: 46px; height: 46px; border-radius: 12px; background: #16A34A; color: #FFFFFF;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
    </style>

    <div class="dba-shell"
         x-data="{
            viewMode: 'list',
            importModalOpen: false,
            totalCards: {{ $sortedValues->count() }},
            scrollCarousel(dir) {
                const container = this.$refs.budgetCardStrip;
                if (!container) return;
                const step = container.clientWidth * 0.75;
                container.scrollBy({ left: dir * step, behavior: 'smooth' });
            }
         }">
        <div class="dba-container">

            {{-- 1. MASTER HEADER BANNER (Locked PDF Standard) --}}
            <div class="dba-banner">
                <svg class="dba-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="dba-banner-secretariat" aria-hidden="true">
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

                <div class="dba-banner-left">
                    <div class="dba-banner-icon" aria-hidden="true">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div class="dba-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="dba-title">Department Budget Allocations</h1>
                        <p class="dba-subtitle">Manage departmental budget allocations, cost centers, and disbursement tracking</p>
                    </div>
                </div>

                <div class="dba-banner-actions">
                    <a href="{{ route('releases.index') }}" class="dba-banner-btn">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Budget Releases</span>
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="dba-alert-success">
                    <span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="dba-alert-error">
                    <span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#991B1B;">&times;</button>
                </div>
            @endif

            {{-- 2. TOOLBAR (Exact Image 1 Structure + Downward-Aligned Dropdowns) --}}
            <div class="dba-toolbar-card">
                @php
                    $statusLabels = [
                        'all' => 'Status: All Statuses',
                        'active' => 'Status: Active',
                        'overutilized' => 'Status: Overutilized',
                        'inactive' => 'Status: Inactive',
                    ];
                    $sortLabels = [
                        'budget_desc' => 'Sort by: Annual Budget (High to Low)',
                        'budget_asc' => 'Sort by: Annual Budget (Low to High)',
                        'expenditure_desc' => 'Sort by: Expenditure (High to Low)',
                        'utilization_desc' => 'Sort by: Utilization % (High to Low)',
                        'name_asc' => 'Sort by: Department Name (A-Z)',
                    ];
                    $curStatusLabel = $statusLabels[$status] ?? 'Status: All Statuses';
                    $curSortLabel = $sortLabels[$sort] ?? 'Sort by: Annual Budget (High to Low)';
                @endphp

                <form method="GET" action="{{ route('department-budgets.index') }}" id="dbaFilterForm" class="dba-controls-row">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <input type="hidden" name="status" id="dbaStatusInput" value="{{ $status }}">
                    <input type="hidden" name="sort" id="dbaSortInput" value="{{ $sort }}">

                    <div class="dba-controls-left">
                        <div class="dba-search-wrap">
                            <i class="fa-solid fa-magnifying-glass dba-search-icon" aria-hidden="true"></i>
                            <input type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Search departments or cost center..."
                                   oninput="dbaDebouncedSearch()"
                                   class="dba-search-input">
                        </div>

                        <div class="dba-cselect" id="dbaStatusDrop">
                            <button type="button" class="dba-cselect-btn" onclick="dbaToggleDrop('dbaStatusDrop')" aria-haspopup="listbox" aria-expanded="false">
                                <span class="dba-cselect-text" id="dbaStatusLbl">{{ $curStatusLabel }}</span>
                                <i class="fa-solid fa-chevron-down" style="font-size:11px;"></i>
                            </button>
                            <div class="dba-cselect-menu" role="listbox">
                                @foreach($statusLabels as $sKey => $sLbl)
                                    <button type="button" class="dba-cselect-opt {{ $status === $sKey ? 'is-selected' : '' }}" onclick="dbaPickAndSubmit('dbaStatusInput', '{{ $sKey }}')">{{ $sLbl }}</button>
                                @endforeach
                            </div>
                        </div>

                        <div class="dba-cselect dba-cselect-sort" id="dbaSortDrop">
                            <button type="button" class="dba-cselect-btn" onclick="dbaToggleDrop('dbaSortDrop')" aria-haspopup="listbox" aria-expanded="false">
                                <span class="dba-cselect-text" id="dbaSortLbl">{{ $curSortLabel }}</span>
                                <i class="fa-solid fa-chevron-down" style="font-size:11px;"></i>
                            </button>
                            <div class="dba-cselect-menu" role="listbox">
                                @foreach($sortLabels as $soKey => $soLbl)
                                    <button type="button" class="dba-cselect-opt {{ $sort === $soKey ? 'is-selected' : '' }}" onclick="dbaPickAndSubmit('dbaSortInput', '{{ $soKey }}')">{{ $soLbl }}</button>
                                @endforeach
                            </div>
                        </div>

                        @if($search !== '' || $status !== 'all')
                            <a href="{{ route('department-budgets.index') }}" class="dba-btn-reset">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>

                    <div class="dba-controls-right">
                        <div class="dba-toggle-group">
                            <button type="button" @click="viewMode = 'grid'"
                                    :class="viewMode === 'grid' ? 'is-active' : ''"
                                    class="dba-toggle-btn" title="Grid View">
                                <i class="fa-solid fa-table-cells-large"></i>
                            </button>
                            <button type="button" @click="viewMode = 'list'"
                                    :class="viewMode === 'list' ? 'is-active' : ''"
                                    class="dba-toggle-btn" title="List &amp; Cards View">
                                <i class="fa-solid fa-list"></i>
                            </button>
                        </div>

                        @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                            <a href="{{ route('department-budgets.bulk-import', ['return_to' => request()->getRequestUri()]) }}" class="dba-btn-primary">
                                <i class="fa-solid fa-plus"></i>
                                <span>Import Budget</span>
                            </a>
                        @endif

                        <a href="{{ route('releases.index') }}" class="dba-btn-doc" title="Budget Releases Report">
                            <i class="fa-regular fa-file-lines"></i>
                        </a>
                    </div>
                </form>
            </div>

            {{-- 3. 5 LOCKED CURVED-WAVE KPI SUMMARY CARDS --}}
            <div class="dba-stats-grid">
                <div class="dba-kpi-card dba-pal-green">
                    <div class="dba-kpi-icon" aria-hidden="true"><i class="fa-solid fa-building-columns"></i></div>
                    <div class="dba-kpi-body">
                        <div class="dba-kpi-label">Total Departments</div>
                        <div class="dba-kpi-val-lg">{{ str_pad((string) $totalActiveDepartments, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="dba-kpi-sub">Active Department</div>
                    </div>
                    <svg class="dba-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </div>

                <div class="dba-kpi-card dba-pal-blue">
                    <div class="dba-kpi-icon" aria-hidden="true"><i class="fa-solid fa-wallet"></i></div>
                    <div class="dba-kpi-body">
                        <div class="dba-kpi-label">Original Budget</div>
                        <div class="dba-kpi-val">PKR {{ number_format($totalOriginalBudget, 2) }}</div>
                        <div class="dba-kpi-sub">Allocated budget</div>
                    </div>
                    <svg class="dba-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </div>

                <div class="dba-kpi-card dba-pal-purple">
                    <div class="dba-kpi-icon" aria-hidden="true"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="dba-kpi-body">
                        <div class="dba-kpi-label">Total Expenditure</div>
                        <div class="dba-kpi-val">PKR {{ number_format($totalExpenditure, 2) }}</div>
                        <div class="dba-kpi-sub">Disbursed (Bills)</div>
                    </div>
                    <svg class="dba-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </div>

                <div class="dba-kpi-card dba-pal-navy">
                    <div class="dba-kpi-icon" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="dba-kpi-body">
                        <div class="dba-kpi-label">Total Released Budget</div>
                        <div class="dba-kpi-val">PKR {{ number_format($totalReleasedBudget, 2) }}</div>
                        <div class="dba-kpi-sub">Released Funds</div>
                    </div>
                    <svg class="dba-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </div>

                <div class="dba-kpi-card dba-pal-teal">
                    <div class="dba-kpi-icon" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></div>
                    <div class="dba-kpi-body">
                        <div class="dba-kpi-label">Total Released Balance</div>
                        <div class="dba-kpi-val">PKR {{ number_format($totalReleasedBalance, 2) }}</div>
                        <div class="dba-kpi-sub">Available funds</div>
                    </div>
                    <svg class="dba-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                </div>
            </div>

            {{-- 4. DEPARTMENT BUDGET CARDS CAROUSEL / GRID --}}
            @if($sortedValues->isNotEmpty())
                @php
                    $borderThemes = ['dba-border-blue', 'dba-border-purple', 'dba-border-cyan', 'dba-border-indigo'];
                    $pillThemes = ['dba-cc-blue', 'dba-cc-purple', 'dba-cc-cyan', 'dba-cc-indigo'];
                @endphp

                <div class="dba-cards-section">
                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(-1)" class="dba-carousel-arrow left" aria-label="Previous departments">
                        <i class="fa-solid fa-chevron-left" style="font-size:13px;"></i>
                    </button>

                    <div x-ref="budgetCardStrip" :class="viewMode === 'grid' ? 'dba-cards-grid' : 'dba-cards-strip'">
                        @foreach($sortedValues as $idx => $item)
                            @php
                                $dept = $item['department'];
                                $bClass = $borderThemes[$idx % count($borderThemes)];
                                $pClass = $pillThemes[$idx % count($pillThemes)];
                                $pct = $item['utilization_pct'];
                                $barColor = $pct >= 80 ? 'dba-bar-red' : ($pct >= 20 ? 'dba-bar-orange' : 'dba-bar-green');
                                $pctColor = $pct >= 80 ? '#DC2626' : ($pct >= 20 ? '#D97706' : '#15803D');
                                $currentReturnUrl = request()->getRequestUri();
                                $primaryHeadId = $dept->budgetHeads->sortByDesc('updated_at')->sortByDesc('id')->first()?->id;
                                $showDeptUrl = route('departments.show', ['department' => $dept, 'from' => 'allocations', 'return_to' => $currentReturnUrl]);
                                $editHeadUrl = $primaryHeadId
                                    ? route('department-budgets.edit', ['department' => $dept, 'head_id' => $primaryHeadId, 'return_to' => $currentReturnUrl])
                                    : route('department-budgets.edit', ['department' => $dept, 'return_to' => $currentReturnUrl]);
                            @endphp
                            <div :class="viewMode === 'grid' ? 'dba-dept-card {{ $bClass }}' : 'dba-dept-card dba-dept-carousel {{ $bClass }}'">
                                <div>
                                    <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                                        <span class="dba-cc-pill {{ $pClass }}">Cost Center: {{ $dept->code }}</span>
                                        @if($item['is_overutilized'])
                                            <span class="dba-status-pill dba-status-over">Overutilized</span>
                                        @else
                                            <span class="dba-status-pill {{ $dept->status === 'active' ? 'dba-status-active' : 'dba-status-inactive' }}">
                                                <span style="width:6px; height:6px; border-radius:50%; background:{{ $dept->status === 'active' ? '#16A34A' : '#64748B' }};"></span>
                                                {{ ucfirst($dept->status) }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 style="margin:10px 0 0; font-size:15.5px; font-weight:800; color:#0B2863; line-height:1.3;">
                                        <a href="{{ $showDeptUrl }}" style="color:inherit; text-decoration:none;">{{ $dept->name }}</a>
                                    </h3>

                                    <div style="margin-top:9px; display:flex; flex-direction:column; gap:4px; font-size:12px; color:#475569;">
                                        <div>Contact Person: <strong style="color:#0F172A;">{{ $dept->head_of_department ?: 'Unassigned' }}</strong></div>
                                        <div>Contact No: <strong style="color:#0F172A;">{{ $dept->contact_no ?: 'N/A' }}</strong></div>
                                        <div>Office Location: <strong style="color:#0F172A;">{{ $dept->city ?: 'N/A' }}</strong></div>
                                    </div>

                                    <div style="margin-top:11px; padding-top:10px; border-top:1px solid #E8EEF6; display:flex; flex-direction:column; gap:8px;">
                                        <div>
                                            <div style="display:flex; justify-content:space-between; font-size:12px;">
                                                <span style="color:#475569; font-weight:600;">Original Budget:</span>
                                                <strong style="color:#0B2863;">PKR {{ number_format($item['original_budget'], 2) }}</strong>
                                            </div>
                                            <div class="dba-progress-track">
                                                <div class="dba-progress-fill dba-bar-blue" style="width:{{ $item['original_budget'] > 0 ? 100 : 0 }}%;"></div>
                                            </div>
                                        </div>

                                        <div>
                                            <div style="display:flex; justify-content:space-between; font-size:12px;">
                                                <span style="color:#475569; font-weight:600;">Total Expenditure (Bills):</span>
                                                <strong style="color:{{ $pctColor }};">PKR {{ number_format($item['expenditure'], 2) }} ({{ $pct }}%)</strong>
                                            </div>
                                            <div class="dba-progress-track">
                                                <div class="dba-progress-fill {{ $barColor }}" style="width:{{ min(100, $pct) }}%;"></div>
                                            </div>
                                        </div>

                                        <div style="display:flex; justify-content:space-between; font-size:12px; color:#475569;">
                                            <span>Remaining: <strong style="color:#0B2863;">PKR {{ number_format($item['released_balance'], 2) }}</strong></span>
                                            <span style="font-weight:700; color:#334155;">{{ $item['invoices_count'] }} {{ Str::plural('Invoice', $item['invoices_count']) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="dba-card-footer">
                                    <a href="{{ $showDeptUrl }}" class="dba-view-link">
                                        <span>View Details</span>
                                        <i class="fa-solid fa-arrow-right" style="font-size:11px;"></i>
                                    </a>
                                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                        <a href="{{ $editHeadUrl }}" class="dba-circle-btn dba-circle-edit" title="Edit / Release Budget Head">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" x-show="viewMode === 'list' && totalCards > 4" @click="scrollCarousel(1)" class="dba-carousel-arrow right" aria-label="Next departments">
                        <i class="fa-solid fa-chevron-right" style="font-size:13px;"></i>
                    </button>
                </div>
            @endif

            {{-- 5. LOCKED CURVED-TAB SECTION: DEPARTMENT BUDGET ALLOCATIONS TABLE --}}
            <div x-show="viewMode === 'list'" class="dba-section-card">
                <div class="dba-section-strip">
                    <div class="dba-tab-group">
                        <div class="dba-section-tab">
                            <span class="dba-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-table-list"></i>
                            </span>
                            <span>Department Budget Allocations</span>
                        </div>
                        <svg class="dba-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="dba-strip-right">
                        <form method="GET" action="{{ route('department-budgets.index') }}" style="display:flex; align-items:center; gap:7px;">
                            <input type="hidden" name="search" value="{{ $search }}">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <input type="hidden" name="sort" value="{{ $sort }}">
                            <span>Show</span>
                            <select name="per_page" onchange="this.form.submit()" class="dba-per-page-sel">
                                @foreach([10, 25, 50, 100] as $size)
                                    <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
                                @endforeach
                            </select>
                            <span>per page</span>
                        </form>
                    </div>
                </div>

                <div class="dba-table-body">
                    <div class="dba-table-outer">
                        <table class="dba-table">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap;">Sr. No.</th>
                                    <th style="white-space:nowrap;">Cost Center</th>
                                    <th>Department Name</th>
                                    <th>Original Budget<br>(PKR)</th>
                                    <th>Total Expenditure<br>(PKR)</th>
                                    <th>Total Release Budget<br>Balance (PKR)</th>
                                    <th>Utilization</th>
                                    <th>Invoices</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paginatedDepartments as $idx => $item)
                                    @php
                                        $dept = $item['department'];
                                        $sno = ($paginatedDepartments->currentPage() - 1) * $paginatedDepartments->perPage() + $idx + 1;
                                        $pct = $item['utilization_pct'];
                                        $barColor = $pct >= 80 ? 'dba-bar-red' : ($pct >= 20 ? 'dba-bar-orange' : 'dba-bar-green');
                                        $currentReturnUrl = request()->getRequestUri();
                                        $primaryHeadId = $dept->budgetHeads->sortByDesc('updated_at')->sortByDesc('id')->first()?->id;
                                        $showDeptUrl = route('departments.show', ['department' => $dept, 'from' => 'allocations', 'return_to' => $currentReturnUrl]);
                                        $editHeadUrl = $primaryHeadId
                                            ? route('department-budgets.edit', ['department' => $dept, 'head_id' => $primaryHeadId, 'return_to' => $currentReturnUrl])
                                            : route('department-budgets.edit', ['department' => $dept, 'return_to' => $currentReturnUrl]);
                                    @endphp
                                    <tr class="{{ $item['is_overutilized'] ? 'is-overutilized' : '' }}">
                                        <td style="font-weight:600; color:#0B2863;">{{ str_pad((string) $sno, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="font-weight:700; color:#0B2863;">{{ $dept->code }}</td>
                                        <td style="font-weight:600; color:#0B2863;">
                                            <a href="{{ $showDeptUrl }}" style="color:inherit; text-decoration:none;">
                                                {{ $dept->name }}
                                            </a>
                                        </td>
                                        <td style="font-weight:600;">{{ number_format($item['original_budget'], 2) }}</td>
                                        <td style="font-weight:600;">{{ number_format($item['expenditure'], 2) }}</td>
                                        <td style="font-weight:700; color:#0B2863;">{{ number_format($item['released_balance'], 2) }}</td>
                                        <td style="min-width:155px;">
                                            <div style="display:flex; align-items:center; justify-content:center; gap:8px;">
                                                <div class="dba-progress-track" style="margin-top:0; flex:1;">
                                                    <div class="dba-progress-fill {{ $barColor }}" style="width:{{ min(100, $pct) }}%;"></div>
                                                </div>
                                                <span style="font-size:12px; font-weight:700; color:#334155; width:50px;">({{ $pct }}%)</span>
                                            </div>
                                        </td>
                                        <td style="font-weight:600; white-space:nowrap;">{{ $item['invoices_count'] }} {{ Str::plural('Invoice', $item['invoices_count']) }}</td>
                                        <td>
                                            @if($item['is_overutilized'])
                                                <span class="dba-status-pill dba-status-over">Overutilized</span>
                                            @else
                                                <span class="dba-status-pill {{ $dept->status === 'active' ? 'dba-status-active' : 'dba-status-inactive' }}">{{ ucfirst($dept->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dba-act-group">
                                                <a href="{{ $showDeptUrl }}" class="dba-circle-btn dba-circle-view" title="View Details">
                                                    <i class="fa-regular fa-eye"></i>
                                                </a>
                                                @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                                    <a href="{{ $editHeadUrl }}" class="dba-circle-btn dba-circle-edit" title="Edit / Release Individual Budget">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" style="padding:36px 16px; color:#64748B; font-weight:600;">
                                            No department budget allocations found matching your criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- LOCKED PAGINATION WITH PADDING --}}
                <div class="dba-pagination-wrap">
                    <x-erp-pagination :paginator="$paginatedDepartments" label="departments" />
                </div>
            </div>
        </div>

        {{-- IMPORT BUDGET POPUP MODAL --}}
        <div :class="importModalOpen ? 'dba-modal-backdrop is-open' : 'dba-modal-backdrop'"
             @click.self="importModalOpen = false"
             @keydown.escape.window="importModalOpen = false">
            <div class="dba-modal-box">
                <div class="dba-modal-header">
                    <div>
                        <h3 style="margin:0; font-size:16.5px; font-weight:800; color:#FFFFFF;">Import Budget Allocation</h3>
                        <p style="margin:3px 0 0; font-size:12px; color:#DBEAFE;">Choose how you want to import department budget heads</p>
                    </div>
                    <button type="button" @click="importModalOpen = false"
                            style="background:rgba(255,255,255,0.16); border:none; border-radius:8px; width:32px; height:32px; color:#FFFFFF; cursor:pointer; font-size:18px;">
                        &times;
                    </button>
                </div>

                <div class="dba-modal-body">
                    <a href="{{ route('department-budgets.bulk-import', ['return_to' => request()->getRequestUri()]) }}" class="dba-opt-bulk">
                        <div>
                            <div class="dba-opt-bulk-icon"><i class="fa-solid fa-file-excel"></i></div>
                            <h4 style="margin:14px 0 0; font-size:16px; font-weight:800; color:#0B2863;">Bulk Import</h4>
                            <p style="margin:6px 0 0; font-size:12.5px; color:#334155; line-height:1.45;">
                                Import multiple budget heads using Excel copy-paste data.
                            </p>
                        </div>
                        <div style="margin-top:16px; padding-top:11px; border-top:1px solid #BFDBFE; font-size:12.5px; font-weight:800; color:#0866D9;">
                            Open Excel Paste Tool &rarr;
                        </div>
                    </a>

                    <a href="{{ route('department-budgets.individual-import', ['return_to' => request()->getRequestUri()]) }}" class="dba-opt-ind">
                        <div>
                            <div class="dba-opt-ind-icon"><i class="fa-solid fa-file-circle-plus"></i></div>
                            <h4 style="margin:14px 0 0; font-size:16px; font-weight:800; color:#0B2863;">Individual Import</h4>
                            <p style="margin:6px 0 0; font-size:12.5px; color:#334155; line-height:1.45;">
                                Add or release an individual budget allocation head manually.
                            </p>
                        </div>
                        <div style="margin-top:16px; padding-top:11px; border-top:1px solid #86EFAC; font-size:12.5px; font-weight:800; color:#15803D;">
                            Open Allocation Release Form &rarr;
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        var dbaSearchTimer = null;
        function dbaDebouncedSearch() {
            clearTimeout(dbaSearchTimer);
            dbaSearchTimer = setTimeout(function () {
                var f = document.getElementById('dbaFilterForm');
                if (f) f.submit();
            }, 350);
        }

        function dbaToggleDrop(id) {
            document.querySelectorAll('.dba-cselect.open').forEach(function (el) {
                if (el.id !== id) {
                    el.classList.remove('open');
                    var b = el.querySelector('.dba-cselect-btn');
                    if (b) b.setAttribute('aria-expanded', 'false');
                }
            });
            var wrap = document.getElementById(id);
            if (!wrap) return;
            var isOpen = wrap.classList.toggle('open');
            var btn = wrap.querySelector('.dba-cselect-btn');
            if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }

        function dbaPickAndSubmit(inputId, val) {
            var input = document.getElementById(inputId);
            var form = document.getElementById('dbaFilterForm');
            if (input) input.value = val;
            if (form) form.submit();
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.dba-cselect')) {
                document.querySelectorAll('.dba-cselect.open').forEach(function (el) {
                    el.classList.remove('open');
                    var b = el.querySelector('.dba-cselect-btn');
                    if (b) b.setAttribute('aria-expanded', 'false');
                });
            }
        });
    </script>
</x-app-layout>
