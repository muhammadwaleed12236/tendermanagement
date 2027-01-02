<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .tcm-page,
        .tcm-page *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .tcm-page i[class*="fa-"] {
            box-sizing: border-box;
            line-height: 1;
        }

        .tcm-page {
            background: #F4F7FB;
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
        }

        .tcm-container {
            max-width: 1460px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard matching Create New Tender) */
        .tcm-header-card {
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

        .tcm-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }

        .tcm-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.22;
            pointer-events: none;
            line-height: 0;
        }

        @media (min-width: 768px) {
            .tcm-banner-secretariat {
                display: block;
            }
        }

        .tcm-header-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }

        .tcm-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
            flex-shrink: 0;
        }

        .tcm-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }

        .tcm-header-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
            letter-spacing: -0.01em;
        }

        .tcm-header-sub {
            margin: 2px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }

        .tcm-header-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            position: relative;
            z-index: 3;
        }

        .tcm-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 38px;
            padding: 0 15px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1px solid #BFD7F5;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.08);
            transition: all 0.15s ease;
        }

        .tcm-btn-outline:hover {
            background: #F1F6FF;
            border-color: #93C5FD;
        }

        .tcm-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 38px;
            padding: 0 18px;
            border-radius: 9px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.28);
            transition: all 0.15s ease;
        }

        .tcm-btn-primary:hover {
            filter: brightness(1.06);
        }

        /* 2. LOCKED CURVED TAB SECTION HEADER (Master PDF Pages 1-3) */
        .tcm-section-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }

        .tcm-section-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            min-height: 48px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            padding-right: 16px;
        }

        .tcm-tab-group {
            display: flex;
            align-items: stretch;
            min-width: 0;
        }

        .tcm-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 15.5px;
            font-weight: 700;
            line-height: 22px;
            white-space: nowrap;
            width: 290px;
        }

        .tcm-section-tab-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
        }

        .tcm-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }

        .tcm-section-body {
            padding: 14px 16px;
            background: #FFFFFF;
        }

        /* 3. LOCKED CURVED WAVE SUMMARY CARDS (Pages 9-11 — Sidebar-Aware Balanced Grid) */
        .tcm-kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        @media (min-width: 1160px) {
            .tcm-kpi-grid {
                grid-template-columns: repeat(6, minmax(0, 1fr));
            }
        }
        @media (min-width: 1160px) and (max-width: 1480px) {
            .tcm-kpi-grid {
                gap: 10px;
            }
            .tcm-kpi-card,
            .tcm-fin-card {
                padding: 11px 10px 17px !important;
                gap: 8px !important;
                min-height: 82px !important;
                border-radius: 16px !important;
            }
            .tcm-card-ico {
                width: 36px !important;
                height: 36px !important;
                border-radius: 10px !important;
                font-size: 15px !important;
            }
            .tcm-card-val {
                font-size: 16px !important;
            }
        }

        @media (max-width: 820px) {
            .tcm-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            .tcm-kpi-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (min-width: 320px) and (max-width: 480px) {
            .tcm-section-tab {
                width: auto;
            }
        }

        .tcm-kpi-card,
        .tcm-fin-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 15px 14px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 2px solid #5900B8;
            background: #FFFFFF;
            text-decoration: none;
            min-height: 102px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }

        .tcm-kpi-card:hover,
        .tcm-fin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(15, 23, 42, 0.10);
        }

        .tcm-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 25px;
            pointer-events: none;
            z-index: 1;
        }

        /* Lock PDF Exact Palettes (Pages 9-10) */
        .tcm-pal-navy {
            background: #EAF0FA;
            border-color: #173870;
        }
        .tcm-pal-navy .tcm-card-ico { background: #173870; border-bottom: 4px solid #0b1c3b; box-shadow: 0 8px 18px rgba(23, 56, 112, 0.35); }
        .tcm-pal-navy .tcm-card-title { color: #173870; }

        .tcm-pal-green {
            background: #EDF5E9;
            border-color: #315D32;
        }
        .tcm-pal-green .tcm-card-ico { background: #315D32; border-bottom: 4px solid #183219; box-shadow: 0 8px 18px rgba(49, 93, 50, 0.35); }
        .tcm-pal-green .tcm-card-title { color: #315D32; }

        .tcm-pal-purple {
            background: #F3E8FF;
            border-color: #5900B8;
        }
        .tcm-pal-purple .tcm-card-ico { background: #5900B8; border-bottom: 4px solid #300066; box-shadow: 0 8px 18px rgba(89, 0, 184, 0.35); }
        .tcm-pal-purple .tcm-card-title { color: #5900B8; }

        .tcm-pal-burgundy {
            background: #FCEBF0;
            border-color: #881E3F;
        }
        .tcm-pal-burgundy .tcm-card-ico { background: #881E3F; border-bottom: 4px solid #4c0d21; box-shadow: 0 8px 18px rgba(136, 30, 63, 0.35); }
        .tcm-pal-burgundy .tcm-card-title { color: #881E3F; }

        .tcm-pal-cyan {
            background: #E4F4F8;
            border-color: #08718A;
        }
        .tcm-pal-cyan .tcm-card-ico { background: #08718A; border-bottom: 4px solid #044150; box-shadow: 0 8px 18px rgba(8, 113, 138, 0.35); }
        .tcm-pal-cyan .tcm-card-title { color: #08718A; }

        .tcm-pal-orange {
            background: #FFF0DF;
            border-color: #B94E00;
        }
        .tcm-pal-orange .tcm-card-ico { background: #B94E00; border-bottom: 4px solid #6b2b00; box-shadow: 0 8px 18px rgba(185, 78, 0, 0.35); }
        .tcm-pal-orange .tcm-card-title { color: #B94E00; }

        .tcm-pal-charcoal {
            background: #EEF1F4;
            border-color: #46515F;
        }
        .tcm-pal-charcoal .tcm-card-ico { background: #46515F; border-bottom: 4px solid #242a33; box-shadow: 0 8px 18px rgba(70, 81, 95, 0.35); }
        .tcm-pal-charcoal .tcm-card-title { color: #46515F; }

        .tcm-pal-plum {
            background: #F7EAF4;
            border-color: #702D67;
        }
        .tcm-pal-plum .tcm-card-ico { background: #702D67; border-bottom: 4px solid #3e1539; box-shadow: 0 8px 18px rgba(112, 45, 103, 0.35); }
        .tcm-pal-plum .tcm-card-title { color: #702D67; }

        .tcm-pal-mocha {
            background: #F3ECE6;
            border-color: #634331;
        }
        .tcm-pal-mocha .tcm-card-ico { background: #634331; border-bottom: 4px solid #382318; box-shadow: 0 8px 18px rgba(99, 67, 49, 0.35); }
        .tcm-pal-mocha .tcm-card-title { color: #634331; }

        .tcm-kpi-active,
        .tcm-fin-active {
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.34), 0 8px 18px rgba(15, 23, 42, 0.14) !important;
            transform: translateY(-2px);
        }

        .tcm-card-ico {
            position: relative;
            z-index: 2;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #FFFFFF;
            font-size: 22px;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .tcm-kpi-card:hover .tcm-card-ico,
        .tcm-fin-card:hover .tcm-card-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .tcm-card-ico i {
            font-size: 22px;
            color: #FFFFFF;
        }
        .tcm-card-ico svg {
            width: 25px;
            height: 25px;
            display: block;
        }

        .tcm-card-content {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }

        .tcm-card-title {
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 3px;
        }

        .tcm-card-val {
            font-size: 24px;
            font-weight: 800;
            color: #111111;
            line-height: 1.1;
            margin: 2px 0;
        }

        .tcm-card-val-sm {
            font-size: 16.5px;
            font-weight: 800;
            color: #111111;
            line-height: 1.2;
            margin: 3px 0;
            white-space: nowrap;
        }

        .tcm-card-sub {
            font-size: 11px;
            font-weight: 600;
            color: #0B2863;
            line-height: 1.25;
            margin-top: 2px;
        }

        /* 6-Control Filter Bar */
        .tcm-filter-bar {
            display: grid;
            grid-template-columns: 1.75fr 1.1fr 0.9fr 1.25fr auto auto;
            gap: 10px;
            align-items: center;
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
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            height: 41px;
            padding: 0 12px;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
        }

        .tcm-input-wrap svg.tcm-field-icon,
        .tcm-input-wrap i.tcm-field-icon {
            color: #16489E;
            flex-shrink: 0;
            margin-right: 8px;
        }

        .tcm-input,
        .tcm-select {
            width: 100%;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            color: #0B2863;
            padding: 0;
        }

        .tcm-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            height: 100%;
            line-height: 38px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding: 0 30px 0 12px;
            cursor: pointer;
            font-weight: 600;
        }
        .tcm-input-wrap.tcm-select-wrap { padding: 0; position: relative; border: none; background: transparent; box-shadow: none; overflow: visible; }
        .tcm-cselect { position: relative; width: 100%; height: 41px; }
        .tcm-cselect-btn {
            width: 100%;
            height: 41px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #0B2863;
            padding: 0 30px 0 12px;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            text-align: left;
            cursor: pointer;
        }
        .tcm-cselect-btn span.tcm-cselect-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
        }
        .tcm-cselect.open .tcm-cselect-btn,
        .tcm-cselect-btn:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .tcm-cselect-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            min-width: 100%;
            width: max-content;
            max-width: 340px;
            max-height: 270px;
            overflow-y: auto;
            background: #FFFFFF;
            border: 1.5px solid #7CA9E6;
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(15, 41, 74, 0.18);
            padding: 4px 0;
            z-index: 80;
        }
        .tcm-cselect.open .tcm-cselect-menu { display: block; }
        .tcm-cselect-opt {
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
        .tcm-cselect-opt:hover { background: #EFF6FF; color: #0B2863; }
        .tcm-cselect-opt.is-selected { background: #0A58CA; color: #FFFFFF; }
        .tcm-select option { font-weight: 600; }

        .tcm-input::placeholder {
            color: #64748B;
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
            color: #0B2863;
            padding: 0;
        }

        .tcm-btn-search {
            height: 41px;
            padding: 0 18px;
            border-radius: 10px;
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border: 1px solid #0B4AB8;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(13, 82, 201, 0.25);
        }

        .tcm-btn-reset {
            height: 41px;
            padding: 0 16px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1px solid #BDD3F0;
            color: #0B2863;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
        }

        /* Register Tabs */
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
            height: 33px;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            border: 1px solid #BDD3F0;
            background: #FFFFFF;
            color: #0B2863;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .tcm-tab-btn.active {
            background: linear-gradient(180deg, #1D75F0 0%, #0C52C9 100%);
            border-color: #0B4AB8;
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(13, 82, 201, 0.25);
        }

        /* LOCKED GLOBAL MASTER TABLE DESIGN (Matching Tender Register + Theme Scrollbar) */
        .tcm-table-outer {
            padding: 12px 14px 14px;
            background: #FFFFFF;
        }

        .tcm-table-wrap {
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

        .tcm-table-wrap::-webkit-scrollbar {
            height: 9px;
            width: 9px;
        }

        .tcm-table-wrap::-webkit-scrollbar-track {
            background: #EAF2FD;
            border-radius: 999px;
            border: 1px solid #CFE3FA;
        }

        .tcm-table-wrap::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #1E6BE3 0%, #0866D9 100%);
            border-radius: 999px;
            border: 2px solid #EAF2FD;
        }

        .tcm-table-wrap::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(90deg, #0052B4 0%, #003A9B 100%);
        }

        .tcm-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            min-width: 0;
            table-layout: auto;
            background: #FFFFFF;
        }

        .tcm-table thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 11.5px;
            font-weight: 600;
            text-align: center;
            padding: 8px 6px;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            white-space: nowrap;
            line-height: 1.22;
            vertical-align: middle;
        }

        .tcm-table tbody td {
            background: #FFFFFF;
            padding: 7px 6px;
            font-size: 11.5px;
            font-weight: 400;
            color: #111111;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            overflow-wrap: break-word;
        }

        .tcm-table tbody tr:hover td {
            background: #F5F9FF;
        }

        .tcm-td-left {
            text-align: center !important;
        }

        .tcm-cell-title {
            font-size: 12px;
            font-weight: 500;
            color: #0F172A;
            line-height: 1.35;
        }

        /* Procedure Pills */
        .tcm-proc-pill {
            display: inline-block;
            margin-top: 5px;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 500;
        }

        .tcm-proc-1e {
            background: #DBEAFE;
            border: 1px solid #93C5FD;
            color: #1E40AF;
        }

        .tcm-proc-2e {
            background: #FEF3C7;
            border: 1px solid #FCD34D;
            color: #92400E;
        }

        /* Status Pills */
        .tcm-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            margin-top: 4px;
            white-space: nowrap;
        }

        .tcm-pill-green {
            background: #DCFCE7;
            border: 1px solid #86EFAC;
            color: #15803D;
        }

        /* Exact Specification PDF Awarded Status Button (Sized to match Pending pill) */
        .awarded-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 3px 9px;
            margin-top: 4px;
            background: #DCFCE7;
            border: 1px solid #86EFAC;
            border-radius: 50px;
            color: #14532D;
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 700;
            line-height: normal;
            box-shadow: 0 1px 3px rgba(22, 101, 52, 0.08);
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .awarded-btn:hover {
            background: #BBF7D0;
            border-color: #4ADE80;
        }
        .awarded-btn svg,
        .awarded-btn i {
            width: 13px;
            height: 13px;
            color: #15803D;
            flex-shrink: 0;
        }

        .tcm-pill-blue {
            background: #DBEAFE;
            border: 1px solid #93C5FD;
            color: #1D4ED8;
        }

        .tcm-pill-amber {
            background: #FEF3C7;
            border: 1px solid #FCD34D;
            color: #B45309;
        }

        .tcm-pill-red {
            background: #FEE2E2;
            border: 1px solid #FCA5A5;
            color: #B91C1C;
        }

        .tcm-pill-gray {
            background: #F1F5F9;
            border: 1px solid #CBD5E1;
            color: #475569;
        }

        /* Documents Grid */
        .tcm-docs-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(112px, 1fr));
            gap: 5px;
        }

        .tcm-doc-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 7px;
            font-size: 10.5px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
            transition: filter 0.15s ease;
        }

        .tcm-doc-btn:hover {
            filter: brightness(0.95);
        }

        .tcm-doc-bid {
            background: #EFF6FF;
            border-color: #BFDBFE;
            color: #1E3A8A;
        }

        .tcm-doc-loi {
            background: #FFFBEB;
            border-color: #FDE68A;
            color: #78350F;
        }

        .tcm-doc-perf {
            background: #ECFDF5;
            border-color: #BBF7D0;
            color: #14532D;
        }

        .tcm-doc-award {
            background: #FDF2F8;
            border-color: #FBCFE8;
            color: #831843;
        }

        .tcm-doc-contract {
            background: #FAF5FF;
            border-color: #D8B4FE;
            color: #6B21A8;
        }

        .tcm-doc-disabled {
            background: #F8FAFC;
            border-color: #E2E8F0;
            color: #94A3B8;
        }

        .tcm-inv-cell {
            display: inline-flex;
            align-items: flex-start;
            gap: 8px;
            text-align: left;
        }

        .tcm-inv-icon-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #EFF6FF;
            color: #0B5ED7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .tcm-doc-pending-box {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 9px;
            border-radius: 8px;
            background: #F8FBFF;
            border: 1px solid #D5E4F8;
            color: #0B2863;
            font-size: 10.5px;
            font-weight: 600;
            text-align: left;
            line-height: 1.25;
            max-width: 195px;
        }

        /* Invoice Status Dropdown */
        .tcm-inv-wrap {
            position: relative;
            display: inline-block;
        }

        .tcm-inv-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
            border: 1px solid transparent;
        }

        .tcm-inv-generated {
            background: #16A34A;
            color: #FFFFFF;
            border-color: #15803D;
        }

        .tcm-inv-completed {
            background: #1565C0;
            color: #FFFFFF;
            border-color: #0D47A1;
        }

        .tcm-inv-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 4px;
            width: 130px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
            z-index: 50;
            padding: 4px;
            display: none;
        }

        .tcm-inv-menu.open {
            display: block;
        }

        .tcm-inv-opt {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 6px 9px;
            border: none;
            background: transparent;
            font-size: 12px;
            font-weight: 600;
            color: #0F172A;
            border-radius: 6px;
            cursor: pointer;
            text-align: left;
        }

        .tcm-inv-opt:hover {
            background: #EFF6FF;
        }

        /* LOCKED GLOBAL MASTER CIRCULAR ACTION BUTTONS (Matching Tender Register) */
        .tcm-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .tcm-circle-btn {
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

        .tcm-circle-btn:hover {
            transform: scale(1.07);
            filter: brightness(0.95);
        }

        .tcm-circle-view {
            background: #DCFCE7;
            color: #15803D;
        }

        .tcm-circle-edit {
            background: #FEF9C3;
            color: #B45309;
        }

        .tcm-circle-doc {
            background: #F3E8FF;
            color: #6B21A8;
        }

        .tcm-circle-del {
            background: #FEE2E2;
            color: #DC2626;
        }

        /* LOCKED PAGE 12 PAGINATION */
        .tcm-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: #FFFFFF;
            border-top: 1px solid #E3F2FD;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
        }

        .tcm-pagination {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .tcm-pg-btn {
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

        .tcm-pg-btn:hover:not(.disabled):not(.active) {
            background: #EFF6FF;
            border-color: #93C5FD;
        }

        .tcm-pg-btn.active {
            background: #1565C0;
            border-color: #1565C0;
            color: #FFFFFF;
        }

        .tcm-pg-btn.disabled {
            color: #9CA3AF;
            background: #F9FAFB;
            pointer-events: none;
        }

        /* Bottom Status Flow Bar */
        .tcm-bottom-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .tcm-flow-card {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 12px;
            padding: 9px 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .tcm-flow-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 700;
            color: #0B2863;
        }

        .tcm-flow-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 0;
        }

        .tcm-bottom-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Quick Add Contract Modal */
        .tcm-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9990;
            padding: 20px;
        }

        .tcm-modal-backdrop.open {
            display: flex;
        }

        .tcm-modal-box {
            width: 100%;
            max-width: 520px;
            background: #FFFFFF;
            border-radius: 14px;
            border: 1.5px solid #BFDBFE;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.2);
            overflow: hidden;
        }
        .tcm-view-box {
            width: 100%;
            max-width: 1060px;
            max-height: 90vh;
            background: #F4F7FB;
            border-radius: 16px;
            border: 2px solid #1565C0;
            box-shadow: 0 24px 54px rgba(15, 23, 42, 0.28);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .tcm-view-scroll {
            padding: 14px 16px;
            overflow-y: auto;
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .tcm-view-strip {
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 12px;
            padding: 12px 16px;
            display: grid;
            grid-template-columns: 0.9fr 1.6fr 1.3fr auto;
            gap: 14px;
            align-items: center;
        }
        .tcm-view-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            align-items: stretch;
        }
        @media (max-width: 820px) {
            .tcm-view-strip, .tcm-view-grid { grid-template-columns: 1fr; }
        }
        .tcm-view-card {
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .tcm-view-card-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 9px 14px;
            font-size: 13.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tcm-view-kv {
            width: 100%;
            border-collapse: collapse;
        }
        .tcm-view-kv td {
            padding: 7px 12px;
            border-bottom: 1px solid #EEF2F7;
            font-size: 12px;
            vertical-align: middle;
        }
        .tcm-view-kv tr:last-child td { border-bottom: none; }
        .tcm-view-kv td:first-child { color: #334155; font-weight: 600; width: 45%; }
        .tcm-view-kv td:last-child { color: #0F172A; font-weight: 700; }
        .tcm-view-mini-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            padding: 12px;
        }
        .tcm-view-mini {
            background: #F8FBFF;
            border: 1px solid #BFDBFE;
            border-radius: 9px;
            padding: 9px 10px;
            text-align: center;
        }
        .tcm-sd-mini-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            padding: 10px 12px;
            border-bottom: 1px solid #EEF2F7;
        }
        .tcm-sd-mini {
            border-radius: 9px;
            padding: 8px 11px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 9px;
        }
        .tcm-sd-mini > div {
            flex: 1 1 auto;
            min-width: 0;
            text-align: center;
        }
        .tcm-fin-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            padding: 12px;
        }
        .tcm-fin-box {
            border-radius: 10px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
        }
        .tcm-fin-box > div {
            flex: 1 1 auto;
            min-width: 0;
            text-align: center;
        }
        .tcm-fin-ico {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .tcm-modal-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            font-weight: 700;
            font-size: 15px;
        }

        .tcm-modal-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        @media print {
            .tcm-no-print {
                display: none !important;
            }

            .tcm-page {
                background: #FFFFFF !important;
                padding: 0 !important;
            }
        }
    </style>

    @php
        $activeTab = request('record_type', 'all');
        $activeCardFilter = request('card_filter', '');
    @endphp

    <div class="tcm-page">
        <div class="tcm-container">

            @if(session('success'))
                <div
                    style="background:#ECFDF5; border:1px solid #86EFAC; color:#14532D; padding:11px 16px; border-radius:10px; font-size:13px; font-weight:600; display:flex; align-items:center; justify-content:space-between;">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()"
                        style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                </div>
            @endif

            {{-- 1. MASTER HEADER BANNER (Locked PDF Standard) --}}
            <div class="tcm-header-card">
                <svg class="tcm-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5"
                        fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6"
                        fill-opacity="0.45" />
                </svg>

                <div class="tcm-banner-secretariat" aria-hidden="true">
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
                        <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z"
                            fill="#0066CC" />
                        <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="tcm-header-left">
                    <div class="tcm-header-icon" aria-hidden="true">
                        <x-master-icon type="contract_reports" />
                    </div>
                    <div class="tcm-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="tcm-header-title">Tender &amp; Contract Management</h1>
                        <p class="tcm-header-sub">Manage Interested Tenders, Awards, Securities, Contracts, Invoices &amp;
                            Payment Status</p>
                    </div>
                </div>

                <div class="tcm-header-actions tcm-no-print" style="margin-left:auto;">
                    <a href="{{ route('tenders.index') }}" class="tcm-btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M10.7 19.3a1 1 0 0 1-1.4 0l-6-6a1 1 0 0 1 0-1.4l6-6a1 1 0 1 1 1.4 1.4L6.42 11.5H20a1 1 0 1 1 0 2H6.42l4.28 4.2a1 1 0 0 1 0 1.6z" />
                        </svg>
                        <span>Tender Register</span>
                    </a>
                    <a href="{{ route('tenders.reports.export', request()->query()) }}" class="tcm-btn-outline">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 3a1 1 0 0 1 1 1v8.59l2.3-2.3a1 1 0 1 1 1.4 1.42l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.42L11 12.59V4a1 1 0 0 1 1-1zm-7 14a1 1 0 0 1 1 1v1h12v-1a1 1 0 1 1 2 0v2a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1z" />
                        </svg>
                        <span>Export Report</span>
                    </a>
                </div>
            </div>

            {{-- 2. TENDER & WORKFLOW STATUS (6 LOCKED CURVED WAVE KPI CARDS) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-tab-group">
                        <div class="tcm-section-tab">
                            <span class="tcm-section-tab-icon" aria-hidden="true">
                                <i class="fa-solid fa-diagram-project"></i>
                            </span>
                            <span>Tender &amp; Workflow Status</span>
                        </div>
                        <svg class="tcm-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>
                </div>
                <div class="tcm-section-body">
                    <div class="tcm-kpi-grid">
                        <!-- 1. Total Tenders (07. Midnight Navy) -->
                        <a href="{{ route('tenders.reports') }}"
                            class="tcm-kpi-card tcm-pal-navy {{ $activeCardFilter === '' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Total Tenders</div>
                                <div class="tcm-card-val">{{ str_pad((string) ($totalCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-card-sub">All Listed Tenders</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 2. Pending Tender (Premium Orange) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'pending']) }}"
                            class="tcm-kpi-card tcm-pal-orange {{ $activeCardFilter === 'pending' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Pending Tender</div>
                                <div class="tcm-card-val">{{ str_pad((string) ($pendingCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-card-sub">Action Pending</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F8D7B8" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 3. Awarded Tender (10. Forest Green - Crisp Trophy Icon) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'won']) }}"
                            class="tcm-kpi-card tcm-pal-green {{ $activeCardFilter === 'won' || $activeCardFilter === 'awarded' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-trophy"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Awarded Tender</div>
                                <div class="tcm-card-val">{{ str_pad((string) ($wonCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-card-sub">Won Contract</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 4. Not Awarded (05. Burgundy) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'lost']) }}"
                            class="tcm-kpi-card tcm-pal-burgundy {{ $activeCardFilter === 'lost' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Not Awarded</div>
                                <div class="tcm-card-val">{{ str_pad((string) ($lostCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-card-sub">Unsuccessful Bid</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#F3C5D2" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#F3C5D2" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 5. Pending Award Docs (01. Royal Purple) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'pending_docs']) }}"
                            class="tcm-kpi-card tcm-pal-purple {{ $activeCardFilter === 'pending_docs' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Pending Award Docs</div>
                                <div class="tcm-card-val">{{ str_pad((string) ($pendingDocsCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-card-sub">Pending LOI Document</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#E2CCFA" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#E2CCFA" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 6. Cancelled Tender (08. Charcoal Grey) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'cancelled']) }}"
                            class="tcm-kpi-card tcm-pal-charcoal {{ $activeCardFilter === 'cancelled' ? 'tcm-kpi-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-ban"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Cancelled Tender</div>
                                <div class="tcm-card-val">{{ str_pad((string) ($cancelledCount ?? 0), 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tcm-card-sub">Closed / Dropped</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#D5DDE4" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#D5DDE4" fill-opacity="1" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 3. BIDDING & SECURITY FINANCIALS (6 LOCKED CURVED WAVE FINANCIAL KPI CARDS) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip">
                    <div class="tcm-tab-group">
                        <div class="tcm-section-tab">
                            <span class="tcm-section-tab-icon" aria-hidden="true">
                                <i class="fa-solid fa-coins"></i>
                            </span>
                            <span>Bidding &amp; Security Financials</span>
                        </div>
                        <svg class="tcm-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>
                </div>
                <div class="tcm-section-body">
                    <div class="tcm-kpi-grid">
                        <!-- 1. Awarded Value (01. Royal Purple - Crisp Award Medal/Ribbon) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'awarded_value']) }}"
                            class="tcm-fin-card tcm-pal-purple {{ $activeCardFilter === 'awarded_value' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Awarded Value</div>
                                <div class="tcm-card-val-sm">PKR {{ number_format((float) ($totalWonValue ?? 0), 0) }}</div>
                                <div class="tcm-card-sub">Total Work Order</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#E2CCFA" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#E2CCFA" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 2. Tender Fees (43. Deep Cyan) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'tender_fees']) }}"
                            class="tcm-fin-card tcm-pal-cyan {{ $activeCardFilter === 'tender_fees' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-money-check-dollar"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Tender Fees</div>
                                <div class="tcm-card-val-sm">PKR {{ number_format((float) ($totalTenderFeesPaid ?? 0), 0) }}</div>
                                <div class="tcm-card-sub">Paid Amount</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#BFE3EB" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#BFE3EB" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 3. Bid Security Paid (07. Midnight Navy) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'bid_security_paid']) }}"
                            class="tcm-fin-card tcm-pal-navy {{ $activeCardFilter === 'bid_security_paid' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Bid Security Paid</div>
                                <div class="tcm-card-val-sm">PKR {{ number_format((float) ($totalBidSecuritySubmitted ?? 0), 0) }}</div>
                                <div class="tcm-card-sub">Locked in CDRs / BG</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9D6F0" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 4. Bid Security Refunded (10. Forest Green) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'bid_security_refunded']) }}"
                            class="tcm-fin-card tcm-pal-green {{ $activeCardFilter === 'bid_security_refunded' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-rotate-left"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Bid Security Refunded</div>
                                <div class="tcm-card-val-sm">PKR {{ number_format((float) ($totalBidSecurityReleased ?? 0), 0) }}</div>
                                <div class="tcm-card-sub">Returned</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C8DEC9" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 5. Performance Security Paid (06. Velvet Plum) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'perf_security_paid']) }}"
                            class="tcm-fin-card tcm-pal-plum {{ $activeCardFilter === 'perf_security_paid' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Performance Security Paid</div>
                                <div class="tcm-card-val-sm">PKR {{ number_format((float) ($totalPerfSecurityPaid ?? 0), 0) }}</div>
                                <div class="tcm-card-sub">Retention &amp; Guarantees</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#E8CFE1" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#E8CFE1" fill-opacity="1" />
                            </svg>
                        </a>

                        <!-- 6. Performance Security Released (34. Mocha Elite) -->
                        <a href="{{ route('tenders.reports', ['card_filter' => 'perf_security_released']) }}"
                            class="tcm-fin-card tcm-pal-mocha {{ $activeCardFilter === 'perf_security_released' ? 'tcm-fin-active' : '' }}">
                            <div class="tcm-card-ico" aria-hidden="true">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div class="tcm-card-content">
                                <div class="tcm-card-title">Performance Security Released</div>
                                <div class="tcm-card-val-sm">PKR {{ number_format((float) ($totalPerfSecurityReleased ?? 0), 0) }}</div>
                                <div class="tcm-card-sub">Released Guarantee</div>
                            </div>
                            <svg class="tcm-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#E3D1C2" fill-opacity="0.7" />
                                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#E3D1C2" fill-opacity="1" />
                            </svg>
                        </a>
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
                    <svg class="tcm-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="tcm-input"
                        placeholder="Search by Tender No., Reference, Title or Department...">
                </div>

                @php
                    $repDeptObj = $departments->firstWhere('id', request('department_id'));
                    $repDeptLbl = $repDeptObj ? $repDeptObj->name : 'All Departments';
                    $repStatusOpts = [
                        '' => 'All Status',
                        'pending' => 'Pending',
                        'won' => 'Awarded',
                        'lost' => 'Not Awarded',
                        'cancelled' => 'Cancelled',
                    ];
                    $repCurStatus = (string) request('status', '');
                    $repStatusLbl = $repStatusOpts[$repCurStatus] ?? 'All Status';
                @endphp

                <div class="tcm-input-wrap tcm-select-wrap">
                    <div class="tcm-cselect" id="tcmDeptDropdown">
                        <input type="hidden" name="department_id" id="tcmDeptInput" value="{{ request('department_id') }}">
                        <button type="button" class="tcm-cselect-btn" onclick="tcmToggleCSelect('tcmDeptDropdown')" aria-haspopup="listbox" aria-expanded="false">
                            <span class="tcm-cselect-text" id="tcmDeptLabel">{{ $repDeptLbl }}</span>
                            <i class="fa-solid fa-chevron-down" style="flex-shrink:0; font-size:13.5px;" aria-hidden="true"></i>
                        </button>
                        <div class="tcm-cselect-menu" role="listbox">
                            <button type="button" class="tcm-cselect-opt {{ !request('department_id') ? 'is-selected' : '' }}" onclick="tcmPickCSelect('tcmDeptDropdown', 'tcmDeptInput', 'tcmDeptLabel', '', 'All Departments', this)">All Departments</button>
                            @foreach($departments as $dept)
                                <button type="button" class="tcm-cselect-opt {{ (string) request('department_id') === (string) $dept->id ? 'is-selected' : '' }}" onclick="tcmPickCSelect('tcmDeptDropdown', 'tcmDeptInput', 'tcmDeptLabel', '{{ $dept->id }}', {{ Js::from($dept->name) }}, this)">{{ $dept->name }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="tcm-input-wrap tcm-select-wrap">
                    <div class="tcm-cselect" id="tcmStatusDropdown">
                        <input type="hidden" name="status" id="tcmStatusInput" value="{{ $repCurStatus }}">
                        <button type="button" class="tcm-cselect-btn" onclick="tcmToggleCSelect('tcmStatusDropdown')" aria-haspopup="listbox" aria-expanded="false">
                            <span class="tcm-cselect-text" id="tcmStatusLabel">{{ $repStatusLbl }}</span>
                            <i class="fa-solid fa-chevron-down" style="flex-shrink:0; font-size:13.5px;" aria-hidden="true"></i>
                        </button>
                        <div class="tcm-cselect-menu" role="listbox">
                            @foreach($repStatusOpts as $sKey => $sLbl)
                                <button type="button" class="tcm-cselect-opt {{ $repCurStatus === $sKey ? 'is-selected' : '' }}" onclick="tcmPickCSelect('tcmStatusDropdown', 'tcmStatusInput', 'tcmStatusLabel', '{{ $sKey }}', {{ Js::from($sLbl) }}, this)">{{ $sLbl }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="tcm-input-wrap">
                    <svg class="tcm-field-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1V3a1 1 0 0 1 1-1zm12 7H5v10h14V9z" />
                    </svg>
                    <div class="tcm-date-pair">
                        <input type="date" name="from_date" value="{{ request('from_date', request('date_from')) }}"
                            title="From Date">
                        <span style="color:#64748B;">-</span>
                        <input type="date" name="to_date" value="{{ request('to_date', request('date_to')) }}"
                            title="To Date">
                    </div>
                </div>

                <button type="submit" class="tcm-btn-search">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M10 3a7 7 0 1 0 4.39 12.45l4.58 4.58a1 1 0 0 0 1.41-1.41l-4.58-4.58A7 7 0 0 0 10 3zm0 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10z" />
                    </svg>
                    <span>Search</span>
                </button>

                <a href="{{ route('tenders.reports') }}" class="tcm-btn-reset">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-5.65 8H4.26A8 8 0 1 0 12 4z" />
                    </svg>
                    <span>Reset</span>
                </a>
            </form>

            {{-- 5. CONTRACT & TENDER REGISTER (14-COLUMN TABLE) --}}
            <div class="tcm-section-card">
                <div class="tcm-section-strip" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;padding-right:14px;">
                    <div class="tcm-tab-group">
                        <div class="tcm-section-tab">
                            <span class="tcm-section-tab-icon" aria-hidden="true">
                                <i class="fa-solid fa-file-contract"></i>
                            </span>
                            <span>Contract &amp; Tender Register</span>
                        </div>
                        <svg class="tcm-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"></path>
                        </svg>
                    </div>
                    @if(Auth::check() && Auth::user()->isAdmin() && $tenders->count() > 0)
                        <button type="button"
                                class="erp-bulk-del-btn tcm-no-print"
                                style="height:33px;padding:0 13px;font-size:12px;"
                                data-erp-bulk-btn
                                data-target="#tcmRegisterTable"
                                data-action="{{ route('tenders.bulk-destroy') }}"
                                data-label="tender(s)">
                            <i class="fa-solid fa-trash-can"></i>
                            <span class="erp-bulk-btn-label">Bulk Delete</span>
                        </button>
                    @endif
                </div>

                <div class="tcm-table-outer">
                    <div class="tcm-table-wrap">
                        <table class="tcm-table" id="tcmRegisterTable">
                            <thead>
                                <tr>
                                    @if(Auth::check() && Auth::user()->isAdmin() && $tenders->count() > 0)
                                        <th class="erp-bulk-cell tcm-no-print" style="display:none;width:40px;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                        </th>
                                    @endif
                                    <th style="white-space:nowrap;">Sr. No.</th>
                                    <th style="white-space:nowrap;">Vendor Name</th>
                                    <th style="white-space:nowrap;">Department<br>Name</th>
                                    <th style="white-space:nowrap;">Tender<br>Description</th>
                                    <th style="white-space:nowrap;">Tender No.</th>
                                    <th style="white-space:nowrap;">Work Order /<br>Award Value</th>
                                    <th style="white-space:nowrap;">Tender Fee</th>
                                    <th style="white-space:nowrap;">Budget<br>(PKR)</th>
                                    <th style="white-space:nowrap;">Bid Security<br>(CDR / PO)</th>
                                    <th style="white-space:nowrap;">Performance<br>Security</th>
                                    <th style="white-space:nowrap;">Invoice /<br>Billing</th>
                                    <th style="white-space:nowrap;">Status<br>(Tender Status)</th>
                                    <th class="tcm-no-print" style="white-space:nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenders as $index => $tender)
                                    @php
                                        $serialNo = method_exists($tenders, 'firstItem') && $tenders->firstItem()
                                            ? $tenders->firstItem() + $index
                                            : $index + 1;

                                        $vendorName = $tender->company
                                            ? ($tender->company->company_name ?: $tender->company->name)
                                            : 'Al Madina Enterprises';
                                        $deptName = $tender->department ? $tender->department->name : 'Civil Works & Infrastructure Development';
                                        $is2E = $tender->isTwoEnvelope();

                                        $isWon = $tender->isWon();
                                        $isLost = $tender->isLost();
                                        $isCancelled = ($tender->status === 'cancelled' || $tender->tender_outcome === 'cancelled');

                                        $awardVal = $tender->contract_value ?: $tender->awarded_amount;
                                        if ($isWon && !$awardVal) {
                                            $awardVal = $tender->budget;
                                        }

                                        $tenderFee = (float) ($tender->tender_fee_amount ?? 0);
                                        $bidSecVal = (float) ($tender->bid_security_amount ?? 0);
                                        $bidSecStatus = strtolower((string) ($tender->bid_security_status ?? 'submitted'));
                                        $perfSecVal = (float) ($tender->performance_security_amount ?? 0);
                                        $perfSecStatus = strtolower((string) ($tender->performance_security_status ?? 'no_fees'));

                                        $hasBidDoc = $tender->hasBidSecurityDocument() || $bidSecVal > 0;
                                        $hasLoiDoc = $tender->hasLoiDocument() || (bool) $tender->has_letter_of_intent || !empty($tender->letter_of_intent_ref);
                                        $hasPerfDoc = $tender->hasPerformanceSecurityDocument() || $perfSecVal > 0 || !empty($tender->performance_certificate_no);
                                        $hasAwardDoc = $tender->hasAwardLetterDocument() || (bool) $tender->has_award_letter || !empty($tender->award_letter_ref);
                                        $hasAnyDoc = $hasBidDoc || $hasLoiDoc || $hasPerfDoc || $hasAwardDoc || $isWon;

                                        $latestBill = $tender->bills->sortByDesc('id')->first();
                                        $invNumber = $latestBill ? $latestBill->bill_number : null;
                                        $invAmount = $latestBill ? (float) ($latestBill->net_amount ?: $latestBill->gross_amount) : 0.0;
                                        $invDate = $latestBill && $latestBill->invoice_date
                                            ? $latestBill->invoice_date->format('d-M-Y')
                                            : ($latestBill && $latestBill->created_at ? $latestBill->created_at->format('d-M-Y') : '—');
                                        $invStatus = $latestBill
                                            ? ($tender->invoice_billing_status ?: ($latestBill->status === 'approved' ? 'generated' : 'pending'))
                                            : '';
                                        $createBillUrl = route('bills.create', array_filter([
                                            'tender_id' => $tender->id,
                                            'department_id' => $tender->department_id,
                                            'company_id' => $tender->company_id,
                                        ]));
                                        $billViewUrl = $latestBill ? route('bills.invoice-design', $latestBill) : null;
                                        $billEditUrl = $latestBill ? route('bills.edit', $latestBill) : null;

                                        $cStart = $tender->contract_commencement_date ?: $tender->award_start_date;
                                        $cEnd = $tender->contract_completion_date ?: ($cStart && $tender->award_completion_days ? $cStart->copy()->addDays((int) $tender->award_completion_days) : null);
                                        $cDuration = $cStart && $cEnd ? ($cStart->diffInDays($cEnd) . ' Days') : ($tender->award_completion_days ? ($tender->award_completion_days . ' Days') : '—');
                                        $tPurchaseCost = (float) $tender->tspPurchases->sum(fn ($p) => (float) $p->items->sum('amount'));
                                        $tSalesAmount = (float) $tender->tspSales->sum(fn ($s) => (float) $s->items->sum('amount'));
                                        $tGrossProfit = $tSalesAmount - $tPurchaseCost;
                                        $tProfitMargin = $tSalesAmount > 0 ? (number_format(($tGrossProfit / $tSalesAmount) * 100, 2) . '%') : '-';
                                        $tcmViewPayload = [
                                            'tender_no' => $tender->effective_tender_no,
                                            'title' => $tender->title ?: ($tender->description ?: '—'),
                                            'department' => $deptName,
                                            'vendor' => $vendorName,
                                            'procedure' => 'Single Stage - ' . ($is2E ? '2E' : '1E'),
                                            'award_val' => ($awardVal && (float) $awardVal > 0) ? number_format((float) $awardVal, 2) : '0.00',
                                            'tender_fee' => number_format($tenderFee, 2),
                                            'tender_fee_status' => $tenderFee > 0 ? ($tender->is_tender_fee_paid ? 'Paid' : 'Unpaid') : 'No Fee',
                                            'budget' => !empty($tender->budget) ? number_format((float) $tender->budget, 2) : '0.00',
                                            'bid_security' => number_format($bidSecVal, 2),
                                            'bid_security_status' => $bidSecVal > 0 ? (in_array($bidSecStatus, ['released_returned', 'refunded', 'released'], true) ? 'Refunded' : 'Active') : 'No Fee',
                                            'perf_security' => number_format($perfSecVal, 2),
                                            'perf_security_status' => $perfSecVal > 0 ? (in_array($perfSecStatus, ['released_returned', 'released'], true) ? 'Released' : 'Active') : 'No Fees',
                                            'status_label' => $isWon ? 'Awarded' : ($isLost ? 'Not Awarded' : ($isCancelled ? 'Cancelled' : 'Pending')),
                                            'status_kind' => $isWon ? 'won' : ($isLost ? 'lost' : ($isCancelled ? 'cancelled' : 'pending')),
                                            'loi_date' => $tender->letter_of_intent_date ? $tender->letter_of_intent_date->format('d-M-Y') : '—',
                                            'wo_date' => $tender->work_order_date ? $tender->work_order_date->format('d-M-Y') : ($tender->award_letter_date ? $tender->award_letter_date->format('d-M-Y') : '—'),
                                            'start_date' => $cStart ? $cStart->format('d-M-Y') : '—',
                                            'end_date' => $cEnd ? $cEnd->format('d-M-Y') : '—',
                                            'duration' => $cDuration,
                                            'has_bill' => (bool) $latestBill,
                                            'purchase_cost' => number_format($tPurchaseCost, 2),
                                            'sales_amount' => number_format($tSalesAmount, 2),
                                            'gross_profit' => number_format($tGrossProfit, 2),
                                            'gross_profit_neg' => $tGrossProfit < 0,
                                            'profit_margin' => $tProfitMargin,
                                            'inv_no' => $invNumber ?: '—',
                                            'inv_date' => $invNumber ? ($invDate ?: '—') : '—',
                                            'inv_amount' => $invNumber ? ('PKR ' . number_format($invAmount, 2)) : '—',
                                            'inv_status' => $invNumber ? ucfirst($invStatus) : 'Not Created',
                                            'inv_status_key' => $invStatus,
                                            'create_bill_url' => $createBillUrl,
                                            'bill_view_url' => $billViewUrl,
                                            'bill_edit_url' => $billEditUrl,
                                            'show_url' => $isWon
                                                ? route('tenders.award-documents', ['tender' => $tender->id, 'tab' => (!empty($tender->contract_no) || $tender->hasContractDocument()) ? 'contract-details' : 'loi'])
                                                : route('tenders.bidding-prep', $tender),
                                            'award_docs_url' => route('tenders.award-documents', $tender),
                                            'print_url' => $isWon
                                                ? route('tenders.award-documents.print', ['tender' => $tender->id, 'tab' => (!empty($tender->contract_no) || $tender->hasContractDocument()) ? 'contract-details' : 'award-letter'])
                                                : route('tenders.download-document', ['tender' => $tender->id, 'type' => 'document', 'inline' => 1]),
                                            'docs' => array_values(array_filter([
                                                !empty($tender->document_path) ? [
                                                    'name' => 'Tender Document',
                                                    'form_url' => route('tenders.bidding-prep', $tender),
                                                    'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'document', 'inline' => 1]),
                                                    'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'document']),
                                                ] : null,
                                                !empty($tender->tender_fee_receipt_file) ? [
                                                    'name' => 'Tender Fee Receipt',
                                                    'form_url' => route('tenders.bidding-prep', $tender),
                                                    'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'fee_receipt', 'inline' => 1]),
                                                    'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'fee_receipt']),
                                                ] : null,
                                                ($tender->hasBidSecurityDocument() || !empty($tender->bid_security_instrument_no)) ? [
                                                    'name' => 'Bid Security',
                                                    'form_url' => route('tenders.bidding-prep', $tender),
                                                    'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'bid_security', 'inline' => 1]),
                                                    'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'bid_security']),
                                                ] : null,
                                                ($tender->hasLoiDocument() || (bool) $tender->has_letter_of_intent) ? [
                                                    'name' => 'Letter of Intent',
                                                    'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'loi']),
                                                    'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'loi', 'inline' => 1]),
                                                    'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'loi']),
                                                ] : null,
                                                ($tender->hasPerformanceSecurityDocument() || $tender->isPerformanceSecurityPaid() || !empty($tender->performance_certificate_no)) ? [
                                                    'name' => 'Performance Security',
                                                    'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'performance-security']),
                                                    'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'performance_security', 'inline' => 1]),
                                                    'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'performance_security']),
                                                ] : null,
                                                ($tender->hasAwardLetterDocument() || (bool) $tender->has_award_letter) ? [
                                                    'name' => 'Award Letter',
                                                    'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'award-letter']),
                                                    'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'award', 'inline' => 1]),
                                                    'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'award']),
                                                ] : null,
                                                ($tender->hasContractDocument() || !empty($tender->contract_no)) ? [
                                                    'name' => 'Contract Details',
                                                    'form_url' => route('tenders.award-documents', ['tender' => $tender->id, 'tab' => 'contract-details']),
                                                    'view_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'contract', 'inline' => 1]),
                                                    'download_url' => route('tenders.download-document', ['tender' => $tender->id, 'type' => 'contract']),
                                                ] : null,
                                            ])),
                                        ];
                                    @endphp
                                    <tr data-record-kind="{{ $isWon ? 'contract' : 'tender' }}">
                                        @if(Auth::check() && Auth::user()->isAdmin() && $tenders->count() > 0)
                                            <td class="erp-bulk-cell tcm-no-print" style="display:none;">
                                                <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $tender->id }}">
                                            </td>
                                        @endif
                                        <td style="font-weight:500; color:#0B2863;">
                                            {{ str_pad((string) $serialNo, 2, '0', STR_PAD_LEFT) }}</td>

                                        <td style="font-weight:500;">{{ $vendorName }}</td>

                                        <td style="font-weight:400;">{{ $deptName }}</td>

                                        <td class="tcm-td-left" style="max-width: 220px;">
                                            <div class="tcm-cell-title">
                                                {{ Str::limit($tender->title ?: ($tender->description ?: '—'), 72) }}</div>
                                            <span class="tcm-proc-pill {{ $is2E ? 'tcm-proc-2e' : 'tcm-proc-1e' }}">
                                                Single Stage - {{ $is2E ? '2E' : '1E' }}
                                            </span>
                                        </td>

                                        <td style="font-weight:500; color:#0B2863;">{{ $tender->effective_tender_no }}</td>

                                        <td style="font-weight:500;">
                                            @if($awardVal && (float) $awardVal > 0)
                                                PKR<br>{{ number_format((float) $awardVal, 2) }}
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>
                                            @if($tenderFee > 0)
                                                <div style="font-weight:500;">PKR {{ number_format($tenderFee, 2) }}</div>
                                                <span
                                                    class="tcm-pill {{ $tender->is_tender_fee_paid ? 'tcm-pill-green' : 'tcm-pill-amber' }}">
                                                    {{ $tender->is_tender_fee_paid ? 'Paid' : 'Unpaid' }}
                                                </span>
                                            @else
                                                <span style="color:#64748B;">No Fee</span>
                                            @endif
                                        </td>

                                        <td style="font-weight:500;">
                                            @if(!empty($tender->budget) && (float) $tender->budget > 0)
                                                PKR<br>{{ number_format((float) $tender->budget, 2) }}
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td>
                                            @if($bidSecVal > 0)
                                                <div style="font-weight:500;">PKR {{ number_format($bidSecVal, 2) }}</div>
                                                @if(in_array($bidSecStatus, ['released_returned', 'refunded', 'released'], true))
                                                    <span class="tcm-pill tcm-pill-green">Refunded</span>
                                                @else
                                                    <span class="tcm-pill tcm-pill-blue">Active</span>
                                                @endif
                                            @else
                                                <span style="color:#64748B;">No Fee</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($perfSecVal > 0)
                                                <div style="font-weight:500;">PKR {{ number_format($perfSecVal, 2) }}</div>
                                                @if(in_array($perfSecStatus, ['released_returned', 'released'], true))
                                                    <span class="tcm-pill tcm-pill-green">Released</span>
                                                @else
                                                    <span class="tcm-pill tcm-pill-blue">Active</span>
                                                @endif
                                            @else
                                                <span style="color:#64748B;">No Fees</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($latestBill && $invNumber)
                                                <div class="tcm-inv-cell">
                                                    <a href="{{ $billViewUrl }}" class="tcm-inv-icon-circle" title="View / Print Bill #{{ $invNumber }}">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                            <path
                                                                d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.6H8V12zm0 3.5h8v1.6H8v-1.6z" />
                                                        </svg>
                                                    </a>
                                                    <div>
                                                        <div style="font-weight:700; color:#0B2863;">
                                                            <a href="{{ $billViewUrl }}" style="color:#0B2863; text-decoration:none;" title="View Created Bill &amp; Print">#{{ $invNumber }}</a>
                                                        </div>
                                                        <div style="font-size:11px; font-weight:500; color:#334155;">PKR {{ number_format($invAmount, 2) }}</div>
                                                        <div style="display:flex; align-items:center; gap:5px; margin-top:3px;" class="tcm-no-print">
                                                            <a href="{{ $billViewUrl }}" style="font-size:10.5px; font-weight:700; color:#1D4ED8; background:#EFF6FF; border:1px solid #93C5FD; border-radius:5px; padding:1px 6px; text-decoration:none;">View</a>
                                                            <a href="{{ $billEditUrl }}" style="font-size:10.5px; font-weight:700; color:#B45309; background:#FEF3C7; border:1px solid #FBBF24; border-radius:5px; padding:1px 6px; text-decoration:none;">Edit</a>
                                                        </div>
                                                        <div class="tcm-inv-wrap tcm-no-print" style="margin-top:3px;">
                                                            <button type="button" onclick="tcmToggleInvMenu(this)"
                                                                class="tcm-inv-btn {{ $invStatus === 'completed' ? 'tcm-inv-completed' : 'tcm-inv-generated' }}">
                                                                <span class="tcm-inv-label">{{ ucfirst($invStatus ?: 'generated') }}</span>
                                                                <i class="fa-solid fa-chevron-down" style="font-size:11.5px;" aria-hidden="true"></i>
                                                            </button>
                                                            <div class="tcm-inv-menu">
                                                                <button type="button"
                                                                    onclick="tcmSetInvoiceStatus({{ $tender->id }}, 'generated', this)"
                                                                    class="tcm-inv-opt">
                                                                    <svg width="13" height="13" fill="none" stroke="#16A34A"
                                                                        stroke-width="2.5" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            d="M5 13l4 4L19 7" />
                                                                    </svg>
                                                                    <span>Generated</span>
                                                                </button>
                                                                <button type="button"
                                                                    onclick="tcmSetInvoiceStatus({{ $tender->id }}, 'completed', this)"
                                                                    class="tcm-inv-opt">
                                                                    <svg width="13" height="13" fill="none" stroke="#1565C0"
                                                                        stroke-width="2.3" viewBox="0 0 24 24">
                                                                        <circle cx="12" cy="12" r="9" />
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            d="M8.5 12.5l2.3 2.3 4.7-4.8" />
                                                                    </svg>
                                                                    <span>Completed</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif(!$isLost && !$isCancelled)
                                                <a href="{{ $createBillUrl }}"
                                                   class="tcm-no-print"
                                                   style="display:inline-flex; align-items:center; gap:5px; padding:5px 10px; border-radius:7px; background:#EFF6FF; border:1px solid #93C5FD; color:#1D4ED8; font-size:11.5px; font-weight:700; text-decoration:none; white-space:nowrap;">
                                                    <i class="fa-solid fa-plus" style="font-size:10.5px;"></i>
                                                    <span>Create Bill</span>
                                                </a>
                                            @else
                                                <span style="color:#64748B;">—</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($isWon)
                                                <button type="button" class="awarded-btn">
                                                    <svg viewBox="0 0 24 24" fill="#15803D" aria-hidden="true">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5 3a1 1 0 0 0-1 1v2a5 5 0 0 0 4 4.9 6.02 6.02 0 0 0 3 3.9V18H8.5a1.5 1.5 0 0 0-1.5 1.5V21h10v-1.5A1.5 1.5 0 0 0 15.5 18H13v-3.2a6.02 6.02 0 0 0 3-3.9A5 5 0 0 0 20 6V4a1 1 0 0 0-1-1H5zm0 2h2v3.9A3.001 3.001 0 0 1 5 6V5zm14 0v1a3.001 3.001 0 0 1-2 2.9V5h2zm-7 .4 1.02 2.07 2.28.33-1.65 1.61.39 2.27L12 10.6l-2.04 1.08.39-2.27L8.7 7.8l2.28-.33L12 5.4z"/>
                                                    </svg>
                                                    <span>Awarded</span>
                                                </button>
                                            @elseif($isLost)
                                                <span class="tcm-pill tcm-pill-red">Not Awarded</span>
                                            @elseif($isCancelled)
                                                <span class="tcm-pill tcm-pill-gray">Cancelled</span>
                                            @else
                                                <span class="tcm-pill tcm-pill-amber">Pending</span>
                                            @endif
                                        </td>

                                        <td class="tcm-no-print">
                                            <div class="tcm-action-group">
                                                <button type="button"
                                                    onclick="tcmOpenViewModal(this)"
                                                    data-view='@json($tcmViewPayload)'
                                                    class="tcm-circle-btn tcm-circle-view" title="View Tender / Contract Details">
                                                    <i class="fa-solid fa-eye" style="font-size:13.5px;" aria-hidden="true"></i>
                                                </button>
                                                <a href="{{ route('tenders.bidding-prep', $tender) }}"
                                                    class="tcm-circle-btn tcm-circle-edit"
                                                    title="Edit Tender Details & Securities">
                                                    <i class="fa-solid fa-pen" style="font-size:13.5px;" aria-hidden="true"></i>
                                                </a>
                                                <a href="{{ route('tenders.award-documents', $tender) }}"
                                                    class="tcm-circle-btn tcm-circle-doc"
                                                    title="Award Documents & Contract">
                                                    <i class="fa-solid fa-file-lines" style="font-size:13.5px;" aria-hidden="true"></i>
                                                </a>
                                                @if(Auth::check() && Auth::user()->isAdmin())
                                                    <form method="POST" action="{{ route('tenders.destroy', $tender) }}"
                                                        data-confirm-delete="Are you sure you want to delete this record?"
                                                        style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="tcm-circle-btn tcm-circle-del"
                                                            title="Delete Record">
                                                            <i class="fa-solid fa-trash" style="font-size:13.5px;" aria-hidden="true"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td data-base-colspan="13" colspan="13" style="padding: 36px 16px; color: #0B2863; font-weight: 700;">
                                            No tender or contract records matched your current filters.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- LOCKED PAGE 12 PAGINATION FOOTER --}}
                <div class="tcm-no-print" style="padding: 12px 16px 16px;">
                    <x-erp-pagination :paginator="$tenders" label="entries" extraClass="tcm-no-print" />
                </div>
            </div>

            {{-- 6. BOTTOM STATUS FLOW & REPORT ACTIONS --}}
            <div class="tcm-bottom-bar tcm-no-print">
                <div class="tcm-flow-card">
                    <span class="tcm-flow-label">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#1565C0">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" />
                        </svg>
                        <span>Status Flow:</span>
                    </span>
                    <span class="tcm-flow-pill tcm-pill-green">
                        <svg width="14" height="14" fill="none" stroke="#15803D" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 21h8m-4-4v4m-4.5-9.5A4.5 4.5 0 017 7V5h10v2a4.5 4.5 0 01-.5 4.5M7 5H5a2 2 0 00-2 2v1a3 3 0 003 3h1m10-6h2a2 2 0 012 2v1a3 3 0 01-3 3h-1" />
                        </svg>
                        <span>Awarded</span>
                    </span>
                    <span style="color:#0B2863; font-weight:700;">&rarr;</span>
                    <span class="tcm-flow-pill tcm-pill-blue">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#0866D9">
                            <path
                                d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 12h8v1.6H8V12zm0 3.5h8v1.6H8v-1.6z" />
                        </svg>
                        <span>Invoice Generated</span>
                    </span>
                    <span style="color:#0B2863; font-weight:700;">&rarr;</span>
                    <span class="tcm-flow-pill tcm-pill-green">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" fill="#16A34A" />
                            <path d="M8 12.2l2.6 2.6L16 9.4" stroke="#FFFFFF" stroke-width="2.3" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <span>Completed</span>
                    </span>
                </div>
            </div>

        </div>
    </div>

    {{-- TENDER / CONTRACT DETAILS (VIEW) MODAL (Page 8 Exact Design) --}}
    <div id="tcmViewModal" class="tcm-modal-backdrop tcm-no-print"
        onclick="if(event.target===this)this.classList.remove('open')">
        <div class="tcm-view-box">
            <div class="tcm-modal-head">
                <span style="display:inline-flex; align-items:center; gap:9px;">
                    <i class="fa-solid fa-eye" style="font-size:15px;" aria-hidden="true"></i>
                    <span>Tender / Contract Details (View)</span>
                </span>
                <div style="display:inline-flex; align-items:center; gap:8px;">
                    <a id="tcmVFullLink" href="#" class="tcm-btn-outline" style="height:31px; padding:0 12px; font-size:12px;">
                        <i class="fa-solid fa-up-right-from-square" aria-hidden="true"></i>
                        <span>Full Details</span>
                    </a>
                    <button type="button" onclick="window.print()" class="tcm-btn-outline" style="height:31px; padding:0 12px; font-size:12px;">
                        <i class="fa-solid fa-print" aria-hidden="true"></i>
                        <span>Print</span>
                    </button>
                    <a id="tcmVPdfLink" href="#" target="_blank" class="tcm-btn-outline" style="height:31px; padding:0 12px; font-size:12px; background:#DC2626; border-color:#EF4444; color:#FFFFFF;">
                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                        <span>PDF</span>
                    </a>
                    <button type="button" onclick="document.getElementById('tcmViewModal').classList.remove('open')" class="tcm-btn-outline" style="height:31px; padding:0 12px; font-size:12px;">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        <span>Close</span>
                    </button>
                </div>
            </div>

            <div class="tcm-view-scroll">
                <div class="tcm-view-strip">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="width:36px; height:36px; border-radius:9px; background:#EFF6FF; color:#0866D9; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;"><i class="fa-solid fa-file-lines"></i></span>
                        <div>
                            <div style="font-size:11px; color:#64748B; font-weight:700;">Tender No.</div>
                            <div id="tcmVTenderNo" style="font-size:14.5px; color:#0B2863; font-weight:800;">—</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; border-left:1px solid #E2E8F0; padding-left:12px;">
                        <span style="width:36px; height:36px; border-radius:9px; background:#EFF6FF; color:#0866D9; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;"><i class="fa-solid fa-layer-group"></i></span>
                        <div>
                            <div style="font-size:11px; color:#64748B; font-weight:700;">Tender Description</div>
                            <div id="tcmVTitle" style="font-size:13px; color:#0F172A; font-weight:700;">—</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; border-left:1px solid #E2E8F0; padding-left:12px;">
                        <span style="width:36px; height:36px; border-radius:9px; background:#EFF6FF; color:#0866D9; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;"><i class="fa-solid fa-building-columns"></i></span>
                        <div>
                            <div style="font-size:11px; color:#64748B; font-weight:700;">Department / Organization</div>
                            <div id="tcmVDept" style="font-size:13px; color:#0F172A; font-weight:700;">—</div>
                        </div>
                    </div>
                    <div id="tcmVStatusPill" style="padding:7px 14px; border-radius:10px; background:#DCFCE7; border:1px solid #86EFAC; color:#15803D; font-weight:800; font-size:13px; display:inline-flex; align-items:center; gap:7px; white-space:nowrap;">
                        <i class="fa-solid fa-trophy"></i>
                        <span id="tcmVStatusText">Awarded</span>
                    </div>
                </div>

                <div class="tcm-view-grid">
                    <div class="tcm-view-card">
                        <div class="tcm-view-card-head"><i class="fa-solid fa-circle-info"></i><span>Key Information</span></div>
                        <table class="tcm-view-kv">
                            <tbody>
                                <tr><td>Tender No.</td><td id="tcmVKvNo">—</td></tr>
                                <tr><td>Tender Description</td><td id="tcmVKvTitle">—</td></tr>
                                <tr><td>Department / Organization</td><td id="tcmVKvDept">—</td></tr>
                                <tr><td>Tender Type</td><td><span id="tcmVKvProc" class="tcm-proc-pill tcm-proc-1e">—</span></td></tr>
                                <tr><td>Contract / Work Order Value</td><td id="tcmVKvAward">—</td></tr>
                                <tr><td>Tender Fee</td><td id="tcmVKvFee">—</td></tr>
                                <tr><td>Budget (PKR)</td><td id="tcmVKvBudget">—</td></tr>
                                <tr><td>Bid Security (CDR / PO)</td><td id="tcmVKvBidSec">—</td></tr>
                                <tr><td>Performance Security</td><td id="tcmVKvPerfSec">—</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div class="tcm-view-card">
                            <div class="tcm-view-card-head"><i class="fa-solid fa-calendar-check"></i><span>Status &amp; Dates</span></div>
                            <div class="tcm-sd-mini-row">
                                <div id="tcmVSdStatusBox" class="tcm-sd-mini" style="background:#ECFDF5; border:1px solid #86EFAC;">
                                    <span style="width:32px;height:32px;border-radius:8px;background:#DCFCE7;color:#16A34A;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;"><i id="tcmVSdStatusIcon" class="fa-solid fa-trophy"></i></span>
                                    <div>
                                        <div style="font-size:10.5px; color:#64748B; font-weight:700;">Tender Status</div>
                                        <div id="tcmVKvStatus" style="font-size:13.5px; color:#15803D; font-weight:800;">Awarded</div>
                                    </div>
                                </div>
                                <div class="tcm-sd-mini" style="background:#EFF6FF; border:1px solid #93C5FD;">
                                    <span style="width:32px;height:32px;border-radius:8px;background:#DBEAFE;color:#0866D9;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fa-solid fa-calendar-days"></i></span>
                                    <div>
                                        <div style="font-size:10.5px; color:#64748B; font-weight:700;">Contract Duration</div>
                                        <div id="tcmVKvDuration" style="font-size:13.5px; color:#0B2863; font-weight:800;">—</div>
                                    </div>
                                </div>
                            </div>
                            <table class="tcm-view-kv">
                                <tbody>
                                    <tr><td><i class="fa-solid fa-award text-slate-400 mr-1.5"></i>Award / LOI Date</td><td id="tcmVKvLoiDate">—</td></tr>
                                    <tr><td><i class="fa-solid fa-file-signature text-slate-400 mr-1.5"></i>Work Order Date</td><td id="tcmVKvWoDate">—</td></tr>
                                    <tr><td><i class="fa-solid fa-play text-slate-400 mr-1.5"></i>Contract Start Date</td><td id="tcmVKvStartDate">—</td></tr>
                                    <tr><td><i class="fa-regular fa-flag text-slate-400 mr-1.5"></i>Contract End Date</td><td id="tcmVKvEndDate">—</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tcm-view-card">
                            <div class="tcm-view-card-head"><i class="fa-solid fa-sack-dollar"></i><span>Tender Amounts (PKR)</span></div>
                            <div class="tcm-view-mini-grid">
                                <div class="tcm-view-mini" style="background:#EFF6FF; border-color:#93C5FD;">
                                    <div style="margin-bottom:3px;color:#0866D9;font-size:14px;"><i class="fa-solid fa-circle-dollar-to-slot"></i></div>
                                    <div style="font-size:10.5px; color:#64748B; font-weight:700;">Tender Fee</div>
                                    <div id="tcmVMiniFee" style="font-size:14.5px; color:#0B2863; font-weight:800; margin-top:2px;">0.00</div>
                                </div>
                                <div class="tcm-view-mini" style="background:#FFFBEB; border-color:#FDE68A;">
                                    <div style="margin-bottom:3px;color:#D97706;font-size:14px;"><i class="fa-solid fa-handshake"></i></div>
                                    <div style="font-size:10.5px; color:#64748B; font-weight:700;">Work Order / Award Value</div>
                                    <div id="tcmVMiniAward" style="font-size:14.5px; color:#0B2863; font-weight:800; margin-top:2px;">0.00</div>
                                </div>
                                <div class="tcm-view-mini" style="background:#ECFDF5; border-color:#86EFAC;">
                                    <div style="margin-bottom:3px;color:#16A34A;font-size:14px;"><i class="fa-solid fa-wallet"></i></div>
                                    <div style="font-size:10.5px; color:#64748B; font-weight:700;">Budget (PKR)</div>
                                    <div id="tcmVMiniBudget" style="font-size:14.5px; color:#0B2863; font-weight:800; margin-top:2px;">0.00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tcm-view-grid">
                    <div class="tcm-view-card">
                        <div class="tcm-view-card-head"><i class="fa-solid fa-paperclip"></i><span>Documents</span></div>
                        <div style="padding:10px;">
                            <table class="tcm-table" style="min-width:0;">
                                <thead>
                                    <tr>
                                        <th style="white-space:nowrap;">Sr. No.</th>
                                        <th>Document Name</th>
                                        <th style="width:175px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tcmVDocsBody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div class="tcm-view-card">
                            <div class="tcm-view-card-head"><i class="fa-solid fa-receipt"></i><span>Invoice / Billing Summary</span></div>
                            <div style="padding:10px;">
                                <table class="tcm-table" style="min-width:0;">
                                    <thead>
                                        <tr>
                                            <th>Invoice No.</th>
                                            <th>Invoice Date</th>
                                            <th>Invoice Amount (PKR)</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tcmVInvBody"></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tcm-view-card">
                            <div class="tcm-view-card-head"><i class="fa-solid fa-chart-simple"></i><span>Financial Summary</span></div>
                            <div class="tcm-fin-grid">
                                <div class="tcm-fin-box" style="background:#EFF6FF; border:1px solid #93C5FD;">
                                    <span class="tcm-fin-ico" style="background:linear-gradient(180deg,#1E88E5,#0866D9);"><i class="fa-solid fa-cart-shopping"></i></span>
                                    <div>
                                        <div style="font-size:11px; color:#64748B; font-weight:700;">Purchase Cost</div>
                                        <div id="tcmVFinPurchase" style="font-size:14.5px; color:#0B2863; font-weight:800;">PKR 0.00</div>
                                    </div>
                                </div>
                                <div class="tcm-fin-box" style="background:#F5F3FF; border:1px solid #C4B5FD;">
                                    <span class="tcm-fin-ico" style="background:linear-gradient(180deg,#9333EA,#6D28D9);"><i class="fa-solid fa-chart-column"></i></span>
                                    <div>
                                        <div style="font-size:11px; color:#64748B; font-weight:700;">Sales Amount</div>
                                        <div id="tcmVFinSales" style="font-size:14.5px; color:#0B2863; font-weight:800;">PKR 0.00</div>
                                    </div>
                                </div>
                                <div class="tcm-fin-box" style="background:#ECFDF5; border:1px solid #86EFAC;">
                                    <span class="tcm-fin-ico" style="background:linear-gradient(180deg,#22C55E,#15803D);"><i class="fa-solid fa-sack-dollar"></i></span>
                                    <div>
                                        <div style="font-size:11px; color:#64748B; font-weight:700;">Gross Profit</div>
                                        <div id="tcmVFinProfit" style="font-size:14.5px; color:#15803D; font-weight:800;">PKR 0.00</div>
                                    </div>
                                </div>
                                <div class="tcm-fin-box" style="background:#FFF1F2; border:1px solid #FDA4AF;">
                                    <span class="tcm-fin-ico" style="background:linear-gradient(180deg,#F43F5E,#E11D48);"><i class="fa-solid fa-percent"></i></span>
                                    <div>
                                        <div style="font-size:11px; color:#64748B; font-weight:700;">Profit Margin</div>
                                        <div id="tcmVFinMargin" style="font-size:14.5px; color:#0B2863; font-weight:800;">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- QUICK ADD CONTRACT MODAL --}}
    @if(Auth::check() && Auth::user()->isAdmin())
        <div id="tcmAddContractModal" class="tcm-modal-backdrop tcm-no-print"
            onclick="if(event.target===this)this.classList.remove('open')">
            <div class="tcm-modal-box">
                <div class="tcm-modal-head">
                    <span>Add Contract / Award Workflow</span>
                    <button type="button" onclick="document.getElementById('tcmAddContractModal').classList.remove('open')"
                        style="border:none;background:none;color:#FFFFFF;font-size:20px;cursor:pointer;">&times;</button>
                </div>
                <div class="tcm-modal-body">
                    <p style="margin:0; font-size:13px; color:#334155;">Choose an existing tender to open its <strong>Award
                            Documents &amp; Contract Details</strong>, or create a new tender record.</p>
                    @if($allTenders->isNotEmpty())
                        <div>
                            <label
                                style="display:block; font-size:12px; font-weight:700; color:#0B2863; margin-bottom:6px;">Select
                                Tender for Contract / Award Docs</label>
                            <select id="tcmSelectTenderForContract"
                                style="width:100%; height:40px; border:1px solid #C5DAF4; border-radius:9px; padding:0 12px; font-size:13px; font-weight:600; color:#0B2863;">
                                @foreach($allTenders as $optTender)
                                    <option
                                        value="{{ route('tenders.award-documents', ['tender' => $optTender->id, 'tab' => 'contract-details']) }}">
                                        {{ $optTender->effective_tender_no }} — {{ Str::limit($optTender->title, 55) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div
                        style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding-top:6px;">
                        <a href="{{ route('tenders.create', ['from' => 'reports']) }}" class="tcm-btn-outline">+ Create New
                            Tender</a>
                        @if($allTenders->isNotEmpty())
                            <button type="button"
                                onclick="window.location.href=document.getElementById('tcmSelectTenderForContract').value;"
                                class="tcm-btn-primary">
                                Open Contract Details &rarr;
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        function tcmFilterTab(type, btn) {
            document.querySelectorAll('.tcm-tab-btn').forEach(function (el) { el.classList.remove('active'); });
            btn.classList.add('active');
            document.querySelectorAll('#tcmRegisterTable tbody tr[data-record-kind]').forEach(function (row) {
                var kind = row.getAttribute('data-record-kind');
                if (type === 'all') row.style.display = '';
                else if (type === 'contracts') row.style.display = (kind === 'contract') ? '' : 'none';
                else row.style.display = (kind === 'tender') ? '' : 'none';
            });
        }

        function tcmToggleInvMenu(btn) {
            document.querySelectorAll('.tcm-inv-menu.open').forEach(function (m) {
                if (m !== btn.nextElementSibling) m.classList.remove('open');
            });
            btn.nextElementSibling.classList.toggle('open');
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.tcm-inv-wrap')) {
                document.querySelectorAll('.tcm-inv-menu.open').forEach(function (m) { m.classList.remove('open'); });
            }
        });

        function tcmSetInvoiceStatus(tenderId, status, optBtn) {
            var wrap = optBtn.closest('.tcm-inv-wrap');
            var btn = wrap.querySelector('.tcm-inv-btn');
            var label = btn.querySelector('.tcm-inv-label');
            wrap.querySelector('.tcm-inv-menu').classList.remove('open');

            fetch('/tenders/' + tenderId + '/invoice-status', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: status })
            }).then(function (r) { return r.json(); }).then(function (data) {
                if (data.success) {
                    label.textContent = data.label;
                    btn.classList.remove('tcm-inv-generated', 'tcm-inv-completed');
                    btn.classList.add(status === 'completed' ? 'tcm-inv-completed' : 'tcm-inv-generated');
                    window.erpPopup.success('Invoice status updated to "' + (data.label || status) + '".');
                }
            });
        }

        function tcmOpenViewModal(btn) {
            var d = JSON.parse(btn.getAttribute('data-view') || '{}');
            document.getElementById('tcmVTenderNo').textContent = d.tender_no || '—';
            document.getElementById('tcmVTitle').textContent = d.title || '—';
            document.getElementById('tcmVDept').textContent = d.department || '—';
            document.getElementById('tcmVStatusText').textContent = d.status_label || 'Pending';
            document.getElementById('tcmVFullLink').href = d.show_url || '#';
            document.getElementById('tcmVPdfLink').href = d.print_url || '#';

            document.getElementById('tcmVKvNo').textContent = d.tender_no || '—';
            document.getElementById('tcmVKvTitle').textContent = d.title || '—';
            document.getElementById('tcmVKvDept').textContent = d.department || '—';
            document.getElementById('tcmVKvProc').textContent = d.procedure || '—';
            document.getElementById('tcmVKvAward').textContent = 'PKR ' + (d.award_val || '0.00');
            document.getElementById('tcmVKvFee').innerHTML = 'PKR ' + (d.tender_fee || '0.00') + ' <span class="tcm-pill tcm-pill-green">' + (d.tender_fee_status || 'No Fee') + '</span>';
            document.getElementById('tcmVKvBudget').textContent = 'PKR ' + (d.budget || '0.00');
            document.getElementById('tcmVKvBidSec').innerHTML = 'PKR ' + (d.bid_security || '0.00') + ' <span class="tcm-pill tcm-pill-blue">' + (d.bid_security_status || '-') + '</span>';
            document.getElementById('tcmVKvPerfSec').innerHTML = 'PKR ' + (d.perf_security || '0.00') + ' <span class="tcm-pill tcm-pill-blue">' + (d.perf_security_status || '-') + '</span>';

            document.getElementById('tcmVKvStatus').textContent = d.status_label || 'Pending';
            var sdBox = document.getElementById('tcmVSdStatusBox');
            if (sdBox) {
                if (d.status_kind === 'won') {
                    sdBox.style.background = '#ECFDF5'; sdBox.style.borderColor = '#86EFAC';
                    document.getElementById('tcmVKvStatus').style.color = '#15803D';
                } else if (d.status_kind === 'lost') {
                    sdBox.style.background = '#FEE2E2'; sdBox.style.borderColor = '#FCA5A5';
                    document.getElementById('tcmVKvStatus').style.color = '#DC2626';
                } else {
                    sdBox.style.background = '#FEF3C7'; sdBox.style.borderColor = '#FDE68A';
                    document.getElementById('tcmVKvStatus').style.color = '#B45309';
                }
            }
            var topPill = document.getElementById('tcmVStatusPill');
            if (topPill) {
                if (d.status_kind === 'won') {
                    topPill.style.background = '#DCFCE7'; topPill.style.borderColor = '#86EFAC'; topPill.style.color = '#15803D';
                } else if (d.status_kind === 'lost') {
                    topPill.style.background = '#FEE2E2'; topPill.style.borderColor = '#FCA5A5'; topPill.style.color = '#DC2626';
                } else {
                    topPill.style.background = '#FEF3C7'; topPill.style.borderColor = '#FDE68A'; topPill.style.color = '#B45309';
                }
            }
            document.getElementById('tcmVKvLoiDate').textContent = d.loi_date || '—';
            document.getElementById('tcmVKvWoDate').textContent = d.wo_date || '—';
            document.getElementById('tcmVKvStartDate').textContent = d.start_date || '—';
            document.getElementById('tcmVKvEndDate').textContent = d.end_date || '—';
            document.getElementById('tcmVKvDuration').textContent = d.duration || '—';

            document.getElementById('tcmVMiniFee').textContent = d.tender_fee || '0.00';
            document.getElementById('tcmVMiniAward').textContent = d.award_val || '0.00';
            document.getElementById('tcmVMiniBudget').textContent = d.budget || '0.00';

            document.getElementById('tcmVFinPurchase').textContent = 'PKR ' + (d.purchase_cost || '0.00');
            document.getElementById('tcmVFinSales').textContent = 'PKR ' + (d.sales_amount || '0.00');
            var profitEl = document.getElementById('tcmVFinProfit');
            profitEl.textContent = 'PKR ' + (d.gross_profit || '0.00');
            profitEl.style.color = d.gross_profit_neg ? '#DC2626' : '#15803D';
            document.getElementById('tcmVFinMargin').textContent = d.profit_margin || '-';

            var docStyles = {
                'Tender Document': { bg: '#E0F2FE', border: '#38BDF8', color: '#0369A1', icon: 'fa-solid fa-file-lines' },
                'Tender Fee Receipt': { bg: '#CCFBF1', border: '#2DD4BF', color: '#0F766E', icon: 'fa-solid fa-receipt' },
                'Bid Security': { bg: '#DBEAFE', border: '#60A5FA', color: '#1D4ED8', icon: 'fa-solid fa-shield-halved' },
                'Performance Security': { bg: '#DCFCE7', border: '#4ADE80', color: '#15803D', icon: 'fa-solid fa-circle-check' },
                'Letter of Intent': { bg: '#FEF3C7', border: '#FBBF24', color: '#B45309', icon: 'fa-solid fa-file-signature' },
                'Award Letter': { bg: '#FCE7F3', border: '#F472B6', color: '#BE185D', icon: 'fa-solid fa-award' },
                'Contract Details': { bg: '#EDE9FE', border: '#A78BFA', color: '#5B21B6', icon: 'fa-solid fa-file-contract' }
            };
            var docsBody = document.getElementById('tcmVDocsBody');
            docsBody.innerHTML = '';
            var docList = d.docs || [];
            if (!docList.length) {
                docsBody.innerHTML = '<tr><td colspan="3" style="padding:14px; color:#64748B; font-weight:600;">No documents uploaded yet.</td></tr>';
            } else {
                docList.forEach(function (doc, idx) {
                    var st = docStyles[doc.name] || { bg: '#EFF6FF', border: '#93C5FD', color: '#0866D9', icon: 'fa-solid fa-file' };
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td>' + String(idx + 1).padStart(2, '0') + '</td>' +
                        '<td><a href="' + doc.view_url + '" target="_blank" title="Open ' + doc.name + ' Viewer" style="display:flex; width:100%; align-items:center; justify-content:center; gap:6px; padding:5px 12px; border-radius:6px; background:' + st.bg + '; border:1px solid ' + st.border + '; color:' + st.color + ' !important; font-size:11.5px; font-weight:700; font-style:normal !important; white-space:nowrap; text-decoration:none; box-sizing:border-box;"><i class="' + st.icon + '" style="color:' + st.color + ' !important;"></i><span style="color:' + st.color + ' !important; font-style:normal !important;">' + doc.name + '</span></a></td>' +
                        '<td><div style="display:inline-flex; gap:5px; justify-content:center;">' +
                        '<a href="' + doc.view_url + '" target="_blank" title="View Document" style="padding:3px 9px; border-radius:6px; background:#EFF6FF; border:1px solid #93C5FD; color:#1D4ED8; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-eye"></i> View</a>' +
                        '<a href="' + doc.download_url + '" download style="padding:3px 9px; border-radius:6px; background:#ECFDF5; border:1px solid #86EFAC; color:#15803D; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-download"></i></a>' +
                        '<a href="' + doc.form_url + '" title="Edit / Upload Document" style="padding:3px 8px; border-radius:6px; background:#FEF3C7; border:1px solid #FBBF24; color:#B45309; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-pen"></i></a>' +
                        '</div></td>';
                    docsBody.appendChild(tr);
                });
            }

            var invBody = document.getElementById('tcmVInvBody');
            if (d.has_bill) {
                invBody.innerHTML = '<tr>' +
                    '<td style="font-weight:700; color:#0B2863;">#' + (d.inv_no || '—') + '</td>' +
                    '<td>' + (d.inv_date || '—') + '</td>' +
                    '<td style="font-weight:700;">' + (d.inv_amount || '—') + '</td>' +
                    '<td><span class="tcm-pill ' + (d.inv_status_key === 'completed' ? 'tcm-pill-blue' : 'tcm-pill-green') + '">' + (d.inv_status || 'Generated') + '</span></td>' +
                    '<td><div style="display:inline-flex; gap:5px; justify-content:center;">' +
                    '<a href="' + d.bill_view_url + '" style="padding:3px 9px; border-radius:6px; background:#EFF6FF; border:1px solid #93C5FD; color:#1D4ED8; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-eye"></i> View</a>' +
                    '<a href="' + d.bill_edit_url + '" style="padding:3px 9px; border-radius:6px; background:#FEF3C7; border:1px solid #FBBF24; color:#B45309; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-pen"></i> Edit Bill</a>' +
                    '</div></td>' +
                    '</tr>';
            } else {
                invBody.innerHTML = '<tr>' +
                    '<td colspan="4" style="padding:12px; color:#64748B; font-weight:600;">No standard bill created for this tender yet.</td>' +
                    '<td style="padding:12px;"><a href="' + (d.create_bill_url || '#') + '" style="display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:6px; background:#EFF6FF; border:1px solid #93C5FD; color:#1D4ED8; font-size:11px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-plus"></i> Create Bill</a></td>' +
                    '</tr>';
            }

            document.getElementById('tcmViewModal').classList.add('open');
        }

        function tcmToggleCSelect(id) {
            document.querySelectorAll('.tcm-cselect.open').forEach(function (el) {
                if (el.id !== id) {
                    el.classList.remove('open');
                    var b = el.querySelector('.tcm-cselect-btn');
                    if (b) b.setAttribute('aria-expanded', 'false');
                }
            });
            var wrap = document.getElementById(id);
            if (!wrap) return;
            var isOpen = wrap.classList.toggle('open');
            var btn = wrap.querySelector('.tcm-cselect-btn');
            if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }

        function tcmPickCSelect(dropId, inputId, labelId, val, text, optBtn) {
            var wrap = document.getElementById(dropId);
            document.getElementById(inputId).value = val;
            document.getElementById(labelId).textContent = text;
            if (wrap) {
                wrap.querySelectorAll('.tcm-cselect-opt').forEach(function (o) { o.classList.remove('is-selected'); });
                if (optBtn) optBtn.classList.add('is-selected');
                wrap.classList.remove('open');
                var btn = wrap.querySelector('.tcm-cselect-btn');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.tcm-cselect')) {
                document.querySelectorAll('.tcm-cselect.open').forEach(function (el) {
                    el.classList.remove('open');
                    var b = el.querySelector('.tcm-cselect-btn');
                    if (b) b.setAttribute('aria-expanded', 'false');
                });
            }
        });
    </script>
</x-app-layout>