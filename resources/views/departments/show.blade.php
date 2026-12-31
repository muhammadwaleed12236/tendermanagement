<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + DEPARTMENT BUDGET DETAIL VIEW
           ========================================================================= */
        .ds-shell {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0b2863;
            overflow-x: clip;
        }
        .ds-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
        .ds-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands)::before,
        .ds-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands)::after {
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-style: normal !important;
        }
        i.fa-solid::before, i.fa-regular::before, i.fa-brands::before {
            font-style: normal !important;
        }
        .ds-exp-red {
            color: #DC2626 !important;
            font-weight: 700 !important;
        }
        .ds-exp-muted {
            color: #64748B !important;
            font-weight: 700 !important;
        }
        .ds-shell i[class*="fa-"] { line-height: 1; }
        .ds-container {
            max-width: 1380px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Breadcrumb Strip Above Master Banner */
        .ds-top-crumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0B2863;
        }
        .ds-back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #0B2863;
            text-decoration: none;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid #B6D4F6;
            transition: all 0.14s ease;
        }
        .ds-back-link:hover {
            background: #FFFFFF;
            color: #0052B4;
            border-color: #60A5FA;
        }
        .ds-cc-crumb {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            background: #FFFFFF;
            border: 1px solid #B6D4F6;
            color: #0052B4;
        }

        /* Lock PDF Master Header Banner */
        .ds-master-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0px 4px 14px rgba(0, 65, 130, 0.18);
            position: relative;
            overflow: visible;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            z-index: 20;
        }
        .ds-banner-bg {
            position: absolute;
            inset: 0;
            border-radius: 12px;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }
        .ds-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 68%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        .ds-banner-secretariat {
            display: none;
            position: absolute;
            right: 26px;
            bottom: 0;
            z-index: 1;
            opacity: 0.2;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) { .ds-banner-secretariat { display: block; } }

        .ds-banner-left {
            display: flex;
            align-items: center;
            min-width: 0;
            position: relative;
            z-index: 3;
            flex: 1 1 360px;
        }
        .ds-banner-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.18);
        }
        .ds-banner-divider {
            width: 2px;
            height: 46px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .ds-banner-title {
            font-size: 21px;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.25;
            letter-spacing: -0.01em;
        }
        .ds-banner-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 5px;
            font-size: 12.5px;
            font-weight: 500;
            color: #E3F2FD;
        }
        .ds-banner-meta strong { color: #FFFFFF; font-weight: 700; }
        .ds-banner-actions {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
            flex-shrink: 0;
        }
        @media (max-width: 767px) {
            .ds-banner-actions {
                flex-wrap: wrap;
                width: 100%;
            }
        }
        .ds-banner-pill {
            position: relative;
            width: 164px;
            min-width: 164px;
            max-width: 164px;
            flex: 0 0 164px;
            height: 52px;
            padding: 0;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #D3E1F1;
            color: #000000;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
            overflow: visible;
        }
        .ds-banner-pill-body {
            position: relative;
            width: 100%;
            height: 100%;
            min-width: 0;
            text-align: left;
        }
        .ds-banner-pill-lbl {
            position: absolute;
            top: 7px;
            left: 14px;
            right: 28px;
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: #475569;
            text-align: left;
            letter-spacing: 0;
            line-height: 1.1;
            margin: 0;
            pointer-events: none;
            z-index: 2;
            white-space: nowrap;
        }
        .ds-banner-pill-btn {
            text-decoration: none;
            cursor: pointer;
            transition: all 0.14s ease;
        }
        .ds-banner-pill-btn:hover { background: #EFF6FF; transform: translateY(-1px); color: #0052B4; }
        .ds-year-inline-sel {
            width: 100% !important;
            height: 50px !important;
            padding: 22px 30px 6px 14px !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 9px !important;
            background-color: transparent !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2.4' stroke='%230052B4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 12px center !important;
            background-size: 13px 13px !important;
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            color: #000000 !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            text-align: left !important;
            box-shadow: none !important;
            cursor: pointer;
            outline: none !important;
        }
        .ds-year-inline-sel:focus {
            outline: none !important;
            box-shadow: none !important;
        }
        .ds-banner-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 100%;
            background: #FFFFFF;
            border: 1.5px solid #93C5FD;
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.22);
            padding: 4px;
            z-index: 90;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .ds-banner-opt {
            position: relative;
            width: 100%;
            border: none;
            background: transparent;
            color: #0F172A;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            padding: 8px 26px 8px 12px;
            border-radius: 7px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.12s ease, color 0.12s ease;
        }
        .ds-banner-opt i { position: absolute; right: 10px; font-size: 11px; }
        .ds-banner-opt:hover { background: #EFF6FF; color: #0052B4; }
        .ds-banner-opt.is-selected { background: #0066CC; color: #FFFFFF; }

        /* Alerts */
        .ds-alert-success {
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            color: #065F46;
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .ds-alert-error {
            background: #FFF1F2;
            border: 1.5px solid #FDA4AF;
            color: #9F1239;
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        /* 4 KPI Summary Cards (Lock PDF Wave + Circular Progress Ring) */
        .ds-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1240px) { .ds-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px)  { .ds-stats-grid { grid-template-columns: 1fr; } }

        .ds-kpi-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 14px 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border: 2px solid #93C5FD;
            min-height: 104px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.07);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .ds-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(15, 23, 42, 0.11); }
        .ds-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 22px;
            pointer-events: none;
            z-index: 1;
        }
        .ds-kpi-left-wrap {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }
        .ds-kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 19px;
            color: #FFFFFF;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .ds-kpi-card:hover .ds-kpi-icon {
            transform: scale(1.08) rotate(-4deg);
        }
        .ds-kpi-text { min-width: 0; flex: 1; text-align: center; }
        .ds-kpi-title { font-size: 12.5px; font-weight: 700; line-height: 1.2; }
        .ds-kpi-amount { font-size: clamp(14px, 1.18vw, 17.5px); font-weight: 800; line-height: 1.2; margin-top: 3px; word-break: break-word; }
        .ds-kpi-sub { font-size: 11px; font-weight: 600; margin-top: 3px; opacity: 0.88; line-height: 1.25; }

        .ds-ring-wrap { position: relative; z-index: 2; width: 54px; height: 54px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .ds-ring-text { position: absolute; font-size: 11px; font-weight: 800; }

        .ds-pal-blue   { background: #EAF3FF; border-color: #60A5FA; color: #0B2863; }
        .ds-pal-blue   .ds-kpi-icon { background: #1D4ED8; border-bottom: 4px solid #07255e; box-shadow: 0 8px 18px rgba(29, 78, 216, 0.35); }
        .ds-pal-blue   .ds-kpi-wave { color: #1D4ED8; }
        .ds-pal-rose   { background: #FFF1F2; border-color: #FDA4AF; color: #9F1239; }
        .ds-pal-rose   .ds-kpi-icon { background: #E11D48; border-bottom: 4px solid #881337; box-shadow: 0 8px 18px rgba(225, 29, 72, 0.35); }
        .ds-pal-rose   .ds-kpi-wave { color: #E11D48; }
        .ds-pal-royal  { background: #EFF6FF; border-color: #60A5FA; color: #0B2863; }
        .ds-pal-royal  .ds-kpi-icon { background: #0052B4; border-bottom: 4px solid #07255e; box-shadow: 0 8px 18px rgba(0, 82, 180, 0.35); }
        .ds-pal-royal  .ds-kpi-wave { color: #0052B4; }
        .ds-pal-green  { background: #E9FBF0; border-color: #4ADE80; color: #14532D; }
        .ds-pal-green  .ds-kpi-icon { background: #16A34A; border-bottom: 4px solid #064e3b; box-shadow: 0 8px 18px rgba(22, 163, 74, 0.35); }
        .ds-pal-green  .ds-kpi-wave { color: #16A34A; }

        /* Lock PDF Curved-Tab Section Card */
        .ds-lock-section {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .ds-section-strip {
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
        .ds-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; max-width: 100%; }
        .ds-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            padding: 7px 14px;
            min-width: 260px;
            white-space: nowrap;
        }
        .ds-tab-ico {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .ds-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .ds-strip-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
        }
        .ds-substrip {
            padding: 8px 16px;
            background: #FAFCFF;
            border-bottom: 1px solid #E2EBF6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #475569;
            font-weight: 500;
        }

        /* Lock PDF Rounded Separated Center Table */
        .ds-table-body { padding: 12px 14px 14px; }
        .ds-table-outer {
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            padding: 6px;
            background: #FFFFFF;
            overflow-x: auto;
        }
        .ds-lock-table {
            width: 100%;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 3px;
            font-size: 12px;
        }
        .ds-lock-table th {
            background: #D6E7FA;
            color: #0B2863;
            font-weight: 700;
            font-size: 11.5px;
            text-align: center;
            padding: 8px 7px;
            border-radius: 7px;
            border: 1px solid #BBD6F2;
            vertical-align: middle;
            white-space: nowrap;
        }
        .ds-lock-table td {
            background: #FFFFFF;
            color: #111827;
            font-weight: 500;
            text-align: center;
            padding: 8px 7px;
            border-radius: 7px;
            border: 1px solid #E3F2FD;
            vertical-align: middle;
        }
        .ds-lock-table tbody tr:hover td { background: #F4F9FF; }
        .ds-lock-table tfoot td {
            background: #EEF5FF;
            color: #0B2863;
            font-weight: 800;
            font-size: 12.5px;
            text-align: center;
            padding: 10px 10px;
            border-radius: 7px;
            border: 1.5px solid #BFDBFE;
        }
        .ds-lock-table tfoot.ds-total-values td {
            background: #EAF3FF !important;
            color: #0B2863;
            font-weight: 800;
            font-size: 12.5px;
            text-align: center;
            padding: 11px 10px;
            border-radius: 9px;
            border: 1.5px solid #93C5FD;
            box-shadow: 0 2px 6px rgba(21, 101, 192, 0.08);
        }
        .ds-lock-table tfoot.ds-total-values td.ds-total-spacer {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }

        .ds-add-head-grid {
            display: grid;
            grid-template-columns: 105px minmax(220px, 1.85fr) repeat(3, minmax(105px, 1fr)) auto;
            gap: 10px;
            align-items: end;
            width: 100%;
        }
        @media (max-width: 960px) {
            .ds-add-head-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .ds-modal-kpi-row {
            padding: 12px 18px;
            background: #F4F8FF;
            border-bottom: 1.5px solid #B6D4F6;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            flex-shrink: 0;
        }
        @media (max-width: 820px) {
            .ds-modal-kpi-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        /* Pills & Action Buttons (Lock PDF) */
        .ds-qtr-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            background: #E8F1FF;
            color: #0052B4;
            border: 1px solid #BFDBFE;
            white-space: nowrap;
        }
        .ds-status-imported {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            background: #DCFCE7;
            color: #15803D;
            border: 1px solid #86EFAC;
            white-space: nowrap;
        }
        .ds-status-pending {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            background: #F1F5F9;
            color: #64748B;
            border: 1px solid #CBD5E1;
            white-space: nowrap;
        }
        .ds-act-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .ds-act-btn:hover { transform: scale(1.08); filter: brightness(0.95); }
        .ds-act-view { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .ds-act-del  { background: #FEE2E2; color: #DC2626; border: 1px solid #FCA5A5; }

        /* Buttons preserved for modals & toolbar */
        .ds-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 36px;
            padding: 0 15px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.14s ease;
            white-space: nowrap;
        }
        .ds-btn-primary {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%) !important;
            border: 1px solid #00449E !important;
            color: #FFFFFF !important;
            box-shadow: 0 2px 6px rgba(0, 82, 180, 0.28);
        }
        .ds-btn-primary:hover { filter: brightness(1.06); }
        .ds-btn-danger {
            background: #DC2626 !important;
            border: 1px solid #B91C1C !important;
            color: #FFFFFF !important;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.26);
        }
        .ds-btn-danger:hover { background: #B91C1C !important; }
        .ds-btn-white {
            background: #FFFFFF !important;
            border: 1.5px solid #9DC0EC !important;
            color: #0B2863 !important;
        }
        .ds-btn-white:hover { background: #EFF6FF !important; border-color: #1565C0 !important; }

        .ds-cselect-filter {
            height: 34px;
            padding: 0 28px 0 11px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 8px center;
            appearance: none;
            -webkit-appearance: none;
            font-size: 12.5px;
            font-weight: 600;
            color: #0B2863;
            cursor: pointer;
        }

        /* Four-Quarter Summary Footer Pill Bar */
        .ds-summary-footer {
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #F4F8FF;
            border: 1.5px solid #B6D4F6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .ds-foot-pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 800;
            white-space: nowrap;
        }
        .ds-foot-red   { background: #FFE4E6; border: 1px solid #FDA4AF; color: #DC2626; }
        .ds-foot-blue  { background: #DBEAFE; border: 1px solid #93C5FD; color: #0052B4; }
        .ds-foot-green { background: #DCFCE7; border: 1px solid #86EFAC; color: #15803D; }
        .ds-foot-gray  { background: #FFFFFF; border: 1px solid #CBD5E1; color: #0F172A; }

        [x-cloak] { display: none !important; }
        @media (max-width: 900px) {
            .ds-dept-row1, .ds-dept-row2 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        }
        @media (max-width: 560px) {
            .ds-dept-row1, .ds-dept-row2 { grid-template-columns: 1fr !important; }
        }
        .ds-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(14, 36, 67, 0.55);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        /* Page 04 Additions (Current Budget Position Strip, Dept Info Bar, Search Bar, Utilization & Bottom Strip) */
        .ds-pos-card {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
        }
        .ds-pos-tab {
            background: linear-gradient(135deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 14px 20px 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 245px;
            flex: 0 0 auto;
        }
        .ds-pos-tab-cap {
            width: 28px;
            min-height: 74px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .ds-pos-grid {
            flex: 1 1 560px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            padding: 10px 14px 10px 8px;
            background: #FAFCFF;
            align-items: center;
        }
        @media (max-width: 1080px) { .ds-pos-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px)  { .ds-pos-grid { grid-template-columns: 1fr; } }

        .ds-mini-kpi {
            border-radius: 12px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1.5px solid #BFDBFE;
            background: #FFFFFF;
            min-width: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: transform 0.13s ease, box-shadow 0.13s ease;
        }
        .ds-mini-kpi:hover { transform: translateY(-1px); box-shadow: 0 5px 12px rgba(15, 23, 42, 0.08); }
        .ds-mini-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .ds-mini-lbl { font-size: 11px; font-weight: 700; color: #334155; line-height: 1.2; }
        .ds-mini-val { font-size: 15px; font-weight: 800; line-height: 1.2; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .ds-info-card {
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(21, 101, 192, 0.07);
            overflow: hidden;
        }
        .ds-info-head {
            padding: 9px 16px;
            background: #F4F8FF;
            border-bottom: 1px solid #D5E5F7;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #0B2863;
        }
        .ds-info-row {
            padding: 11px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .ds-info-item {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }
        .ds-info-ico {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #EFF6FF;
            color: #0052B4;
            border: 1px solid #DBEAFE;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .ds-action-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            padding: 10px 14px;
            box-shadow: 0 2px 8px rgba(21, 101, 192, 0.06);
        }
        .ds-search-box {
            position: relative;
            flex: 1 1 320px;
            max-width: 520px;
        }
        .ds-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 13px;
            pointer-events: none;
        }
        .ds-search-input {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 36px;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            background: #F8FBFF;
            font-size: 12.5px;
            font-weight: 600;
            color: #0B2863;
            outline: none;
        }
        .ds-search-input:focus { border-color: #1565C0; background: #FFFFFF; box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.12); }

        .ds-util-track {
            width: 68px;
            height: 7px;
            border-radius: 999px;
            background: #E2E8F0;
            overflow: hidden;
            flex-shrink: 0;
        }
        .ds-util-fill { height: 100%; border-radius: 999px; }

        .ds-pag-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 14px 4px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .ds-pag-btn {
            height: 30px;
            min-width: 30px;
            padding: 0 9px;
            border-radius: 7px;
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        .ds-pag-btn.is-active {
            background: #0052B4;
            border-color: #0052B4;
            color: #FFFFFF;
        }
        .ds-pag-btn:disabled { opacity: 0.45; cursor: not-allowed; }

        .ds-bottom-cards {
            display: grid;
            grid-template-columns: 0.9fr 1.2fr 1.2fr 1.2fr 1.5fr;
            gap: 10px;
            margin-top: 10px;
        }
        @media (max-width: 1080px) { .ds-bottom-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px)  { .ds-bottom-cards { grid-template-columns: 1fr; } }
        .ds-bot-box {
            padding: 9px 12px;
            border-radius: 10px;
            background: #F4F8FF;
            border: 1.5px solid #B6D4F6;
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            flex-wrap: wrap;
        }
        .ds-bot-green {
            background: #DCFCE7;
            border-color: #86EFAC;
            color: #15803D;
        }

        @media print {
            .no-print { display: none !important; }
            .ds-shell { background: #ffffff; padding: 0; }
        }
    </style>

    <div class="ds-shell"
         x-data="departmentBudgetDetailsPage({{ Js::from($budgetHeadsPayload) }}, {{ Js::from($selectedQuarter ?? 'all') }})">
        <div class="ds-container">

            <!-- Top Breadcrumb Strip -->
            <div class="ds-top-crumb no-print">
                <a href="{{ $backUrl ?? route('department-budgets.index') }}" class="ds-back-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>{{ str_replace('Back to ', '', $backLabel ?? 'Department Budget Allocations') }}</span>
                </a>
                <span style="color: #94A3B8;">/</span>
                <span class="ds-cc-crumb">Department Budget Details</span>
            </div>

            <!-- Lock PDF Master Header Banner (Matching Page 04 Specification) -->
            <div class="ds-master-banner">
                <div class="ds-banner-bg" aria-hidden="true">
                    <svg class="ds-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none">
                        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                        <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                    </svg>

                    <div class="ds-banner-secretariat">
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
                </div>

                <div class="ds-banner-left">
                    <div class="ds-banner-icon" aria-hidden="true">
                        <x-master-icon type="department_detail" />
                    </div>
                    <div class="ds-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="ds-banner-title">Department Budget Details</h1>
                        <div class="ds-banner-meta">
                            <span>View and manage budget allocation, expenditure and release details for the selected department.</span>
                        </div>
                    </div>
                </div>

                <div class="ds-banner-actions no-print">
                    @php
                        $yrOpts = $availableYears->isNotEmpty() ? $availableYears->values()->all() : [$modalFinancialYear ?? $selectedYear];
                        $showAllYearOpt = count($yrOpts) > 1 || $selectedYear === 'all';
                    @endphp
                    <div class="ds-banner-pill" @click.outside="if (openBannerMenu === 'year') openBannerMenu = ''">
                        <div class="ds-banner-pill-body">
                            <span class="ds-banner-pill-lbl">Financial Year</span>
                            <button type="button"
                                    @click="openBannerMenu = (openBannerMenu === 'year' ? '' : 'year')"
                                    class="ds-year-inline-sel"
                                    aria-haspopup="listbox"
                                    :aria-expanded="openBannerMenu === 'year'">
                                <span>{{ $selectedYear === 'all' ? 'All Years' : $selectedYear }}</span>
                            </button>
                            <div x-show="openBannerMenu === 'year'" x-cloak class="ds-banner-menu" role="listbox">
                                @if($showAllYearOpt)
                                    <a href="{{ route('departments.show', array_filter(['department' => $department->id, 'year' => 'all', 'from' => $fromContext ?: null, 'return_to' => $backUrl ?: null])) }}"
                                       class="ds-banner-opt {{ $selectedYear === 'all' ? 'is-selected' : '' }}" style="text-decoration:none;">
                                        <span>All Years</span>
                                        @if($selectedYear === 'all')<i class="fa-solid fa-check"></i>@endif
                                    </a>
                                @endif
                                @foreach($yrOpts as $yrOption)
                                    <a href="{{ route('departments.show', array_filter(['department' => $department->id, 'year' => $yrOption, 'from' => $fromContext ?: null, 'return_to' => $backUrl ?: null])) }}"
                                       class="ds-banner-opt {{ $selectedYear === $yrOption ? 'is-selected' : '' }}" style="text-decoration:none;">
                                        <span>{{ $yrOption }}</span>
                                        @if($selectedYear === $yrOption)<i class="fa-solid fa-check"></i>@endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="ds-banner-pill" @click.outside="if (openBannerMenu === 'quarter') openBannerMenu = ''">
                        <div class="ds-banner-pill-body">
                            <span class="ds-banner-pill-lbl">Quarter</span>
                            <button type="button"
                                    @click="openBannerMenu = (openBannerMenu === 'quarter' ? '' : 'quarter')"
                                    class="ds-year-inline-sel"
                                    aria-haspopup="listbox"
                                    :aria-expanded="openBannerMenu === 'quarter'">
                                <span x-text="selectedQuarter === 'all' ? 'All Quarters' : selectedQuarter">All Quarters</span>
                            </button>
                            <div x-show="openBannerMenu === 'quarter'" x-cloak class="ds-banner-menu" role="listbox">
                                @foreach(['all' => 'All Quarters', '1st Qtr' => '1st Qtr', '2nd Qtr' => '2nd Qtr', '3rd Qtr' => '3rd Qtr', '4th Qtr' => '4th Qtr'] as $qVal => $qLbl)
                                    <button type="button"
                                            @click="selectedQuarter = '{{ $qVal }}'; currentPage = 1; openBannerMenu = ''"
                                            class="ds-banner-opt"
                                            :class="{ 'is-selected': selectedQuarter === '{{ $qVal }}' }">
                                        <span>{{ $qLbl }}</span>
                                        <i x-show="selectedQuarter === '{{ $qVal }}'" class="fa-solid fa-check"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="ds-alert-success">
                    <span><i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#065F46;">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="ds-alert-error">
                    <span><i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#9F1239;">&times;</button>
                </div>
            @endif

            <!-- 1. Current Budget Position (Lock PDF Curved-Tab + 4 Lock PDF Wave KPI Cards) -->
            <div class="ds-lock-section">
                <div class="ds-section-strip">
                    <div class="ds-tab-group">
                        <div class="ds-section-tab">
                            <span class="ds-tab-ico"><i class="fa-solid fa-chart-column"></i></span>
                            <span>Current Budget Position</span>
                        </div>
                        <svg class="ds-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <div class="ds-strip-right">
                        <span class="ds-qtr-pill" style="font-size: 12px; padding: 4px 12px;">
                            <i class="fa-solid fa-clock" style="margin-right: 5px;"></i>Updated as of {{ $latestQuarterText }}
                        </span>
                    </div>
                </div>

                <div style="padding: 14px 16px; background: #FFFFFF;">
                    <div class="ds-stats-grid">
                        <!-- 1. Annual Budget (Lock PDF Wave Card — Clickable) -->
                        <div class="ds-kpi-card ds-pal-blue"
                             style="cursor: pointer;"
                             title="Click to manage annual object heads"
                             onclick="openBudgetDetailModal({{ $department->id }}, '{{ addslashes($department->name) }}', '{{ $department->code }}', {{ $totalAllocated }})">
                            <svg class="ds-kpi-wave" viewBox="0 0 320 26" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.16"/>
                                <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.24"/>
                            </svg>
                            <div class="ds-kpi-left-wrap">
                                <div class="ds-kpi-icon" style="width: 48px; height: 48px; font-size: 21px;"><i class="fa-solid fa-layer-group"></i></div>
                                <div class="ds-kpi-text">
                                    <div class="ds-kpi-title" style="font-size: 13.5px;">Annual Budget</div>
                                    <div class="ds-kpi-amount" style="font-size: 18px; color: #0B2863;">PKR {{ number_format($totalAllocated, 2) }}</div>
                                    <div class="ds-kpi-sub">Total Approved Ceiling</div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Total Expenditure (Lock PDF Wave Card — Clickable) -->
                        <div class="ds-kpi-card ds-pal-rose"
                             style="cursor: pointer;"
                             title="Click to inspect cleared bills &amp; expenditure breakdown"
                             onclick="openExpenditureBillsModal()">
                            <svg class="ds-kpi-wave" viewBox="0 0 320 26" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.16"/>
                                <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.24"/>
                            </svg>
                            <div class="ds-kpi-left-wrap">
                                <div class="ds-kpi-icon" style="width: 48px; height: 48px; font-size: 21px;"><i class="fa-solid fa-calculator"></i></div>
                                <div class="ds-kpi-text">
                                    <div class="ds-kpi-title" style="font-size: 13.5px; color: #9F1239; font-weight: 800;">Total Expenditure</div>
                                    <div class="ds-kpi-amount" style="font-size: 18px; color: #DC2626; font-weight: 900;">PKR {{ number_format($totalSpent, 2) }}</div>
                                    <div class="ds-kpi-sub">Across {{ $department->bills->where('status', 'paid')->count() }} Cleared Bills</div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Total Released Budget (Lock PDF Wave Card — Opens Budget Releases Sheet) -->
                        <div class="ds-kpi-card ds-pal-royal"
                             style="cursor: pointer;"
                             title="Click to view department release tranches"
                             onclick="window.location.href='{{ route('releases.index', ['department_id' => $department->id]) }}'">
                            <svg class="ds-kpi-wave" viewBox="0 0 320 26" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.16"/>
                                <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.24"/>
                            </svg>
                            <div class="ds-kpi-left-wrap">
                                <div class="ds-kpi-icon" style="width: 48px; height: 48px; font-size: 21px;"><i class="fa-solid fa-coins"></i></div>
                                <div class="ds-kpi-text">
                                    <div class="ds-kpi-title" style="font-size: 13.5px; color: #0052B4;">Total Released Budget</div>
                                    <div class="ds-kpi-amount" style="font-size: 18px; color: #0052B4;">PKR {{ number_format($totalReleased, 2) }}</div>
                                    <div class="ds-kpi-sub">{{ $department->releases->count() }} Release Tranches</div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Released Budget Balance (Lock PDF Wave Card — Clickable Summary) -->
                        <div class="ds-kpi-card ds-pal-green"
                             style="cursor: pointer;"
                             title="Click to inspect quarter-wise budget balance summary"
                             onclick="openPrintPreviewReportModal()">
                            <svg class="ds-kpi-wave" viewBox="0 0 320 26" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C75,3 145,27 230,11 C275,3 300,12 320,8 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.16"/>
                                <path d="M0,22 C95,12 170,28 250,15 C285,10 305,16 320,13 L320,26 L0,26 Z" fill="currentColor" fill-opacity="0.24"/>
                            </svg>
                            <div class="ds-kpi-left-wrap">
                                <div class="ds-kpi-icon" style="width: 48px; height: 48px; font-size: 21px;"><i class="fa-solid fa-chart-pie"></i></div>
                                <div class="ds-kpi-text">
                                    <div class="ds-kpi-title" style="font-size: 13.5px; color: #15803D;">Released Budget Balance</div>
                                    <div class="ds-kpi-amount" style="font-size: 18px; color: #15803D;">PKR {{ number_format($availableReleased, 2) }}</div>
                                    <div class="ds-kpi-sub">Available Funds</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Department Information (Lock PDF Curved-Tab + Larger Content & Icons) -->
            <div class="ds-lock-section">
                <div class="ds-section-strip">
                    <div class="ds-tab-group">
                        <div class="ds-section-tab">
                            <span class="ds-tab-ico"><i class="fa-solid fa-circle-info"></i></span>
                            <span>Department Information</span>
                        </div>
                        <svg class="ds-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>
                </div>

                <div style="padding: 16px 22px; display: flex; flex-direction: column; gap: 14px; background: #FFFFFF;">
                    {{-- Row 1: Cost Center (Col 1), Department Name (Col 2-3), Total Heads (Col 4) — Aligned strictly with Row 2 --}}
                    <div class="ds-dept-row1" style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; align-items: center;">
                        <div class="ds-info-item" style="gap: 12px;">
                            <span class="ds-info-ico" style="width: 42px; height: 42px; border-radius: 10px; font-size: 17px;"><i class="fa-solid fa-building-columns"></i></span>
                            <div>
                                <div style="font-size: 12.5px; color: #000000; font-weight: 700;">Cost Center</div>
                                <div style="font-size: 15px; font-weight: 800; color: #0B2863; margin-top: 2px;">{{ $department->code }}</div>
                            </div>
                        </div>

                        <div class="ds-info-item" style="gap: 12px; grid-column: span 2;">
                            <span class="ds-info-ico" style="width: 42px; height: 42px; border-radius: 10px; font-size: 17px;"><i class="fa-solid fa-sitemap"></i></span>
                            <div>
                                <div style="font-size: 12.5px; color: #000000; font-weight: 700;">Department Name</div>
                                <div style="font-size: 15px; font-weight: 800; color: #0B2863; margin-top: 2px;">{{ $department->name }} ({{ $department->code }})</div>
                            </div>
                        </div>

                        <div class="ds-info-item" style="gap: 12px;">
                            <span class="ds-info-ico" style="width: 42px; height: 42px; border-radius: 10px; font-size: 17px;"><i class="fa-solid fa-layer-group"></i></span>
                            <div>
                                <div style="font-size: 12.5px; color: #000000; font-weight: 700;">Total Heads</div>
                                <div style="font-size: 15px; font-weight: 800; color: #0B2863; margin-top: 2px;">{{ $yearBudgetHeads->count() }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Row 2: Original Budget, Released Budget, Expenditure, Released Balance --}}
                    <div class="ds-dept-row2" style="padding-top: 14px; border-top: 1px solid #E2E8F0; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; align-items: center;">
                        <div class="ds-info-item" style="gap: 12px;">
                            <span class="ds-info-ico" style="width: 42px; height: 42px; border-radius: 10px; font-size: 17px;"><i class="fa-solid fa-wallet"></i></span>
                            <div>
                                <div style="font-size: 12.5px; color: #000000; font-weight: 700;">Original Budget</div>
                                <div style="font-size: 15px; font-weight: 800; color: #0B2863; margin-top: 2px;">PKR {{ number_format($totalAllocated, 2) }}</div>
                            </div>
                        </div>

                        <div class="ds-info-item" style="gap: 12px;">
                            <span class="ds-info-ico" style="width: 42px; height: 42px; border-radius: 10px; font-size: 17px;"><i class="fa-solid fa-coins"></i></span>
                            <div>
                                <div style="font-size: 12.5px; color: #000000; font-weight: 700;">Released Budget</div>
                                <div style="font-size: 15px; font-weight: 800; color: #0052B4; margin-top: 2px;">PKR {{ number_format($totalReleased, 2) }}</div>
                            </div>
                        </div>

                        <div class="ds-info-item" style="gap: 12px;">
                            <span class="ds-info-ico" style="width: 42px; height: 42px; border-radius: 10px; font-size: 17px; background: #FFF1F2; color: #DC2626; border-color: #FECDD3;"><i class="fa-solid fa-calculator"></i></span>
                            <div>
                                <div style="font-size: 12.5px; color: #000000; font-weight: 700;">Expenditure</div>
                                <div style="font-size: 15px; font-weight: 800; color: #DC2626; margin-top: 2px;">PKR {{ number_format($totalSpent, 2) }}</div>
                            </div>
                        </div>

                        <div class="ds-info-item" style="gap: 12px;">
                            <span class="ds-info-ico" style="width: 42px; height: 42px; border-radius: 10px; font-size: 17px; background: #ECFDF5; color: #15803D; border-color: #BBF7D0;"><i class="fa-solid fa-chart-pie"></i></span>
                            <div>
                                <div style="font-size: 12.5px; color: #000000; font-weight: 700;">Released Balance</div>
                                <div style="font-size: 15px; font-weight: 800; color: #15803D; margin-top: 2px;">PKR {{ number_format($availableReleased, 2) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Action Toolbar -->
            <div class="ds-action-bar no-print">
                <div class="ds-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text"
                           x-model="searchQuery"
                           @input="currentPage = 1"
                           placeholder="Search by Account Head or Head Description..."
                           class="ds-search-input">
                </div>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                    <button type="button"
                            id="btn_update_quarterly_budget"
                            onclick="openQuarterlyUpdateModal()"
                            class="ds-btn ds-btn-primary">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <span>Update Quarterly Budget</span>
                    </button>

                    <a href="{{ route('departments.report', ['department' => $department, 'year' => $selectedYear]) }}"
                       class="ds-btn ds-btn-white">
                        <i class="fa-solid fa-download" style="color: #0052B4;"></i>
                        <span>Export</span>
                    </a>

                    <button type="button"
                            onclick="openPrintPreviewReportModal()"
                            class="ds-btn ds-btn-white">
                        <i class="fa-solid fa-file-lines" style="color: #0052B4;"></i>
                        <span>Summary</span>
                    </button>
                </div>
            </div>

            <!-- 3. Four-Quarter Budget Summary (Lock PDF Curved-Tab + Table) -->
            <div class="ds-lock-section">
                <div class="ds-section-strip">
                    <div class="ds-tab-group">
                        <div class="ds-section-tab">
                            <span class="ds-tab-ico"><i class="fa-solid fa-calendar-check"></i></span>
                            <span>Four-Quarter Budget Summary</span>
                        </div>
                        <svg class="ds-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>
                </div>

                <div class="ds-table-body">
                    <div class="ds-table-outer">
                        <table class="ds-lock-table">
                            <thead>
                                <tr>
                                    <th style="width: 56px;">Sr. No.</th>
                                    <th style="width: 102px;">Date</th>
                                    <th style="width: 82px;">Quarter</th>
                                    <th style="width: 96px;">Financial Year</th>
                                    <th style="min-width: 165px;">Description</th>
                                    <th>Original Budget (PKR)</th>
                                    <th>Expenditure (PKR)</th>
                                    <th>Released Budget (PKR)</th>
                                    <th>Released Budget Balance (PKR)</th>
                                    <th style="width: 122px;">Release Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fourQuarterSummary as $idx => $qRow)
                                    <tr>
                                        <td style="font-weight: 700; color: #334155;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="white-space: nowrap; font-weight: 600; color: #334155;">{{ $qRow['date_label'] }}</td>
                                        <td style="white-space: nowrap;"><span class="ds-qtr-pill">{{ $qRow['short_label'] }}</span></td>
                                        <td style="font-weight: 700; color: #334155; white-space: nowrap;">{{ $selectedYear === 'all' ? 'All Years' : $selectedYear }}</td>
                                        <td style="text-align: left !important; padding-left: 14px; color: #1E293B;">{{ $qRow['description'] }}</td>
                                        <td style="font-weight: 700; color: #111827; white-space: nowrap;">PKR {{ number_format($qRow['original_budget'], 2) }}</td>
                                        <td style="font-weight: {{ $qRow['expenditure'] > 0 ? '800' : '700' }}; color: {{ $qRow['expenditure'] > 0 ? '#DC2626' : '#64748B' }}; white-space: nowrap;">PKR {{ number_format($qRow['expenditure'], 2) }}</td>
                                        <td style="font-weight: 700; color: {{ $qRow['released_budget'] > 0 ? '#0052B4' : '#64748B' }}; white-space: nowrap;">PKR {{ number_format($qRow['released_budget'], 2) }}</td>
                                        <td style="font-weight: 700; color: {{ $qRow['has_data'] ? '#15803D' : '#64748B' }}; white-space: nowrap;">PKR {{ number_format($qRow['released_budget_balance'], 2) }}</td>
                                        <td>
                                            @if($qRow['has_data'])
                                                <span class="ds-status-imported">
                                                    <i class="fa-solid fa-circle-check"></i> Released
                                                </span>
                                            @else
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700; background: #FFF7ED; color: #C2410C; border: 1px solid #FDBA74; white-space: nowrap;">
                                                    <i class="fa-solid fa-clock"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tbody>
                                <tr><td colspan="10" style="height: 6px; padding: 0; background: transparent !important; border: none !important;"></td></tr>
                            </tbody>
                            <tfoot class="ds-total-values">
                                <tr>
                                    <td colspan="4" class="ds-total-spacer"></td>
                                    <td style="text-align: center; font-weight: 800; color: #0F172A; white-space: nowrap;">Total Values</td>
                                    <td style="color: #111827; font-weight: 800; white-space: nowrap;">PKR {{ number_format($totalAllocated, 2) }}</td>
                                    <td style="color: #DC2626; font-weight: 900; white-space: nowrap;">PKR {{ number_format($fourQuarterSummary->sum('expenditure'), 2) }}</td>
                                    <td style="color: #0052B4; font-weight: 800; white-space: nowrap;">PKR {{ number_format($fourQuarterSummary->sum('released_budget'), 2) }}</td>
                                    <td style="color: #15803D; font-weight: 800; white-space: nowrap;">PKR {{ number_format($availableReleased, 2) }}</td>
                                    <td class="ds-total-spacer"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 4. Budget Head Details (Quarterly) (Lock PDF Curved-Tab + Exact Columns + Edit Link -> Page 03 + Pagination) -->
            <div class="ds-lock-section" id="budget-heads-section">
                <div class="ds-section-strip">
                    <div class="ds-tab-group">
                        <div class="ds-section-tab">
                            <span class="ds-tab-ico"><i class="fa-solid fa-layer-group"></i></span>
                            <span>Budget Head Details (Quarterly)</span>
                        </div>
                        <svg class="ds-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <div class="ds-strip-right no-print">
                        <button type="button"
                                onclick="openBudgetDetailModal({{ $department->id }}, '{{ addslashes($department->name) }}', '{{ $department->code }}', {{ $totalAllocated }}, window.__activeQuarterFilter || '1st Qtr')"
                                class="ds-btn ds-btn-primary" style="height: 32px; padding: 0 12px; font-size: 12px;">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Account Head</span>
                        </button>
                        <span style="font-size: 12px; font-weight: 700; color: #0B2863;">Quarter:</span>
                        <select x-model="selectedQuarter" @change="currentPage = 1; window.__activeQuarterFilter = selectedQuarter" class="ds-cselect-filter" style="font-weight: 600;">
                            <option value="all">All Quarters ({{ $selectedYear === 'all' ? 'All Years' : $selectedYear }})</option>
                            <option value="1st Qtr">1st Qtr</option>
                            <option value="2nd Qtr">2nd Qtr</option>
                            <option value="3rd Qtr">3rd Qtr</option>
                            <option value="4th Qtr">4th Qtr</option>
                        </select>
                    </div>
                </div>

                <div class="ds-table-body">
                    <div class="ds-table-outer">
                        <table class="ds-lock-table">
                            <thead>
                                <tr>
                                    <th style="width: 72px; white-space: nowrap;">Sr. No.</th>
                                    <th style="width: 120px;">Account Head</th>
                                    <th style="min-width: 220px;">Head Description</th>
                                    <th>Original Budget (PKR)</th>
                                    <th>Expenditure (PKR)</th>
                                    <th>Released Budget (PKR)</th>
                                    <th>Released Balance (PKR)</th>
                                    <th style="width: 130px;">Utilization</th>
                                    <th style="width: 78px;" class="no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="pagedHeads.length === 0">
                                    <tr>
                                        <td colspan="9" style="padding: 28px 16px; color: #64748B; font-weight: 600;">
                                            No budget heads match your selected filter or search criteria.
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="(row, idx) in pagedHeads" :key="row.id">
                                    <tr>
                                        <td style="font-weight: 700; color: #334155;" x-text="String(((currentPage - 1) * pageSize) + idx + 1).padStart(2, '0')"></td>
                                        <td style="font-weight: 700; color: #0B2863;" x-text="row.head_code"></td>
                                        <td style="font-weight: 700; color: #0B2863; text-align: left !important; padding-left: 14px;" x-text="row.head_name"></td>
                                        <td style="font-weight: 700; color: #111827;" x-text="formatMoney(row.original_budget)"></td>
                                        <td :class="row.viewExp > 0 ? 'ds-exp-red' : 'ds-exp-muted'" x-text="formatMoney(row.viewExp)"></td>
                                        <td style="font-weight: 700; color: #0052B4;" x-text="formatMoney(row.viewRel)"></td>
                                        <td style="font-weight: 700; color: #15803D;" x-text="formatMoney(row.viewBal)"></td>
                                        <td>
                                            <div style="display: flex; align-items: center; justify-content: center; gap: 7px;">
                                                <div class="ds-util-track">
                                                    <div class="ds-util-fill"
                                                         :style="`width: ${Math.min(100, row.viewUtil)}%; background: ${row.viewUtil >= 90 ? '#DC2626' : (row.viewUtil >= 60 ? '#D97706' : '#16A34A')};`"></div>
                                                </div>
                                                <span style="font-size: 11.5px; font-weight: 700; color: #334155;" x-text="row.viewUtil + '%'"></span>
                                            </div>
                                        </td>
                                        <td class="no-print">
                                            <a :href="row.edit_url"
                                               class="ds-act-btn"
                                               style="background: #DBEAFE; color: #0052B4; border: 1px solid #93C5FD;"
                                               title="Edit Budget Allocation">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Bar -->
                    <div class="ds-pag-bar no-print">
                        <div>
                            Show <strong x-text="pagedHeads.length"></strong> of <strong x-text="filteredHeads.length"></strong> heads
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px;" x-show="totalPages > 1">
                            <button type="button" @click="if(currentPage > 1) currentPage--" :disabled="currentPage <= 1" class="ds-pag-btn">
                                <i class="fa-solid fa-chevron-left" style="font-size: 10px;"></i> Prev
                            </button>
                            <template x-for="p in totalPages" :key="p">
                                <button type="button" @click="currentPage = p" :class="currentPage === p ? 'is-active' : ''" class="ds-pag-btn" x-text="p"></button>
                            </template>
                            <button type="button" @click="if(currentPage < totalPages) currentPage++" :disabled="currentPage >= totalPages" class="ds-pag-btn">
                                Next <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Bottom Total Budget Summary Strip -->
                    <div class="ds-bottom-cards">
                        <div class="ds-bot-box">
                            <span>Total Heads:</span>
                            <strong x-text="filteredHeads.length"></strong>
                        </div>
                        <div class="ds-bot-box">
                            <span>Annual Budget:</span>
                            <strong x-text="'PKR ' + formatMoney(filteredTotals.original)"></strong>
                        </div>
                        <div class="ds-bot-box">
                            <span>Total Expenditure:</span>
                            <strong style="color: #DC2626; font-weight: 900;" x-text="'PKR ' + formatMoney(filteredTotals.expenditure)"></strong>
                        </div>
                        <div class="ds-bot-box">
                            <span>Total Released Budget:</span>
                            <strong style="color: #0052B4;" x-text="'PKR ' + formatMoney(filteredTotals.released)"></strong>
                        </div>
                        <div class="ds-bot-box ds-bot-green">
                            <span>Released Budget Balance:</span>
                            <strong x-text="'PKR ' + formatMoney(filteredTotals.balance)"></strong>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ======================================================================
         BUDGET REPORT / PRINT PREVIEW MODAL (OPENED BY 'REPORT' BUTTON ON PAGE 04)
         ====================================================================== -->
    <div id="budget-print-preview-modal"
         class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         onclick="if (event.target === this) closePrintPreviewReportModal()">
        <div style="font-family: 'Inter', system-ui, sans-serif; width: 100%; max-width: 1020px; background: #FFFFFF; border-radius: 16px; border: 2px solid #1565C0; box-shadow: 0 24px 48px rgba(11, 40, 99, 0.28); overflow: hidden; display: flex; flex-direction: column; max-height: 92vh;">
            <div class="ds-master-banner no-print" style="border-radius: 0; border-width: 0 0 2px 0; min-height: 78px; padding: 14px 20px;">
                <svg class="ds-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>
                <div class="ds-banner-left">
                    <div class="ds-banner-icon" style="width: 42px; height: 42px; font-size: 18px;"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="ds-banner-divider" style="height: 36px;"></div>
                    <div>
                        <h3 class="ds-banner-title" style="font-size: 17px;">Budget Summary &amp; Print Preview</h3>
                        <p style="margin: 2px 0 0; font-size: 12px; color: #E3F2FD;">{{ $department->name }} ({{ $department->code }}) &bull; {{ $selectedYear === 'all' ? 'All Years' : 'FY ' . $selectedYear }} &mdash; Quarter-Wise Statement</p>
                    </div>
                </div>
                <div style="position: relative; z-index: 3; display: flex; align-items: center; gap: 8px;">
                    <button type="button" onclick="window.print()" class="ds-btn ds-btn-white" style="height: 34px;">
                        <i class="fa-solid fa-print" style="color: #0052B4;"></i> Print Summary
                    </button>
                    <a href="{{ route('departments.report', ['department' => $department, 'year' => $selectedYear]) }}" class="ds-btn ds-btn-white" style="height: 34px;">
                        <i class="fa-solid fa-file-excel" style="color: #16A34A;"></i> Excel
                    </a>
                    <button type="button" onclick="closePrintPreviewReportModal()" style="border: none; background: rgba(255,255,255,0.18); color: #FFFFFF; width: 34px; height: 34px; border-radius: 8px; font-size: 20px; font-weight: 700; cursor: pointer;">&times;</button>
                </div>
            </div>

            @php
                $quarterOrder = ['1st Qtr', '2nd Qtr', '3rd Qtr', '4th Qtr'];
                $quarterBuckets = collect($quarterOrder)->mapWithKeys(fn ($ql) => [$ql => []])->all();

                foreach ($yearBudgetHeads as $h) {
                    $qMapEntry = $headQuartersMap[$h->id]['quarters'] ?? collect();
                    $addedAnyQuarter = false;
                    foreach ($qMapEntry as $qm) {
                        if (!empty($qm['has_data'])) {
                            $ql = $qm['short_label'];
                            if (isset($quarterBuckets[$ql])) {
                                $quarterBuckets[$ql][] = [
                                    'head_code' => $h->head_code ?: '-',
                                    'head_name' => $h->head_name,
                                    'original_budget' => (float) $h->original_budget,
                                    'expenditure' => (float) ($qm['expenditure'] ?? 0),
                                    'released_budget' => (float) ($qm['released_budget'] ?? 0),
                                    'released_balance' => (float) ($qm['released_budget_balance'] ?? 0),
                                ];
                                $addedAnyQuarter = true;
                            }
                        }
                    }
                    if (!$addedAnyQuarter) {
                        $fallbackQ = in_array($h->quarter, $quarterOrder, true) ? $h->quarter : '1st Qtr';
                        $quarterBuckets[$fallbackQ][] = [
                            'head_code' => $h->head_code ?: '-',
                            'head_name' => $h->head_name,
                            'original_budget' => (float) $h->original_budget,
                            'expenditure' => (float) $h->expenditure,
                            'released_budget' => (float) $h->released_budget,
                            'released_balance' => (float) $h->released_balance,
                        ];
                    }
                }
            @endphp

            <div style="padding: 20px; overflow-y: auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #0B2863; padding-bottom: 12px; margin-bottom: 16px;">
                    <div>
                        <h4 style="margin: 0; font-size: 18px; font-weight: 800; color: #0B2863;">{{ $department->name }} ({{ $department->code }})</h4>
                        <div style="font-size: 12px; color: #475569; margin-top: 2px;">Departmental Quarter-Wise Budget Statement &mdash; {{ $selectedYear === 'all' ? 'All Financial Years' : 'Financial Year ' . $selectedYear }}</div>
                    </div>
                    <div style="text-align: right; font-size: 12px; color: #334155;">
                        <div>Annual Ceiling: <strong>PKR {{ number_format($totalAllocated, 2) }}</strong></div>
                        <div>Available Balance: <strong style="color: #15803D;">PKR {{ number_format($availableReleased, 2) }}</strong></div>
                    </div>
                </div>

                @foreach($quarterBuckets as $qLabel => $qItems)
                    @if(!empty($qItems))
                        @php
                            $qCol = collect($qItems);
                        @endphp
                        <div style="margin-bottom: 18px; border: 1.5px solid #9DC0EC; border-radius: 12px; overflow: hidden;">
                            <div style="background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; padding: 8px 14px; display: flex; justify-content: space-between; align-items: center; font-weight: 800; font-size: 13px;">
                                <span><i class="fa-solid fa-calendar-check" style="margin-right:6px;"></i>{{ $qLabel }} ({{ $selectedYear === 'all' ? 'All Years' : $selectedYear }})</span>
                                <span style="font-size: 11.5px; opacity: 0.9;">{{ count($qItems) }} Account Head(s)</span>
                            </div>
                            <table class="ds-lock-table" style="min-width: 100%; font-size: 12px;">
                                <thead>
                                    <tr>
                                        <th style="width: 56px;">Sr. No.</th>
                                        <th style="width: 105px;">Account Head</th>
                                        <th>Head Description</th>
                                        <th>Original Budget (PKR)</th>
                                        <th>Expenditure (PKR)</th>
                                        <th>Released Budget (PKR)</th>
                                        <th>Released Balance (PKR)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($qItems as $qi => $qr)
                                        <tr>
                                            <td style="font-weight: 700;">{{ str_pad((string) ($qi + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-weight: 700; color: #0B2863;">{{ $qr['head_code'] }}</td>
                                            <td style="text-align: left !important; font-weight: 600;">{{ $qr['head_name'] }}</td>
                                            <td style="font-weight: 700;">{{ number_format($qr['original_budget'], 2) }}</td>
                                            <td style="font-weight: 800; color: {{ $qr['expenditure'] > 0 ? '#DC2626' : '#64748B' }};">{{ number_format($qr['expenditure'], 2) }}</td>
                                            <td style="font-weight: 700; color: #0052B4;">{{ number_format($qr['released_budget'], 2) }}</td>
                                            <td style="font-weight: 700; color: #15803D;">{{ number_format($qr['released_balance'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" style="text-align: right; padding-right: 12px;">{{ $qLabel }} Subtotal</td>
                                        <td>{{ number_format($qCol->sum('original_budget'), 2) }}</td>
                                        <td style="color: #DC2626; font-weight: 900;">{{ number_format($qCol->sum('expenditure'), 2) }}</td>
                                        <td style="color: #0052B4;">{{ number_format($qCol->sum('released_budget'), 2) }}</td>
                                        <td style="color: #15803D;">{{ number_format($qCol->sum('released_balance'), 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @endif
                @endforeach

                <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; padding: 12px 14px; border-radius: 10px; background: #EEF5FF; border: 1.5px solid #93C5FD; text-align: center;">
                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #475569;">Annual Budget</div>
                        <div style="font-size: 14px; font-weight: 800; color: #0B2863;">PKR {{ number_format($totalAllocated, 2) }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #BE123C;">Total Expenditure</div>
                        <div style="font-size: 14px; font-weight: 900; color: #DC2626;">PKR {{ number_format($totalSpent, 2) }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #0052B4;">Total Released Budget</div>
                        <div style="font-size: 14px; font-weight: 800; color: #0052B4;">PKR {{ number_format($totalReleased, 2) }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #15803D;">Available Balance</div>
                        <div style="font-size: 14px; font-weight: 800; color: #15803D;">PKR {{ number_format($availableReleased, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lock PDF Budget Detail & Object Heads Allocation Modal (Matched Full ERP Theme) -->
    <div id="budget-detail-modal-overlay" style="z-index: 9990; padding: 16px;" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center overflow-y-auto" onclick="if (event.target === this) closeBudgetDetailModal()">
        <div style="font-family: 'Inter', system-ui, sans-serif; width: 100%; max-width: 1180px; background: #EDF4FC; border-radius: 16px; border: 2px solid #1565C0; box-shadow: 0 24px 48px rgba(11, 40, 99, 0.30); overflow: hidden; display: flex; flex-direction: column; max-height: 92vh; margin: auto;">
            <div class="ds-master-banner" style="border-radius: 0; border-width: 0 0 2px 0; min-height: 74px; padding: 12px 20px; flex-shrink: 0;">
                <svg class="ds-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#1E88E5" fill-opacity="0.28"/>
                </svg>
                <div class="ds-banner-left">
                    <div class="ds-banner-icon" style="width: auto; min-width: 64px; height: 44px; padding: 0 12px; white-space: nowrap; flex-shrink: 0; font-size: 13.5px; font-weight: 800; background: #FF9800; color: #FFFFFF;">
                        <span id="modal-head-dept-code" style="white-space: nowrap;">{{ $department->code }}</span>
                    </div>
                    <div class="ds-banner-divider" style="height: 38px;"></div>
                    <div>
                        <h3 class="ds-banner-title" style="font-size: 18px;" id="modal-head-dept-name">{{ $department->name }}</h3>
                        <p style="margin: 2px 0 0; font-size: 12px; color: #E3F2FD; font-weight: 500;">Detail Object Desc &amp; Head-Wise Budget Allocation (Original &amp; Released Breakdown)</p>
                    </div>
                </div>
                <button type="button" onclick="closeBudgetDetailModal()" aria-label="Close modal" style="position: relative; z-index: 3; border: 1.5px solid rgba(255,255,255,0.45); background: rgba(255,255,255,0.16); color: #FFFFFF; width: 34px; height: 34px; border-radius: 9px; font-size: 16px; font-weight: 700; cursor: pointer; display:inline-flex; align-items:center; justify-content:center;"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="ds-modal-kpi-row">
                <div class="ds-kpi-card ds-pal-blue" style="min-height: 76px; padding: 10px 14px;">
                    <svg class="ds-kpi-wave" viewBox="0 0 280 28" preserveAspectRatio="none"><path d="M0,22 C80,6 180,28 280,10 L280,28 L0,28 Z" fill="currentColor"/></svg>
                    <div class="ds-kpi-left-wrap" style="gap: 10px;">
                        <div class="ds-kpi-icon" style="width: 38px; height: 38px; font-size: 15px;"><i class="fa-solid fa-landmark"></i></div>
                        <div class="ds-kpi-text">
                            <div class="ds-kpi-title" style="font-size: 11.5px; color: #1E3A8A;">Sanctioned Ceiling</div>
                            <div class="ds-kpi-amount" style="font-size: 14.5px; color: #0B2863;" id="modal-dept-allocated-badge">PKR {{ number_format($totalAllocated) }}</div>
                        </div>
                    </div>
                </div>
                <div class="ds-kpi-card ds-pal-royal" style="min-height: 76px; padding: 10px 14px;">
                    <svg class="ds-kpi-wave" viewBox="0 0 280 28" preserveAspectRatio="none"><path d="M0,22 C80,6 180,28 280,10 L280,28 L0,28 Z" fill="currentColor"/></svg>
                    <div class="ds-kpi-left-wrap" style="gap: 10px;">
                        <div class="ds-kpi-icon" style="width: 38px; height: 38px; font-size: 15px;"><i class="fa-solid fa-diagram-project"></i></div>
                        <div class="ds-kpi-text">
                            <div class="ds-kpi-title" style="font-size: 11.5px; color: #0052B4;">Allocated in Heads</div>
                            <div class="ds-kpi-amount" style="font-size: 14.5px; color: #0052B4;" id="modal-dept-heads-sum">PKR 0.00</div>
                        </div>
                    </div>
                </div>
                <div class="ds-kpi-card ds-pal-rose" style="min-height: 76px; padding: 10px 14px;">
                    <svg class="ds-kpi-wave" viewBox="0 0 280 28" preserveAspectRatio="none"><path d="M0,22 C80,6 180,28 280,10 L280,28 L0,28 Z" fill="currentColor"/></svg>
                    <div class="ds-kpi-left-wrap" style="gap: 10px;">
                        <div class="ds-kpi-icon" style="width: 38px; height: 38px; font-size: 15px;"><i class="fa-solid fa-hourglass-half"></i></div>
                        <div class="ds-kpi-text">
                            <div class="ds-kpi-title" style="font-size: 11.5px; color: #BE123C;">Unallocated Ceiling</div>
                            <div class="ds-kpi-amount" style="font-size: 14.5px; color: #DC2626;" id="modal-dept-unallocated">PKR 0.00</div>
                        </div>
                    </div>
                </div>
                <div class="ds-kpi-card ds-pal-green" style="min-height: 76px; padding: 10px 14px;">
                    <svg class="ds-kpi-wave" viewBox="0 0 280 28" preserveAspectRatio="none"><path d="M0,22 C80,6 180,28 280,10 L280,28 L0,28 Z" fill="currentColor"/></svg>
                    <div class="ds-kpi-left-wrap" style="gap: 10px;">
                        <div class="ds-kpi-icon" style="width: 38px; height: 38px; font-size: 15px;"><i class="fa-solid fa-money-bill-trend-up"></i></div>
                        <div class="ds-kpi-text">
                            <div class="ds-kpi-title" style="font-size: 11.5px; color: #15803D;">Total Released in Heads</div>
                            <div class="ds-kpi-amount" style="font-size: 14.5px; color: #15803D;" id="modal-dept-heads-released">PKR 0.00</div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="padding: 14px 18px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; flex: 1 1 auto; min-height: 0;">
                <div class="ds-lock-section" style="flex-shrink: 0;">
                    <div class="ds-section-strip">
                        <div class="ds-tab-group">
                            <div class="ds-section-tab" style="min-width: 240px;">
                                <span class="ds-tab-ico" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                                <span>Object Head Breakdown</span>
                            </div>
                            <svg class="ds-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="padding: 12px; overflow-x: auto;">
                        <div class="ds-table-outer" style="width: 100%; overflow: auto; max-height: 280px;">
                            <table class="ds-lock-table" style="width: 100%; table-layout: auto; font-size: 12.5px;">
                                <thead>
                                    <tr>
                                        <th style="width: 96px;">Year</th>
                                        <th style="text-align: left !important;">Detail Object Desc</th>
                                        <th>Original Budget</th>
                                        <th>Expenditure</th>
                                        <th>Released Budget</th>
                                        <th>Released Balance</th>
                                        <th style="width: 92px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-heads-tbody">
                                    <!-- Populated dynamically via JS -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" style="text-align: right; padding-right: 12px;">Total:</td>
                                        <td id="modal-foot-original">0</td>
                                        <td id="modal-foot-expenditure" style="color: #DC2626; font-weight: 800;">0</td>
                                        <td id="modal-foot-released" style="color: #0052B4;">0</td>
                                        <td id="modal-foot-balance" style="color: #15803D;">0</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Add New Head Form Card (Locked Royal Blue Curved-Tab Theme) -->
                <div class="ds-lock-section" style="flex-shrink: 0;">
                    <div class="ds-section-strip">
                        <div class="ds-tab-group">
                            <div class="ds-section-tab" style="min-width: 280px;">
                                <span class="ds-tab-ico" aria-hidden="true"><i class="fa-solid fa-circle-plus"></i></span>
                                <span>Add / Allocate Budget to Object Head</span>
                            </div>
                            <svg class="ds-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div class="ds-strip-right">
                            <span style="font-size: 12px; font-weight: 700; color: #0052B4; background: #EFF6FF; border: 1px solid #93C5FD; padding: 4px 10px; border-radius: 999px;">Assign ceiling &amp; released funds</span>
                        </div>
                    </div>

                    <form id="add-head-form" onsubmit="submitAddHeadForm(event)" style="padding: 14px 16px; display: flex; flex-direction: column; gap: 12px; background: #FFFFFF;">
                        <input type="hidden" id="form-dept-id" value="{{ $department->id }}">

                        <div class="ds-add-head-grid">
                            <div style="min-width: 0;">
                                <label style="display:block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 5px;">Quarter</label>
                                <select id="form-head-quarter" class="ds-cselect-filter" style="width: 100%; height: 38px;">
                                    <option value="1st Qtr">1st Qtr</option>
                                    <option value="2nd Qtr">2nd Qtr</option>
                                    <option value="3rd Qtr">3rd Qtr</option>
                                    <option value="4th Qtr">4th Qtr</option>
                                </select>
                            </div>

                            <div style="min-width: 0;">
                                <label style="display:block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 5px;">Detail Object Desc / Head</label>
                                <select id="form-head-preset" onchange="onHeadPresetChange(this.value)" class="ds-cselect-filter" style="width: 100%; height: 38px;">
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
                                <input type="text" id="form-head-custom" placeholder="e.g. A03999-SPECIAL PROCUREMENT" class="hidden" style="width:100%; height:36px; margin-top:6px; padding:0 10px; border:1.5px solid #9DC0EC; border-radius:8px; font-size:12.5px; font-weight:700; color:#0B2863;">
                            </div>

                            <div style="min-width: 0;">
                                <label style="display:block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 5px;">Original Budget <span style="color:#DC2626;">*</span></label>
                                <input type="number" step="0.01" min="0" id="form-head-original" placeholder="0" required style="width: 100%; height: 38px; padding: 0 11px; border: 1.5px solid #9DC0EC; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: right; color: #0F172A; background: #FFFFFF; box-sizing: border-box;">
                            </div>

                            <div style="min-width: 0;">
                                <label style="display:block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 5px;">Released Budget</label>
                                <input type="number" step="0.01" min="0" id="form-head-released" placeholder="0" style="width: 100%; height: 38px; padding: 0 11px; border: 1.5px solid #9DC0EC; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: right; color: #0052B4; background: #FFFFFF; box-sizing: border-box;">
                            </div>

                            <div style="min-width: 0;">
                                <label style="display:block; font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 5px;" title="Leave blank for no bill limit">Max 1-Bill Limit</label>
                                <input type="number" step="0.01" min="0" id="form-head-bill-limit" placeholder="Optional" style="width: 100%; height: 38px; padding: 0 11px; border: 1.5px solid #9DC0EC; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: right; color: #B45309; background: #FFFFFF; box-sizing: border-box;">
                            </div>

                            <div style="display:flex; flex-direction:column; gap:4px; flex-shrink: 0;">
                                <button type="submit" id="btn-save-head" class="ds-btn ds-btn-primary" style="height: 38px; padding: 0 16px; white-space: nowrap;">
                                    <i class="fa-solid fa-plus"></i><span>Add Head</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div style="padding: 12px 20px; background: #F5F8FE; border-top: 1.5px solid #B6D4F6; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
                <span style="font-size: 12px; color: #475569; font-weight: 600;"><i class="fa-solid fa-circle-info" style="color:#0052B4; margin-right:5px;"></i>Changes are saved directly to this department's ledger.</span>
                <button type="button" onclick="closeBudgetDetailModal()" class="ds-btn ds-btn-primary">Done / Close</button>
            </div>
        </div>
    </div>

    <!-- LOCK PDF EXPENDITURE & CLEARED BILLS MODAL (Opened by 'Total Expenditure' KPI Box) -->
    <div id="expenditure-bills-modal"
         style="z-index: 9990; padding: 20px 16px;"
         class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center"
         onclick="if (event.target === this) closeExpenditureBillsModal()">
        <div style="font-family: 'Inter', system-ui, sans-serif; width: 100%; max-width: 960px; background: #FFFFFF; border-radius: 16px; border: 2px solid #1565C0; box-shadow: 0 24px 48px rgba(11, 40, 99, 0.28); overflow: hidden; display: flex; flex-direction: column; max-height: 90vh;">
            <div class="ds-master-banner" style="border-radius: 0; border-width: 0 0 2px 0; min-height: 74px; padding: 12px 20px;">
                <svg class="ds-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                </svg>
                <div class="ds-banner-left">
                    <div class="ds-banner-icon" style="width: 42px; height: 42px; font-size: 18px; background: #E11D48;"><i class="fa-solid fa-calculator"></i></div>
                    <div class="ds-banner-divider" style="height: 36px;"></div>
                    <div>
                        <h3 class="ds-banner-title" style="font-size: 17px;">Department Expenditure &amp; Cleared Bills</h3>
                        <p style="margin: 2px 0 0; font-size: 12px; color: #E3F2FD;">{{ $department->name }} ({{ $department->code }}) &bull; Total Expenditure: PKR {{ number_format($totalSpent, 2) }}</p>
                    </div>
                </div>
                <button type="button" onclick="closeExpenditureBillsModal()" style="position: relative; z-index: 3; border: none; background: rgba(255,255,255,0.18); color: #FFFFFF; width: 34px; height: 34px; border-radius: 8px; font-size: 20px; font-weight: 700; cursor: pointer;">&times;</button>
            </div>

            <div style="padding: 18px 20px; overflow-y: auto;">
                <div class="ds-table-outer">
                    <table class="ds-lock-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Bill #</th>
                                <th>Date</th>
                                <th>Vendor</th>
                                <th>Object Head</th>
                                <th>Net Amount (PKR)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($department->bills as $bIdx => $bill)
                                <tr>
                                    <td style="font-weight: 700;">{{ str_pad((string) ($bIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                    <td style="font-weight: 800; color: #0052B4;">{{ $bill->bill_number ?? ('BILL-' . $bill->id) }}</td>
                                    <td style="white-space: nowrap;">{{ $bill->bill_date ? \Carbon\Carbon::parse($bill->bill_date)->format('d-M-Y') : '-' }}</td>
                                    <td style="font-weight: 600;">{{ $bill->vendor?->company_name ?? $bill->vendor?->name ?? '-' }}</td>
                                    <td>{{ $bill->budgetHead?->head_name ?? ($bill->budget_head_id ? ('Head #' . $bill->budget_head_id) : 'General') }}</td>
                                    <td style="font-weight: 800; color: #DC2626;">PKR {{ number_format((float) $bill->net_amount, 2) }}</td>
                                    <td>
                                        <span class="{{ $bill->status === 'paid' ? 'ds-status-imported' : 'ds-status-pending' }}">
                                            {{ ucfirst($bill->status ?? 'pending') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 24px; color: #64748B; font-weight: 600;">
                                        No billing invoices linked yet. Head-level expenditures imported via Excel total PKR {{ number_format($totalSpent, 2) }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="px-5 py-3 bg-[#F4F8FF] border-t border-[#B6D4F6] flex items-center justify-between">
                <span class="text-xs font-bold text-[#DC2626]">Total Cleared Bills: {{ $department->bills->where('status', 'paid')->count() }}</span>
                <button type="button" onclick="closeExpenditureBillsModal()" class="ds-btn ds-btn-primary">Close</button>
            </div>
        </div>
    </div>

    <!-- ======================================================================
         HEAD QUARTER-WISE DETAIL VIEW MODAL (OPENED BY EYE BUTTON IN STATEMENT)
         ====================================================================== -->
    <div id="head-quarter-view-modal"
         class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
         onclick="if (event.target === this) closeHeadQuarterViewModal()">
        <div style="font-family: 'Inter', system-ui, sans-serif; width: 100%; max-width: 940px; background: #FFFFFF; border-radius: 16px; border: 2px solid #1565C0; box-shadow: 0 24px 48px rgba(11, 40, 99, 0.28); overflow: hidden; display: flex; flex-direction: column; max-height: 90vh;">
            <!-- Lock PDF Master Header -->
            <div class="ds-master-banner" style="border-radius: 0; border-width: 0 0 2px 0; min-height: 78px; padding: 14px 20px;">
                <svg class="ds-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>
                <div class="ds-banner-left">
                    <div class="ds-banner-icon" style="width: 44px; height: 44px; font-size: 18px;"><i class="fa-solid fa-eye"></i></div>
                    <div class="ds-banner-divider" style="height: 38px;"></div>
                    <div style="min-width: 0;">
                        <h3 id="hqv-title" class="ds-banner-title" style="font-size: 17px;">Account Head Quarter Details</h3>
                        <p id="hqv-subtitle" style="margin: 3px 0 0; font-size: 12px; color: #E3F2FD;">{{ $department->name }} ({{ $department->code }})</p>
                    </div>
                </div>
                <button type="button" onclick="closeHeadQuarterViewModal()" style="position: relative; z-index: 3; border: none; background: rgba(255,255,255,0.18); color: #FFFFFF; width: 34px; height: 34px; border-radius: 8px; font-size: 20px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">&times;</button>
            </div>

            <div style="padding: 16px 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px;">
                <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px;">
                    <div style="padding: 10px 12px; border-radius: 10px; background: #F8FAFC; border: 1.5px solid #CBD5E1; text-align: center;">
                        <div style="font-size: 11px; font-weight: 700; color: #475569;">Original Budget</div>
                        <div id="hqv-orig" style="font-size: 15px; font-weight: 800; color: #111827; margin-top: 3px;">PKR 0.00</div>
                    </div>
                    <div style="padding: 10px 12px; border-radius: 10px; background: #FFF1F2; border: 1.5px solid #FDA4AF; text-align: center;">
                        <div style="font-size: 11px; font-weight: 800; color: #BE123C;">Expenditure</div>
                        <div id="hqv-exp" style="font-size: 15px; font-weight: 900; color: #DC2626; margin-top: 3px;">PKR 0.00</div>
                    </div>
                    <div style="padding: 10px 12px; border-radius: 10px; background: #EFF6FF; border: 1.5px solid #93C5FD; text-align: center;">
                        <div style="font-size: 11px; font-weight: 700; color: #0052B4;">Released Budget</div>
                        <div id="hqv-rel" style="font-size: 15px; font-weight: 800; color: #0052B4; margin-top: 3px;">PKR 0.00</div>
                    </div>
                    <div style="padding: 10px 12px; border-radius: 10px; background: #ECFDF5; border: 1.5px solid #86EFAC; text-align: center;">
                        <div style="font-size: 11px; font-weight: 700; color: #15803D;">Released Balance</div>
                        <div id="hqv-bal" style="font-size: 15px; font-weight: 800; color: #15803D; margin-top: 3px;">PKR 0.00</div>
                    </div>
                </div>

                <div class="ds-lock-section">
                    <div class="ds-section-strip" style="min-height: 42px;">
                        <div class="ds-tab-group">
                            <div class="ds-section-tab" style="font-size: 13px; padding: 6px 12px; min-width: 240px;">
                                <span class="ds-tab-ico" style="width: 26px; height: 26px; font-size: 13px;"><i class="fa-solid fa-calendar-check"></i></span>
                                <span>Quarter-by-Quarter Breakdown</span>
                            </div>
                            <svg class="ds-curved-cap" style="min-height: 42px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ds-table-body" style="padding: 10px;">
                        <div class="ds-table-outer">
                            <table class="ds-lock-table" style="min-width: 760px;">
                                <thead>
                                    <tr>
                                        <th>Quarter</th>
                                        <th>Updated Date</th>
                                        <th>Qtr Released</th>
                                        <th>Qtr Expenditure</th>
                                        <th>YTD Released</th>
                                        <th>YTD Expenditure</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="hqv-tbody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div style="padding: 12px 20px; background: #F5F8FE; border-top: 1.5px solid #B6D4F6; display: flex; justify-content: flex-end;">
                <button type="button" onclick="closeHeadQuarterViewModal()" class="ds-btn ds-btn-primary">
                    <i class="fa-solid fa-check"></i> Close
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================================
         DEPARTMENT-SPECIFIC UPDATE QUARTERLY BUDGET MODAL (IMAGE 2 + AUDIO + LOCK PDF)
         ====================================================================== -->
    <div id="quarterly-update-modal-overlay"
         x-data="departmentQuarterUpdater()"
         class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-2.5 sm:p-4 overflow-y-auto">
        <div :style="wideTable ? 'max-width: 96vw;' : 'max-width: 1080px;'"
             style="font-family: 'Inter', system-ui, sans-serif; width: 100%; background: #FFFFFF; border-radius: 14px; border: 2px solid #1565C0; box-shadow: 0 24px 48px rgba(11, 40, 99, 0.28); overflow: hidden; display: flex; flex-direction: column; max-height: calc(100vh - 24px); margin: auto; transition: max-width 0.18s ease;">
            <!-- Lock PDF Master Header -->
            <div class="ds-master-banner" style="border-radius: 0; border-width: 0 0 2px 0; min-height: 60px; padding: 10px 18px; flex-shrink: 0;">
                <svg class="ds-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="ds-banner-left">
                    <div style="padding: 6px 12px; border-radius: 9px; background: rgba(255,255,255,0.16); border: 1.5px solid rgba(255,255,255,0.55); color: #FFFFFF; font-size: 13px; font-weight: 800; letter-spacing: 0.04em; flex-shrink: 0;">
                        {{ $department->code }}
                    </div>
                    <div class="ds-banner-divider" style="height: 34px; margin: 0 12px;"></div>
                    <div style="min-width: 0;">
                        <h3 class="ds-banner-title" style="font-size: 16.5px;">Update Quarterly Budget &mdash; {{ $department->name }}</h3>
                        <p style="margin: 2px 0 0; font-size: 11.5px; color: #E3F2FD;">Upload Excel (.xlsx / .csv) or paste rows to update existing matching budget heads cleanly for the next quarter.</p>
                    </div>
                </div>

                <button type="button" onclick="closeQuarterlyUpdateModal()" style="position: relative; z-index: 3; border: none; background: rgba(255,255,255,0.18); color: #FFFFFF; width: 32px; height: 32px; border-radius: 8px; font-size: 19px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">&times;</button>
            </div>

            <!-- Scrollable Body -->
            <div style="padding: 10px 16px; overflow-y: auto; display: flex; flex-direction: column; gap: 9px; flex: 1; min-height: 0; background: #FAFCFF;">
                <!-- Locked Target Department Strip -->
                <div style="padding: 7px 12px; background: #FFFFFF; border: 1.5px solid #B6D4F6; border-radius: 10px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;">
                    <div style="display: flex; align-items: center; gap: 9px;">
                        <span style="width: 32px; height: 32px; border-radius: 8px; background: #EFF6FF; color: #0052B4; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 14px;">
                            <i class="fa-solid fa-building-columns"></i>
                        </span>
                        <div>
                            <div style="font-size: 10.5px; font-weight: 600; color: #64748B; line-height: 1.1;">Locked Target Department</div>
                            <div style="font-size: 13px; font-weight: 800; color: #0B2863; margin-top: 1px;">{{ $department->name }} ({{ $department->code }})</div>
                        </div>
                    </div>
                    <span class="ds-status-imported" style="font-size: 11px; padding: 2px 10px;">
                        <i class="fa-solid fa-circle-check"></i> Auto-Verified
                    </span>
                </div>

                <!-- Financial Year & Target Quarter Selectors -->
                <div style="padding: 8px 12px; background: #FFFFFF; border: 1.5px solid #B6D4F6; border-radius: 10px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 9px;">
                        <span style="width: 32px; height: 32px; border-radius: 8px; background: #EFF6FF; color: #0052B4; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                            <i class="fa-solid fa-calendar"></i>
                        </span>
                        <div style="flex: 1; min-width: 0;">
                            <label for="qu_financial_year" style="display: block; font-size: 10.5px; font-weight: 700; color: #0052B4; margin-bottom: 2px;">Financial Year</label>
                            <select id="qu_financial_year" x-model="financialYear" @change="revalidateAll()" class="ds-cselect-filter" style="width: 100%; height: 32px; font-weight: 600; font-size: 12.5px;">
                                @foreach(collect(['2025-2026', '2026-2027', '2027-2028', $selectedYear])->unique()->values() as $yrOpt)
                                    <option value="{{ $yrOpt }}">{{ $yrOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 9px;">
                        <span style="width: 32px; height: 32px; border-radius: 8px; background: #EFF6FF; color: #0052B4; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                            <i class="fa-solid fa-calendar-check"></i>
                        </span>
                        <div style="flex: 1; min-width: 0;">
                            <label for="qu_quarter" style="display: block; font-size: 10.5px; font-weight: 700; color: #0052B4; margin-bottom: 2px;">Target Quarter</label>
                            <select id="qu_quarter" x-model="quarter" @change="revalidateAll()" class="ds-cselect-filter" style="width: 100%; height: 32px; font-weight: 600; font-size: 12.5px;">
                                <option value="1st Qtr">1st Qtr (Q1)</option>
                                <option value="2nd Qtr">2nd Qtr (Q2)</option>
                                <option value="3rd Qtr">3rd Qtr (Q3)</option>
                                <option value="4th Qtr">4th Qtr (Q4)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Upload Excel File (.xlsx / .csv) & Paste Excel Data Buttons -->
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                        <label class="ds-btn ds-btn-primary" style="cursor: pointer; margin: 0; height: 33px; font-size: 12px;">
                            <i class="fa-solid fa-file-arrow-up"></i>
                            <span x-text="uploading ? 'Reading Spreadsheet...' : 'Choose Excel File (.xlsx / .csv)'">Choose Excel File (.xlsx / .csv)</span>
                            <input type="file" accept=".xlsx,.csv,.txt,.tsv" @change="uploadExcel($event)" class="hidden">
                        </label>
                        <button type="button" @click="activatePasteMode()" class="ds-btn ds-btn-white" style="height: 33px; font-size: 12px;">
                            <i class="fa-solid fa-paste" style="color: #0052B4;"></i>
                            <span>Paste Excel Data</span>
                        </button>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                        <span x-show="uploadedFileName !== ''" style="font-size: 12px; font-weight: 700; color: #15803D;" x-text="'Loaded File: ' + uploadedFileName"></span>
                        <button type="button" @click="wideTable = !wideTable" class="ds-btn ds-btn-white" style="height: 31px; padding: 0 11px; font-size: 11.5px;">
                            <i class="fa-solid" :class="wideTable ? 'fa-compress' : 'fa-expand'" style="color: #0052B4;"></i>
                            <span x-text="wideTable ? 'Compact Size' : 'Expand Table'">Expand Table</span>
                        </button>
                        <button type="button" x-show="rawText.length > 0 || rows.length > 0" @click="clearAll()" style="border: none; background: transparent; color: #DC2626; font-size: 12px; font-weight: 700; cursor: pointer;">
                            <i class="fa-solid fa-eraser" style="margin-right: 4px;"></i>Clear Imported Data
                        </button>
                    </div>
                </div>

                <!-- Paste Tab-Separated Rows Box -->
                <div x-show="showPasteBox">
                    <label style="display: block; font-size: 10.5px; font-weight: 800; letter-spacing: 0.04em; color: #0B2863; margin-bottom: 3px;">
                        Or Paste Tab-Separated Excel Rows (Ctrl+V)
                    </label>
                    <textarea x-ref="pasteInput"
                              x-model="rawText"
                              @input="parsePasted()"
                              rows="2"
                              placeholder="Paste strictly 9 Excel columns for {{ $department->code }}: Year, Quarter, Cost Center, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Balance..."
                              style="width: 100%; padding: 8px 11px; border: 1.5px solid #9DC0EC; border-radius: 9px; background: #FFFFFF; font-size: 12px; color: #0F172A; outline: none; line-height: 1.35;"></textarea>
                </div>

                <!-- Validation Status Pills -->
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;" x-show="rows.length > 0 || parseError !== ''">
                    <div x-show="validRows.length > 0" class="ds-status-imported" style="padding: 5px 12px; border-radius: 8px;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span><span x-text="validRows.length"></span> Valid Budget Head Row(s) Ready</span>
                    </div>
                    <div x-show="invalidCount > 0" style="padding: 5px 12px; border-radius: 8px; background: #FFE4E6; border: 1px solid #FDA4AF; color: #DC2626; font-size: 12px; font-weight: 700;">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right: 4px;"></i>
                        <span x-text="invalidCount"></span> Row(s) Have Validation Errors
                    </div>
                    <div x-show="parseError !== ''" style="padding: 5px 12px; border-radius: 8px; background: #FFE4E6; border: 1px solid #FDA4AF; color: #DC2626; font-size: 12px; font-weight: 700;" x-text="parseError"></div>
                </div>

                <!-- Lock PDF Curved-Tab Data Preview & Validation Section -->
                <div class="ds-lock-section">
                    <div class="ds-section-strip" style="min-height: 38px;">
                        <div class="ds-tab-group">
                            <div class="ds-section-tab" style="min-width: 220px; font-size: 13px; padding: 5px 12px;">
                                <span class="ds-tab-ico" style="width: 26px; height: 26px; font-size: 12px;"><i class="fa-solid fa-layer-group"></i></span>
                                <span>Data Preview &amp; Validation</span>
                            </div>
                            <svg class="ds-curved-cap" style="min-height: 38px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>
                    </div>

                    <div class="ds-table-body" style="padding: 8px;">
                        <div class="ds-table-outer">
                            <table class="ds-lock-table" style="min-width: 900px; font-size: 11.5px;">
                                <thead>
                                    <tr>
                                        <th>Year</th>
                                        <th>Quarter</th>
                                        <th>Cost Center</th>
                                        <th>Account Head</th>
                                        <th>Head Description</th>
                                        <th>Original Budget</th>
                                        <th>Expenditure</th>
                                        <th>Released Budget</th>
                                        <th>Balance</th>
                                        <th style="width: 68px;">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="rows.length === 0">
                                        <tr>
                                            <td colspan="10" style="padding: 14px 12px; color: #64748B;">
                                                <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
                                                    <span style="width: 34px; height: 34px; border-radius: 9px; background: #EFF6FF; color: #0052B4; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0;">
                                                        <i class="fa-solid fa-file-arrow-up"></i>
                                                    </span>
                                                    <span style="font-weight: 600;">Upload an Excel workbook (.xlsx/.csv) or paste rows above to preview &amp; validate updates before saving.</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-for="row in rows" :key="row._id">
                                        <tr>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''" x-text="row.year"></td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''">
                                                <span class="ds-qtr-pill" x-text="row.quarter"></span>
                                            </td>
                                            <td :style="row.error ? 'background:#FFF1F2;font-weight:700;' : 'font-weight:700;'" x-text="row.cost_center"></td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''" style="font-weight: 700;" x-text="row.account_head"></td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''" style="text-align: left !important; padding-left: 12px;">
                                                <div style="font-weight: 700; color: #0B2863;" x-text="row.head_description"></div>
                                                <div x-show="row.error" style="color: #DC2626; font-weight: 700; font-size: 11px; margin-top: 2px;" x-text="row.error"></div>
                                            </td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''" style="font-weight: 700; color: #111827;" x-text="formatNum(row.original_budget)"></td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''" style="font-weight: 700; color: #DC2626;" x-text="formatNum(row.expenditure)"></td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''" style="font-weight: 700; color: #0052B4;" x-text="formatNum(row.released_budget)"></td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''" style="font-weight: 700; color: #15803D;" x-text="formatNum(row.released_budget_balance)"></td>
                                            <td :style="row.error ? 'background:#FFF1F2;' : ''">
                                                <button type="button" @click="removeRow(row._id)" class="ds-act-btn ds-act-del" title="Remove Row">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer & Form Submit (Color-Coded Totals Matching Reference Image 2 + Audio) -->
            <form method="POST"
                  action="{{ route('departments.quarterly-import.store', $department) }}"
                  @submit="submitQuarterImport($event)"
                  style="padding: 12px 20px; background: #F5F8FE; border-top: 1.5px solid #B6D4F6; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; flex-shrink: 0;">
                @csrf
                <input type="hidden" name="financial_year" :value="financialYear">
                <input type="hidden" name="quarter" :value="quarter">
                <input type="hidden" name="rows_json" x-ref="deptRowsJson">

                <div style="padding: 7px 14px; border-radius: 10px; background: #FFFFFF; border: 1.5px solid #B6D4F6; display: flex; flex-wrap: wrap; align-items: center; gap: 14px; font-size: 12.5px; font-weight: 700;">
                    <span style="color: #111827;">Orig: <strong x-text="'PKR ' + formatNum(totalOriginal)"></strong></span>
                    <span style="color: #CBD5E1;">|</span>
                    <span style="color: #334155;">Exp: <strong style="color: #DC2626;" x-text="'PKR ' + formatNum(totalExp)"></strong></span>
                    <span style="color: #CBD5E1;">|</span>
                    <span style="color: #334155;">Released: <strong style="color: #0052B4;" x-text="'PKR ' + formatNum(totalReleased)"></strong></span>
                    <span style="color: #CBD5E1;">|</span>
                    <span style="color: #334155;">Balance: <strong style="color: #15803D;" x-text="'PKR ' + formatNum(totalBalance)"></strong></span>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <button type="button" onclick="closeQuarterlyUpdateModal()" class="ds-btn ds-btn-white">
                        <i class="fa-solid fa-xmark"></i>
                        <span>Cancel</span>
                    </button>
                    <button type="submit"
                            :disabled="validRows.length === 0 || invalidCount > 0 || submitting"
                            :class="(validRows.length === 0 || invalidCount > 0 || submitting) ? 'opacity-50 cursor-not-allowed' : ''"
                            class="ds-btn ds-btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span x-text="submitting ? 'Updating Budget...' : 'Confirm & Update Quarterly Budget'">Confirm &amp; Update Quarterly Budget</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script for Page 04 Budget Details, Print Preview, Row Quarter View & Dynamic Budget Heads Modal -->
    <script>
        function departmentBudgetDetailsPage(headsList, initialQuarter) {
            window.__activeQuarterFilter = initialQuarter || 'all';
            return {
                allHeads: headsList || [],
                selectedQuarter: initialQuarter || 'all',
                openBannerMenu: '',
                searchQuery: '',
                currentPage: 1,
                pageSize: 5,

                formatMoney(val) {
                    return (Number(val) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },

                get filteredHeads() {
                    const q = (this.searchQuery || '').trim().toLowerCase();
                    const selQtr = this.selectedQuarter;

                    return this.allHeads
                        .filter(h => {
                            if (selQtr !== 'all') {
                                const hasQMap = Boolean(h.quarters_map && h.quarters_map[selQtr]);
                                const matchesLabel = (h.quarter || '').toLowerCase() === selQtr.toLowerCase();
                                if (!hasQMap && !matchesLabel) return false;
                            }
                            if (q !== '') {
                                const hay = `${h.head_code} ${h.head_name}`.toLowerCase();
                                if (!hay.includes(q)) return false;
                            }
                            return true;
                        })
                        .map(h => {
                            let viewRel = Number(h.released_budget) || 0;
                            let viewExp = Number(h.expenditure) || 0;
                            let viewBal = Number(h.released_balance) || 0;
                            let viewUtil = Number(h.utilization_pct) || 0;

                            if (selQtr !== 'all' && h.quarters_map && h.quarters_map[selQtr]) {
                                const qData = h.quarters_map[selQtr];
                                viewRel = Number(qData.released_budget) || 0;
                                viewExp = Number(qData.expenditure) || 0;
                                viewBal = Number(qData.released_balance) || 0;
                                viewUtil = Number(qData.utilization_pct) || 0;
                            }

                            return { ...h, viewRel, viewExp, viewBal, viewUtil };
                        });
                },

                get totalPages() {
                    return Math.max(1, Math.ceil(this.filteredHeads.length / this.pageSize));
                },

                get pagedHeads() {
                    if (this.currentPage > this.totalPages) this.currentPage = this.totalPages;
                    const start = (this.currentPage - 1) * this.pageSize;
                    return this.filteredHeads.slice(start, start + this.pageSize);
                },

                get filteredTotals() {
                    return this.filteredHeads.reduce((acc, h) => {
                        acc.original += Number(h.original_budget) || 0;
                        acc.expenditure += Number(h.viewExp) || 0;
                        acc.released += Number(h.viewRel) || 0;
                        acc.balance += Number(h.viewBal) || 0;
                        return acc;
                    }, { original: 0, expenditure: 0, released: 0, balance: 0 });
                }
            };
        }

        function openPrintPreviewReportModal() {
            document.getElementById('budget-print-preview-modal')?.classList.remove('hidden');
        }
        function closePrintPreviewReportModal() {
            document.getElementById('budget-print-preview-modal')?.classList.add('hidden');
        }
        function openExpenditureBillsModal() {
            document.getElementById('expenditure-bills-modal')?.classList.remove('hidden');
        }
        function closeExpenditureBillsModal() {
            document.getElementById('expenditure-bills-modal')?.classList.add('hidden');
        }

        const DEPARTMENT_HEAD_QUARTERS_MAP = @js($headQuartersMap);

        function openHeadQuarterViewModal(headId) {
            const head = DEPARTMENT_HEAD_QUARTERS_MAP[String(headId)] || DEPARTMENT_HEAD_QUARTERS_MAP[headId];
            if (!head) return;

            const fmt = (n) => 'PKR ' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('hqv-title').textContent = (head.head_code && head.head_code !== '-' ? head.head_code + ' — ' : '') + head.head_name;
            document.getElementById('hqv-subtitle').textContent = @js($department->name . ' (' . $department->code . ')') + ' • FY ' + head.year + (head.quarter && head.quarter !== '-' ? ' • Latest: ' + head.quarter : '');
            document.getElementById('hqv-orig').textContent = fmt(head.original_budget);
            document.getElementById('hqv-exp').textContent = fmt(head.expenditure);
            document.getElementById('hqv-rel').textContent = fmt(head.released_budget);
            document.getElementById('hqv-bal').textContent = fmt(head.released_balance);

            const tbody = document.getElementById('hqv-tbody');
            tbody.innerHTML = (head.quarters || []).map(q => {
                const statusBadge = q.has_data
                    ? '<span class="ds-status-imported"><i class="fa-solid fa-circle-check"></i> Imported</span>'
                    : '<span class="ds-status-pending"><i class="fa-solid fa-clock"></i> Not Available</span>';
                return `
                    <tr>
                        <td><span class="ds-qtr-pill">${escapeHtml(q.short_label)}</span></td>
                        <td style="font-weight:600;color:#334155;">${escapeHtml(q.date_label)}</td>
                        <td style="font-weight:700;color:#0052B4;">${fmt(q.released_budget)}</td>
                        <td style="font-weight:700;color:${q.expenditure > 0 ? '#DC2626' : '#64748B'};">${fmt(q.expenditure)}</td>
                        <td style="font-weight:700;color:#0052B4;">${fmt(q.ytd_released_budget)}</td>
                        <td style="font-weight:700;color:${q.ytd_expenditure > 0 ? '#DC2626' : '#64748B'};">${fmt(q.ytd_expenditure)}</td>
                        <td style="font-weight:700;color:${q.has_data ? '#15803D' : '#64748B'};">${fmt(q.released_budget_balance)}</td>
                        <td>${statusBadge}</td>
                    </tr>
                `;
            }).join('');

            document.getElementById('head-quarter-view-modal')?.classList.remove('hidden');
        }

        function closeHeadQuarterViewModal() {
            document.getElementById('head-quarter-view-modal')?.classList.add('hidden');
        }

        function bulkHeadDelete(allHeadIds) {
            return {
                allIds: allHeadIds || [],
                selectedIds: [],
                get allSelected() {
                    return this.allIds.length > 0 && this.selectedIds.length === this.allIds.length;
                },
                toggleAll(checked) {
                    this.selectedIds = checked ? [...this.allIds] : [];
                },
                triggerBulkDelete() {
                    if (this.selectedIds.length === 0) return;
                    const msg = `Are you sure you want to delete ${this.selectedIds.length} selected budget record(s)? Unselected records, the department, and records linked to existing bills are protected.`;
                    const submitDelete = () => document.getElementById('bulkHeadDeleteForm')?.submit();
                    window.openConfirmDeleteModal(msg, submitDelete);
                }
            };
        }

        let currentModalDeptId = {{ $department->id }};

        function openBudgetDetailModal(deptId, deptName, deptCode, originalBudget, targetQuarter = null) {
            currentModalDeptId = deptId;
            document.getElementById('form-dept-id').value = deptId;
            document.getElementById('modal-head-dept-name').textContent = deptName;
            document.getElementById('modal-head-dept-code').textContent = deptCode;
            document.getElementById('modal-dept-allocated-badge').textContent = 'PKR ' + Number(originalBudget).toLocaleString();
            const qSel = document.getElementById('form-head-quarter');
            if (qSel) {
                const chosen = (targetQuarter && targetQuarter !== 'all') ? targetQuarter : '1st Qtr';
                qSel.value = chosen;
            }

            document.getElementById('budget-detail-modal-overlay').classList.remove('hidden');
            loadBudgetHeads(deptId);
        }

        function closeBudgetDetailModal() {
            document.getElementById('budget-detail-modal-overlay').classList.add('hidden');
            window.location.reload();
        }

        function onHeadPresetChange(val) {
            const customInput = document.getElementById('form-head-custom');
            if (val === 'CUSTOM') {
                customInput.classList.remove('hidden');
                customInput.focus();
            } else {
                customInput.classList.add('hidden');
            }
        }

        function loadBudgetHeads(deptId) {
            const tbody = document.getElementById('modal-heads-tbody');
            tbody.innerHTML = `<tr><td colspan="7" class="py-6 text-center text-slate-400">Loading budget heads...</td></tr>`;

            fetch(`/departments/${deptId}/budget-heads?year=`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                renderModalHeads(data);
            })
            .catch(err => {
                tbody.innerHTML = `<tr><td colspan="7" class="py-4 text-center text-rose-500">Error loading heads.</td></tr>`;
            });
        }

        let loadedHeads = [];
        let editingHeadId = null;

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
                tbody.innerHTML = `<tr><td colspan="7" class="py-6 text-center text-slate-400">No budget heads added yet. Select a head below to allocate budget.</td></tr>`;
                return;
            }

            let html = '';
            heads.forEach(h => {
                const balance = Math.max(0, (parseFloat(h.released_budget) || 0) - (parseFloat(h.expenditure) || 0));
                html += `
                    <tr>
                        <td style="font-weight: 700; color: #475569;">${String(h.year || '2026-2027').replace(/^\s*FY\s+/i, '')}</td>
                        <td style="text-align: left !important; font-weight: 700; color: #0B2863;">${escapeHtml(h.head_name)}</td>
                        <td style="font-weight: 700;">${Number(h.original_budget).toLocaleString()}</td>
                        <td style="font-weight: 800; color: ${h.expenditure > 0 ? '#DC2626' : '#64748B'};">${Number(h.expenditure).toLocaleString()}</td>
                        <td style="font-weight: 700; color: #0052B4;">${Number(h.released_budget).toLocaleString()}</td>
                        <td style="font-weight: 700; color: #15803D;">${Number(balance).toLocaleString()}</td>
                        <td>
                            <div style="display: inline-flex; align-items: center; gap: 6px; justify-content: center;">
                                <button type="button" onclick="editBudgetHead(${h.id})" class="ds-act-btn" style="background:#DBEAFE;color:#0052B4;border:1px solid #93C5FD;" title="Edit head amounts">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" onclick="deleteBudgetHead(${h.id})" class="ds-act-btn" style="background:#FFE4E6;color:#DC2626;border:1px solid #FDA4AF;" title="Delete head">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        function editBudgetHead(id) {
            const h = loadedHeads.find(item => item.id == id);
            if (!h) return;

            editingHeadId = id;
            const presetSelect = document.getElementById('form-head-preset');
            const customInput = document.getElementById('form-head-custom');

            let found = false;
            for (let i = 0; i < presetSelect.options.length; i++) {
                if (presetSelect.options[i].value === h.head_name) {
                    presetSelect.selectedIndex = i;
                    found = true;
                    break;
                }
            }

            if (!found) {
                presetSelect.value = 'CUSTOM';
                customInput.value = h.head_name;
                customInput.classList.remove('hidden');
            } else {
                customInput.classList.add('hidden');
            }

            document.getElementById('form-head-original').value = h.original_budget;
            document.getElementById('form-head-released').value = h.released_budget;
            document.getElementById('form-head-bill-limit').value = h.max_one_bill_limit || '';

            const btn = document.getElementById('btn-save-head');
            btn.innerHTML = '<i class="fa-solid fa-check"></i><span>Update Head</span>';
            btn.className = 'ds-btn ds-btn-primary w-full';
            btn.style.height = '38px';
            btn.style.padding = '0 16px';

            let cancelBtn = document.getElementById('btn-cancel-edit-head');
            if (!cancelBtn) {
                cancelBtn = document.createElement('button');
                cancelBtn.type = 'button';
                cancelBtn.id = 'btn-cancel-edit-head';
                cancelBtn.textContent = 'Cancel Edit';
                cancelBtn.className = 'ds-btn ds-btn-white w-full';
                cancelBtn.style.height = '30px';
                cancelBtn.style.fontSize = '11.5px';
                cancelBtn.onclick = resetHeadForm;
                btn.parentNode.appendChild(cancelBtn);
            }
            cancelBtn.style.display = 'inline-flex';
        }

        function resetHeadForm() {
            editingHeadId = null;
            document.getElementById('form-head-preset').value = '';
            const custom = document.getElementById('form-head-custom');
            custom.value = '';
            custom.classList.add('hidden');
            document.getElementById('form-head-original').value = '';
            document.getElementById('form-head-released').value = '';
            document.getElementById('form-head-bill-limit').value = '';

            const btn = document.getElementById('btn-save-head');
            btn.innerHTML = '<i class="fa-solid fa-plus"></i><span>Add Head</span>';
            btn.className = 'ds-btn ds-btn-primary w-full';
            btn.style.height = '38px';
            btn.style.padding = '0 18px';

            const cancelBtn = document.getElementById('btn-cancel-edit-head');
            if (cancelBtn) cancelBtn.style.display = 'none';
        }

        function submitAddHeadForm(e) {
            e.preventDefault();
            const deptId = currentModalDeptId;
            if (!deptId) return;

            const presetSelect = document.getElementById('form-head-preset');
            const customInput = document.getElementById('form-head-custom');
            let headName = presetSelect.value === 'CUSTOM' ? customInput.value.trim() : presetSelect.value;

            if (!headName) {
                window.erpPopup.warning('Please select or specify a Detail Object Head.');
                return;
            }

            const originalBudget = document.getElementById('form-head-original').value;
            const releasedBudget = document.getElementById('form-head-released').value || 0;
            const maxOneBillLimit = document.getElementById('form-head-bill-limit').value || null;
            const quarterVal = document.getElementById('form-head-quarter')?.value || '1st Qtr';
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            const btn = document.getElementById('btn-save-head');
            btn.disabled = true;
            btn.textContent = editingHeadId ? 'Updating...' : 'Saving...';

            const url = editingHeadId ? `/budget-heads/${editingHeadId}` : `/departments/${deptId}/budget-heads`;
            const method = editingHeadId ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    head_name: headName,
                    original_budget: originalBudget,
                    released_budget: releasedBudget,
                    max_one_bill_limit: maxOneBillLimit,
                    quarter: quarterVal,
                    year: @json($modalFinancialYear ?? $selectedYear)
                })
            })
            .then(res => res.json())
            .then(res => {
                const wasEdit = Boolean(editingHeadId);
                btn.disabled = false;
                if (res && res.success === false && res.message) {
                    window.erpPopup.warning(res.message);
                } else {
                    resetHeadForm();
                    window.erpPopup.success(wasEdit ? 'Budget head updated successfully.' : 'Budget head created successfully.');
                }
                loadBudgetHeads(deptId);
            })
            .catch(err => {
                btn.disabled = false;
                btn.textContent = editingHeadId ? 'Update Head' : '+ Add Head';
                window.erpPopup.warning('Error saving budget head: ' + err.message);
            });
        }

        function deleteBudgetHead(headId) {
            const runDelete = function () {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                fetch(`/budget-heads/${headId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    }
                })
                .then(res => res.json())
                .then(res => {
                    if (res && res.success === false && res.message) {
                        window.erpPopup.warning(res.message);
                    } else {
                        window.erpPopup.success('Budget head removed successfully.');
                    }
                    if (currentModalDeptId) {
                        loadBudgetHeads(currentModalDeptId);
                    }
                })
                .catch(err => {
                    window.erpPopup.warning('Error deleting head: ' + err.message);
                });
            };
            window.openConfirmDeleteModal('Are you sure you want to delete this Detail Object Head?', runDelete);
        }

        function escapeHtml(text) {
            if (!text) return '';
            return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        function openQuarterlyUpdateModal() {
            document.getElementById('quarterly-update-modal-overlay')?.classList.remove('hidden');
        }
        function closeQuarterlyUpdateModal() {
            document.getElementById('quarterly-update-modal-overlay')?.classList.add('hidden');
        }

        function departmentQuarterUpdater() {
            const lockedCode = @js(strtoupper(trim((string) $department->code)));
            const lockedName = @js(trim((string) $department->name));

            return {
                financialYear: @js($modalFinancialYear ?? $selectedYear),
                quarter: @js($nextQuarterLabel),
                showPasteBox: true,
                wideTable: false,
                rawText: '',
                uploadedFileName: '',
                uploading: false,
                submitting: false,
                parseError: '',
                rows: [],
                nextId: 1,

                activatePasteMode() {
                    this.showPasteBox = true;
                    this.$nextTick(() => {
                        this.$refs.pasteInput?.focus();
                    });
                },

                get validRows() { return this.rows.filter(r => !r.error); },
                get invalidCount() { return this.rows.filter(r => !!r.error).length; },
                get totalOriginal() { return this.validRows.reduce((s, r) => s + (Number(r.original_budget) || 0), 0); },
                get totalExp() { return this.validRows.reduce((s, r) => s + (Number(r.expenditure) || 0), 0); },
                get totalReleased() { return this.validRows.reduce((s, r) => s + (Number(r.released_budget) || 0), 0); },
                get totalBalance() { return this.validRows.reduce((s, r) => s + (Number(r.released_budget_balance) || 0), 0); },

                clearAll() {
                    this.rawText = '';
                    this.uploadedFileName = '';
                    this.parseError = '';
                    this.rows = [];
                },
                formatNum(val) {
                    return (Number(val) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                parseNumber(val) {
                    if (val === undefined || val === null) return 0;
                    const cleaned = String(val).replace(/,/g, '').replace(/PKR/gi, '').trim();
                    if (cleaned === '' || cleaned === '-') return 0;
                    const num = Number(cleaned);
                    return Number.isFinite(num) ? num : NaN;
                },
                normYear(y) {
                    const clean = String(y || '').replace(/^\s*FY\s+/i, '').trim();
                    const m = clean.match(/^(\d{4})\s*-\s*(\d{2})$/);
                    return (m ? (m[1] + '-' + m[1].slice(0, 2) + m[2]) : clean).toUpperCase();
                },
                normQNum(q) {
                    const raw = String(q || '').trim().toLowerCase();
                    if (/^(q?1|1st|first)\b/.test(raw) || raw === '1') return 1;
                    if (/^(q?2|2nd|second)\b/.test(raw) || raw === '2') return 2;
                    if (/^(q?3|3rd|third)\b/.test(raw) || raw === '3') return 3;
                    if (/^(q?4|4th|fourth)\b/.test(raw) || raw === '4') return 4;
                    return null;
                },

                async uploadExcel(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploading = true;
                    this.parseError = '';
                    this.uploadedFileName = file.name;

                    const formData = new FormData();
                    formData.append('excel_file', file);
                    formData.append('financial_year', this.financialYear);
                    formData.append('quarter', this.quarter);
                    formData.append('department_id', '{{ $department->id }}');
                    formData.append('schema_context', 'dept_quarterly');

                    try {
                        const res = await fetch('{{ route("department-budgets.parse-excel") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.parseError = data.message || 'Unable to parse spreadsheet.';
                            this.rows = [];
                            return;
                        }
                        this.rawText = '';
                        this.rows = (data.rows || []).map(r => ({
                            _id: this.nextId++,
                            year: r.year || this.financialYear,
                            quarter: r.quarter || this.quarter,
                            cost_center: (r.cost_center || lockedCode).toUpperCase(),
                            department_name: r.department_name || lockedName,
                            account_head: (r.account_head || '').toUpperCase(),
                            head_description: r.head_description || '',
                            original_budget: Number(r.original_budget) || 0,
                            expenditure: Number(r.expenditure) || 0,
                            released_budget: Number(r.released_budget) || 0,
                            released_budget_balance: Number(r.released_budget_balance) || 0,
                            has_explicit_balance: Boolean(r.has_explicit_balance),
                            _rawInvalidNum: Boolean(r._raw_invalid_num),
                            _rawColCount: Number(r._raw_col_count || 10),
                            error: '',
                        }));
                        this.revalidateAll();
                    } catch (err) {
                        this.parseError = 'Failed to parse spreadsheet: ' + err.message;
                    } finally {
                        this.uploading = false;
                        event.target.value = '';
                    }
                },

                parsePasted() {
                    this.parseError = '';
                    this.rows = [];
                    const lines = this.rawText.replace(/\r\n/g, '\n').replace(/\r/g, '\n').split('\n').filter(l => l.trim() !== '');
                    let hasDeptNameCol = false;
                    for (let idx = 0; idx < lines.length; idx++) {
                        const line = lines[idx];
                        const cols = line.split('\t').map(c => c.trim());
                        if (idx === 0 && (/^(year|fy)$/i.test(cols[0] || '') || /cost\s*cent/i.test(cols[2] || '') || /account\s*head/i.test(cols.join(' ')))) {
                            hasDeptNameCol = cols.some(c => /department/i.test(c));
                            const expHdrCount = hasDeptNameCol ? 10 : 9;
                            if (cols.length !== expHdrCount) {
                                this.parseError = `Column mismatch: Preview table requires strictly 9 columns (Year, Quarter, Cost Center, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Balance). Found ${cols.length} header columns.`;
                                this.rows = [];
                                return;
                            }
                            continue;
                        }
                        const joined = cols.slice(0, 6).join(' ').toLowerCase();
                        if (/\b(total|grand total|sub total)\b/.test(joined) && (!cols[2] || !cols[3])) {
                            continue;
                        }
                        const expectedCols = hasDeptNameCol ? 10 : 9;
                        if (cols.length !== expectedCols) {
                            this.parseError = `Column mismatch on row ${idx + 1}: This table expects strictly ${expectedCols} columns (${hasDeptNameCol ? 'Year, Quarter, Cost Center, Department Name, ' : 'Year, Quarter, Cost Center, '}Account Head, Head Description, Original Budget, Expenditure, Released Budget, Balance). Found ${cols.length} columns.`;
                            this.rows = [];
                            return;
                        }
                        const offset = hasDeptNameCol ? 1 : 0;
                        const orig = this.parseNumber(cols[5 + offset]);
                        const exp = this.parseNumber(cols[6 + offset] === '' ? '0' : cols[6 + offset]);
                        const rel = this.parseNumber(cols[7 + offset]);
                        const hasExplicitBal = cols[8 + offset] !== undefined && cols[8 + offset].trim() !== '';
                        const bal = hasExplicitBal ? this.parseNumber(cols[8 + offset]) : (Number.isFinite(rel) && Number.isFinite(exp) ? Math.max(0, rel - exp) : NaN);
                        const headDesc = cols[4 + offset] || '';

                        if (/^[\d,\.\s\-]+$/.test(headDesc)) {
                            this.parseError = `Column alignment mismatch on row ${idx + 1}: Head Description cannot be numeric ('${headDesc}'). Remove extra/mismatched columns.`;
                            this.rows = [];
                            return;
                        }

                        this.rows.push({
                            _id: this.nextId++,
                            year: String(cols[0] || this.financialYear).replace(/^\s*FY\s+/i, '').trim() || this.financialYear,
                            quarter: cols[1] || this.quarter,
                            cost_center: (cols[2] || '').toUpperCase(),
                            department_name: hasDeptNameCol ? (cols[3] || lockedName) : lockedName,
                            account_head: (cols[3 + offset] || '').toUpperCase(),
                            head_description: headDesc,
                            original_budget: Number.isFinite(orig) ? orig : 0,
                            expenditure: Number.isFinite(exp) ? exp : 0,
                            released_budget: Number.isFinite(rel) ? rel : 0,
                            released_budget_balance: Number.isFinite(bal) ? bal : 0,
                            has_explicit_balance: hasExplicitBal,
                            _rawInvalidNum: Number.isNaN(orig) || Number.isNaN(exp) || Number.isNaN(rel) || (hasExplicitBal && Number.isNaN(bal)),
                            _rawColCount: cols.length,
                            error: '',
                        });
                    }
                    this.revalidateAll();
                },

                revalidateAll() {
                    const selYearNorm = this.normYear(this.financialYear);
                    const selQNum = this.normQNum(this.quarter);
                    const seenHeads = new Set();

                    this.rows.forEach(row => {
                        row.cost_center = (row.cost_center || '').toUpperCase().trim();
                        row.account_head = (row.account_head || '').toUpperCase().trim();

                        if (row._rawColCount < 9) {
                            row.error = 'Incomplete column structure (expected at least 9 columns).';
                            return;
                        }
                        if (row.cost_center !== '' && row.cost_center !== lockedCode) {
                            row.error = `Wrong department (${row.cost_center}). This modal is locked to ${lockedCode}.`;
                            return;
                        }
                        if (this.normYear(row.year) !== selYearNorm) {
                            row.error = `Year mismatch (${row.year} vs selected ${this.financialYear}).`;
                            return;
                        }
                        const rowQ = this.normQNum(row.quarter);
                        if (rowQ !== null && selQNum !== null && rowQ !== selQNum) {
                            row.error = `Quarter mismatch (${row.quarter} vs selected ${this.quarter}).`;
                            return;
                        }
                        if (!row.account_head || !row.head_description) {
                            row.error = 'Account Head and Description are required.';
                            return;
                        }
                        const normHead = row.account_head.replace(/[\s\-_]+/g, '');
                        if (seenHeads.has(normHead)) {
                            row.error = `Duplicate Account Head "${row.account_head}" inside upload.`;
                            return;
                        }
                        seenHeads.add(normHead);

                        if (row._rawInvalidNum || row.original_budget < 0 || row.expenditure < 0 || row.released_budget < 0 || row.released_budget_balance < 0) {
                            row.error = 'Invalid or negative budget amount.';
                            return;
                        }
                        row.error = '';
                    });
                },

                removeRow(id) {
                    this.rows = this.rows.filter(r => r._id !== id);
                    this.revalidateAll();
                },

                submitQuarterImport(e) {
                    if (this.validRows.length === 0 || this.invalidCount > 0 || this.submitting) {
                        e.preventDefault();
                        return;
                    }
                    this.submitting = true;
                    this.$refs.deptRowsJson.value = JSON.stringify(this.validRows.map(r => ({
                        year: r.year,
                        quarter: r.quarter,
                        cost_center: r.cost_center || lockedCode,
                        department_name: r.department_name || lockedName,
                        account_head: r.account_head,
                        head_description: r.head_description,
                        original_budget: r.original_budget,
                        expenditure: r.expenditure,
                        released_budget: r.released_budget,
                        released_budget_balance: r.released_budget_balance,
                        has_explicit_balance: Boolean(r.has_explicit_balance),
                    })));
                }
            };
        }
    </script>
</x-app-layout>
