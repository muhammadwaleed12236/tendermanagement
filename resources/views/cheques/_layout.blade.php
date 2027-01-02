@props([
    'title' => 'Cheque Details & Deductions Registry',
    'subtitle' => null,
    'periodLabel' => null,
    'backUrl' => null,
    'backLabel' => null,
])

<x-app-layout>
    <style>
        /* =========================================================================
           LOCKED GLOBAL MASTER DESIGN SYSTEM + CHEQUE DETAILS MODULE
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .chq-page-wrap {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 52%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 36px;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #0b2863;
            overflow-x: clip;
        }
        .chq-page-wrap *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
        }
        .chq-container {
            max-width: 1460px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        /* Lock PDF Master Header Banner */
        .chq-topbar {
            width: 100%;
            min-height: 82px;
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
            color: #ffffff;
        }
        .chq-banner-waves {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .chq-banner-secretariat {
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
            .chq-banner-secretariat { display: block; }
        }
        .chq-topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 3;
        }
        .chq-topbar-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            color: #0052B4;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }
        .chq-topbar-divider {
            width: 2px;
            height: 36px;
            background: rgba(255, 255, 255, 0.55);
            flex-shrink: 0;
        }
        .chq-topbar-title {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.015em;
            line-height: 1.2;
            color: #ffffff;
            margin: 0;
        }
        .chq-topbar-sub {
            font-size: 12px;
            font-weight: 500;
            color: #DCEEFF;
            margin: 2px 0 0;
        }
        .chq-topbar-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            position: relative;
            z-index: 3;
        }
        .chq-top-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            color: #0b2863;
            background: #ffffff;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
        }
        .chq-top-pill:hover { background: #eff6ff; }
        .chq-top-pill-glass {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.18);
            border: 1.5px solid rgba(255, 255, 255, 0.55);
            text-decoration: none;
            white-space: nowrap;
        }
        .chq-top-pill-glass:hover { background: rgba(255, 255, 255, 0.28); }

        /* Lock PDF Curved Tab Cards */
        .chq-section-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: hidden;
        }
        .chq-section-card.is-purple {
            border-color: #1565C0;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
        }
        .chq-section-bar,
        .chq-section-bar-purple,
        .chq-section-bar-navy {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            padding: 0 14px 0 0;
            font-size: 13.5px;
            font-weight: 800;
            display: flex;
            flex-wrap: nowrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            min-height: 46px;
        }
        .chq-section-bar-purple {
            background: #F5F8FE;
            border-bottom-color: #1565C0;
        }
        .chq-tab-wrap {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
        }
        .chq-tab-wrap > svg {
            display: block;
            width: 26px;
            height: auto;
            min-height: 46px;
            align-self: stretch;
            flex-shrink: 0;
        }
        .chq-tab-ico {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 11.5px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.18);
        }
        .chq-tab-pill {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 15px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
            flex: 0 0 auto;
        }
        .chq-tab-pill.is-blue { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); }
        .chq-tab-pill.is-purple { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); }
        .chq-tab-pill.is-purple .chq-tab-ico { color: #0866D9; }
        .chq-tab-pill.is-navy { background: linear-gradient(90deg, #0B2863 0%, #1565C0 100%); }
        .chq-tab-pill.is-navy .chq-tab-ico { color: #0B2863; }
        .chq-section-bar > .chq-legacy-tab,
        .chq-section-bar > div:first-child:not(.chq-tab-wrap) {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #ffffff;
            padding: 8px 22px 8px 16px;
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            clip-path: polygon(0 0, 100% 0, calc(100% - 18px) 100%, 0 100%);
        }
        .chq-section-bar-purple > div:first-child:not(.chq-tab-wrap) {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #ffffff;
            padding: 8px 22px 8px 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            clip-path: polygon(0 0, 100% 0, calc(100% - 18px) 100%, 0 100%);
        }
        .chq-section-bar-navy > div:first-child:not(.chq-tab-wrap) {
            background: linear-gradient(90deg, #0B2863 0%, #1565C0 100%);
            color: #ffffff;
            padding: 8px 22px 8px 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            clip-path: polygon(0 0, 100% 0, calc(100% - 18px) 100%, 0 100%);
        }
        .chq-section-bar > *:not(:first-child),
        .chq-section-bar-purple > *:not(:first-child),
        .chq-section-bar-navy > *:not(:first-child) {
            display: inline-flex;
            align-items: center;
            align-self: center;
            color: #0b2863;
            margin: 0;
            flex-shrink: 0;
        }
        @media (max-width: 960px) {
            .chq-section-bar,
            .chq-section-bar-purple,
            .chq-section-bar-navy {
                flex-wrap: wrap;
                padding-bottom: 6px;
            }
        }
        /* Two-Sheet View Switcher Tabs & Badges (fixes flat Alpine :style override) */
        .chq-sheet-switch-bar {
            background: #F4F8FE;
            border-bottom: 1.5px solid #CBD5E1;
            padding: 10px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .chq-sheet-switch-btn {
            padding: 7px 14px;
            border-radius: 9px;
            border: 1.5px solid #9DC0EC;
            background: #FFFFFF;
            color: #0B2863;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            transition: all 0.14s ease;
            box-shadow: 0 2px 6px rgba(11, 40, 99, 0.06);
        }
        .chq-sheet-switch-btn:hover {
            transform: translateY(-1px);
            background: #EFF6FF;
        }
        .chq-sheet-switch-btn.is-active-blue {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            border-color: #0052B4;
            box-shadow: 0 4px 12px rgba(8, 102, 217, 0.28);
        }
        .chq-sheet-switch-btn.is-active-green {
            background: linear-gradient(90deg, #15803D 0%, #16A34A 100%);
            color: #FFFFFF;
            border-color: #15803D;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.28);
        }
        .chq-sheet-switch-btn.is-active-purple {
            background: linear-gradient(90deg, #0B2863 0%, #1565C0 100%);
            color: #FFFFFF;
            border-color: #0B2863;
            box-shadow: 0 4px 12px rgba(11, 40, 99, 0.28);
        }
        .chq-sheet-switch-badge {
            padding: 1px 7px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            background: rgba(15, 23, 42, 0.09);
            color: inherit;
        }
        .chq-sheet-switch-btn.is-active-blue .chq-sheet-switch-badge,
        .chq-sheet-switch-btn.is-active-green .chq-sheet-switch-badge,
        .chq-sheet-switch-btn.is-active-purple .chq-sheet-switch-badge {
            background: rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
        }
        .chq-step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.55);
            color: #ffffff;
            font-size: 12px;
            font-weight: 900;
            flex-shrink: 0;
        }
        .chq-card-body {
            padding: 14px 16px;
        }

        /* Lock PDF Gradient-Wave KPI Cards */
        .chq-kpi-row-4 {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 14px;
        }
        @media (min-width: 640px) { .chq-kpi-row-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1200px) { .chq-kpi-row-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); } }

        .chq-kpi-row-3 {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 14px;
        }
        @media (min-width: 768px) { .chq-kpi-row-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }

        .chq-wave-kpi {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            border: 2px solid #1565C0;
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF2FD 100%);
            padding: 15px 14px 22px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 11px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
        }
        .chq-wave-kpi-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 22px;
            pointer-events: none;
            z-index: 1;
        }
        .chq-wave-kpi-body {
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            text-align: center;
        }
        .chq-wave-kpi-label {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.01em;
            line-height: 1.25;
        }
        .chq-wave-kpi-val {
            font-size: 23px;
            font-weight: 900;
            line-height: 1.15;
            margin: 4px 0 2px;
        }
        .chq-wave-kpi-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
        }
        .chq-wave-kpi-icon {
            order: -1;
            position: relative;
            z-index: 2;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid rgba(0, 0, 0, 0.34);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.28);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .chq-wave-kpi:hover .chq-wave-kpi-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        /* Lock PDF Wave KPI Grids (Sidebar-Aware Balanced Fitting) */
        .chq-kpi-grid-7 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 11px; }
        @media (min-width: 768px) { .chq-kpi-grid-7 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .chq-kpi-grid-7 { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        @media (min-width: 1580px) { .chq-kpi-grid-7 { grid-template-columns: repeat(7, minmax(0, 1fr)); } }
        .chq-kpi-grid-7 .chq-wave-kpi { padding: 13px 12px 22px; gap: 9px; border-radius: 16px; }
        .chq-kpi-grid-7 .chq-wave-kpi-label { font-size: 12.5px; font-weight: 800; line-height: 1.25; }
        .chq-kpi-grid-7 .chq-wave-kpi-val { font-size: 18px; }
        .chq-kpi-grid-7 .chq-wave-kpi-sub { font-size: 10.5px; line-height: 1.25; }
        .chq-kpi-grid-7 .chq-wave-kpi-icon { width: 42px; height: 42px; border-radius: 12px; font-size: 18px; }

        .chq-kpi-grid-6 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px; }
        @media (min-width: 720px) { .chq-kpi-grid-6 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .chq-kpi-grid-6 { grid-template-columns: repeat(6, minmax(0, 1fr)); } }

        .chq-sec4-kpi {
            padding: 8px 5px;
            border-radius: 11px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            text-align: center;
            min-width: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .chq-sec4-kpi-head {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            max-width: 100%;
        }
        .chq-sec4-kpi-ico {
            width: 19px;
            height: 19px;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 9.5px;
            flex-shrink: 0;
            color: #FFFFFF;
        }
        .chq-bottom-bar-card {
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 14px;
            padding: 18px 22px;
            box-shadow: 0 4px 14px rgba(15, 41, 74, 0.08);
        }

        .chq-kpi-grid-5 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        @media (min-width: 768px) { .chq-kpi-grid-5 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (min-width: 1220px) { .chq-kpi-grid-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); } }

        .chq-kpi-box {
            border-radius: 18px;
            padding: 13px 12px;
            border: 2px solid #9DC0EC;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            position: relative;
            overflow: hidden;
        }
        .chq-page-wrap select {
            appearance: auto !important;
            -webkit-appearance: auto !important;
            background-image: none !important;
            padding-right: 20px;
        }
        .chq-input {
            width: 100%;
            height: 36px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
        }
        .chq-input:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .chq-label {
            display: block;
            font-size: 11.5px;
            font-weight: 800;
            color: #0b2863;
            margin-bottom: 4px;
        }
        .chq-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            color: #ffffff !important;
            text-decoration: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.14);
            transition: filter .15s ease, transform .1s ease;
        }
        .chq-btn:hover { filter: brightness(0.95); transform: translateY(-1px); }
        .chq-btn-erp {
            min-height: 43px !important;
            padding: 10px 22px !important;
            border-radius: 10px !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            gap: 10px !important;
            border: 1.5px solid rgba(255, 255, 255, 0.25) !important;
            box-shadow: 0 4px 12px rgba(10, 62, 150, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.24) !important;
        }
        .chq-btn-sep {
            width: 1.5px;
            height: 18px;
            background: rgba(255, 255, 255, 0.62);
            display: inline-block;
            flex-shrink: 0;
        }
        .chq-excel-theme-btn.is-combined {
            background: linear-gradient(135deg, #991B1B 0%, #DC2626 100%) !important;
            border-color: #7F1D1D !important;
        }
        .chq-excel-theme-btn.is-dept {
            background: linear-gradient(135deg, #047857 0%, #10B981 100%) !important;
            border-color: #065F46 !important;
        }
        .chq-excel-theme-btn.is-company {
            background: linear-gradient(135deg, #5D2E14 0%, #8B4513 100%) !important;
            border-color: #451F0B !important;
        }
        .chq-excel-theme-btn.is-details {
            background: linear-gradient(135deg, #C2410C 0%, #F97316 100%) !important;
            border-color: #9A3412 !important;
        }
        .chq-btn-green { background: linear-gradient(180deg, #16a34a 0%, #15803d 100%) !important; }
        .chq-btn-emerald { background: linear-gradient(180deg, #0d9488 0%, #0f766e 100%) !important; }
        .chq-btn-teal { background: linear-gradient(180deg, #0284c7 0%, #0369a1 100%) !important; }
        .chq-btn-blue { background: linear-gradient(180deg, #1e7be5 0%, #0866d9 100%) !important; }
        .chq-btn-purple { background: linear-gradient(180deg, #1e7be5 0%, #0866d9 100%) !important; }
        .chq-btn-orange { background: linear-gradient(180deg, #ff9800 0%, #ea580c 100%) !important; }
        .chq-btn-amber { background: #f59e0b !important; color: #ffffff !important; }
        .chq-btn-navy { background: linear-gradient(180deg, #173870 0%, #0b2863 100%) !important; }
        .chq-btn-red { background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%) !important; }
        .chq-btn-gray { background: #64748b !important; }
        .chq-btn-light {
            background: #EFF5FD !important;
            color: #0b2863 !important;
            border: 1.5px solid #9DC0EC !important;
            box-shadow: none;
        }

        /* Lock PDF Separated Rounded Table Styling (Center Aligned Content) */
        .tr-table-wrap {
            border: 1.5px solid #5B9BD5;
            border-radius: 14px;
            padding: 5px;
            overflow-x: auto;
            background: #FFFFFF;
        }
        .chq-table-navy {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3px 3px;
            background: #FFFFFF;
            padding: 2px;
            text-align: center;
        }
        .chq-table-navy thead th {
            background: #E3F2FD;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            padding: 9px 8px;
            border: 1px solid #C5DDF7;
            border-radius: 7px;
            white-space: nowrap;
            text-align: center !important;
        }
        .chq-table-navy tbody tr:hover td {
            background: #F5F9FF;
        }
        .chq-table-navy tbody td {
            background: #FFFFFF;
            padding: 7px 8px;
            font-size: 12px;
            font-weight: 500;
            color: #111827;
            border: 1px solid #D7E8FC;
            border-radius: 6px;
            vertical-align: middle;
            text-align: center !important;
        }
        .chq-table-navy tfoot td {
            background: #DBEAFE;
            font-weight: 800;
            padding: 8px 8px;
            font-size: 12px;
            color: #0b2863;
            border: 1px solid #93C5FD;
            border-radius: 7px;
            text-align: center !important;
        }
        .chq-net-cell {
            background: #fef9c3 !important;
            color: #713f12 !important;
            font-weight: 800 !important;
        }
        .chq-grid-input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 4px 6px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            background: #ffffff;
        }
        .chq-grid-input:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.14);
        }

        /* Lock PDF Circular Pastel Actions */
        .tr-act-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .tr-act-btn:hover { transform: scale(1.08); filter: brightness(0.95); }
        .tr-act-view { background: #DCFCE7; color: #15803D; }
        .tr-act-edit { background: #FEF9C3; color: #B45309; }
        .tr-act-print { background: #DBEAFE; color: #1D4ED8; }
        .tr-act-delete { background: #FEE2E2; color: #DC2626; }

        .chq-bottom-5 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        @media (min-width: 900px) {
            .chq-bottom-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        }

        /* Combined Multi-Bill Payment Matching Modal */
        .chq-combine-overlay {
            position: fixed;
            inset: 0;
            z-index: 9990;
            background: rgba(10, 25, 60, 0.58);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 24px 20px;
            overflow-y: auto;
        }
        .chq-combine-overlay::-webkit-scrollbar { width: 8px; height: 8px; }
        .chq-combine-overlay::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.18); }
        .chq-combine-overlay::-webkit-scrollbar-thumb {
            background: rgba(147, 197, 253, 0.72);
            border-radius: 9999px;
        }
        .chq-combine-dialog {
            width: 100%;
            max-width: 1160px;
            margin: auto;
            background: #FFFFFF;
            border-radius: 16px;
            border: 2px solid #93C5FD;
            box-shadow: 0 26px 60px rgba(8, 36, 94, 0.34);
            overflow: hidden;
        }
        .chq-combine-dialog .chq-label {
            font-size: 12px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 5px;
        }
        .chq-combine-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 12px;
        }
        .chq-combine-kpi-card {
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 12px;
            padding: 11px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(8, 102, 217, 0.06);
        }
        .chq-combine-kpi-card.is-total {
            border-color: #86EFAC;
            box-shadow: 0 2px 8px rgba(21, 128, 61, 0.08);
        }
        .chq-combine-kpi-lbl {
            font-size: 11.5px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: 0.01em;
        }
        .chq-combine-kpi-val {
            font-size: 13.5px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.3;
            margin-top: 2px;
            word-break: break-word;
        }
        .chq-combine-kpi-val.is-dept { color: #0866D9; }
        .chq-combine-kpi-val.is-total { font-size: 14.5px; font-weight: 900; color: #15803D; }
        .chq-combine-workspace {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            align-items: stretch;
        }
        @media (min-width: 940px) {
            .chq-combine-workspace { grid-template-columns: 1.15fr 1fr; }
        }
        .chq-combine-tbl-wrap {
            border: 1.5px solid #5B9BD5;
            border-radius: 12px;
            padding: 4px;
            background: #FFFFFF;
            max-height: 295px;
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: #60A5FA #EFF6FF;
        }
        .chq-combine-tbl-wrap::-webkit-scrollbar { width: 7px; height: 7px; }
        .chq-combine-tbl-wrap::-webkit-scrollbar-track { background: #EFF6FF; border-radius: 9999px; }
        .chq-combine-tbl-wrap::-webkit-scrollbar-thumb {
            background: #60A5FA;
            border-radius: 9999px;
            border: 1px solid #EFF6FF;
        }
        .chq-combine-tbl-wrap::-webkit-scrollbar-thumb:hover { background: #0866D9; }
        .chq-combine-tbl thead th {
            position: sticky;
            top: 0;
            z-index: 2;
        }
        .chq-combine-tbl tbody tr.is-head-mismatch td {
            background: #FEE2E2 !important;
            border-color: #F87171 !important;
            color: #991B1B !important;
        }
        .chq-combine-quick-box {
            background: linear-gradient(180deg, #EFF6FF 0%, #F8FBFF 100%);
            border: 1.5px dashed #60A5FA;
            border-radius: 12px;
            padding: 11px 13px;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .chq-combine-quick-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.25;
        }
        .chq-combine-quick-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            background: #DBEAFE;
            border: 1px solid #93C5FD;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11.5px;
            flex-shrink: 0;
        }
        .chq-combine-tok-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 11px;
            border-radius: 10px;
            background: #FFFFFF;
            color: #0F172A;
            border: 1.5px solid #93C5FD;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(8, 102, 217, 0.08);
            transition: all .15s ease;
        }
        .chq-combine-tok-btn:hover {
            border-color: #0866D9;
            background: #EFF6FF;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(8, 102, 217, 0.16);
        }
        .chq-combine-tok-btn.is-active {
            background: linear-gradient(135deg, #00449E 0%, #0866D9 100%);
            color: #FFFFFF;
            border-color: #003E8A;
            box-shadow: 0 4px 12px rgba(8, 102, 217, 0.28);
        }
        .chq-combine-tok-tag {
            padding: 2px 8px;
            border-radius: 6px;
            background: #EFF6FF;
            color: #0052B4;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.01em;
        }
        .chq-combine-tok-btn.is-active .chq-combine-tok-tag {
            background: rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
        }
        .chq-combine-tok-amt {
            font-size: 12px;
            font-weight: 800;
            color: #0F172A;
        }
        .chq-combine-tok-btn.is-active .chq-combine-tok-amt {
            color: #FFFFFF;
        }
        .chq-combine-diff-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 9999px;
            font-size: 12.5px;
            font-weight: 800;
            border: 1.5px solid #93C5FD;
            background: #EFF6FF;
            color: #0B2863;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
        }
        .chq-combine-diff-pill.is-matched {
            background: #DCFCE7;
            border-color: #4ADE80;
            color: #14532D;
        }
        .chq-combine-diff-pill.is-mismatch {
            background: #FEE2E2;
            border-color: #F87171;
            color: #991B1B;
        }
        .chq-combine-diff-pill.is-warn {
            background: #FEF9C3;
            border-color: #FACC15;
            color: #713F12;
        }
        .chq-combine-submit-disabled {
            opacity: 0.52 !important;
            cursor: not-allowed !important;
            filter: grayscale(0.35);
        }

        /* Clean Highlight & Smooth Blink Effect for Key Summary Figures (Balance Amount, Vendor Total Profit, Remaining Advance) */
        @keyframes chqBalTextBlink {
            0%, 20%, 80%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.35;
            }
        }
        .chq-bal-amt-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 2px 9px;
            border-radius: 7px;
            font-weight: 900;
            font-size: 14.5px;
            line-height: 1.25;
            color: #15803D;
            background-color: rgba(220, 252, 231, 0.55);
            border: 1px solid rgba(34, 197, 94, 0.42);
            white-space: nowrap;
            box-shadow: none;
        }
        .chq-bal-amt-badge.is-negative {
            color: #DC2626;
            background-color: rgba(254, 226, 226, 0.55);
            border-color: rgba(248, 113, 113, 0.45);
        }
        .chq-bal-amt-badge > span {
            animation: chqBalTextBlink 3.2s ease-in-out infinite;
        }
        .chq-bal-amt-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        @media print {
            .chq-bal-amt-badge,
            .chq-bal-amt-badge > span,
            .chq-bal-amt-dot {
                animation: none !important;
                opacity: 1 !important;
                box-shadow: none !important;
            }
            .no-print, nav, header { display: none !important; }
            .chq-page-wrap { background: #ffffff !important; padding: 0 !important; }
            .chq-section-card { box-shadow: none !important; border-color: #cbd5e1 !important; }
            .chq-table-navy thead th, .chq-section-bar, .chq-section-bar-purple, .chq-section-bar-navy {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .chq-net-cell {
                background: #fef9c3 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    <div class="chq-page-wrap">
        <div class="chq-container">
            <!-- Lock PDF Master Header Banner -->
            <div class="chq-topbar no-print">
                <svg class="chq-banner-waves" viewBox="0 0 520 96" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M90,96 C195,90 250,42 355,26 C420,16 475,4 520,0 L520,96 Z" fill="#1E88E5" fill-opacity="0.60" />
                    <path d="M180,96 C275,92 330,52 425,36 C468,28 498,18 520,10 L520,96 Z" fill="#64B5F6" fill-opacity="0.45" />
                </svg>
                <div class="chq-banner-secretariat" aria-hidden="true">
                    <svg width="200" height="74" viewBox="0 0 240 86" fill="none">
                        <rect x="119" y="2" width="2" height="12" fill="#FFFFFF" />
                        <path d="M121 2.5H131L128.5 5.5L131 8.5H121V2.5Z" fill="#FFFFFF" />
                        <rect x="114" y="14" width="12" height="3.5" rx="1" fill="#FFFFFF" />
                        <path d="M98 34C98 22.5 107.8 16 120 16C132.2 16 142 22.5 142 34H98Z" fill="#FFFFFF" />
                        <rect x="93" y="34" width="54" height="5" rx="1" fill="#FFFFFF" fill-opacity="0.95" />
                        <polygon points="120,37 152,48 88,48" fill="#FFFFFF" />
                        <rect x="86" y="48" width="68" height="3" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="chq-topbar-left">
                    <div class="chq-topbar-icon">
                        @if(isset($icon))
                            {{ $icon }}
                        @else
                            <x-master-icon type="cheques" />
                        @endif
                    </div>
                    <div class="chq-topbar-divider"></div>
                    <div>
                        <h1 class="chq-topbar-title">{{ $title }}</h1>
                        @if($subtitle)
                            <p class="chq-topbar-sub">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>

                <div class="chq-topbar-right">
                    @isset($headerRight)
                        {{ $headerRight }}
                    @endisset

                    @if($periodLabel)
                        <span class="chq-top-pill">
                            <i class="fa-solid fa-calendar text-blue-700"></i>
                            <span>Period: {{ $periodLabel }}</span>
                        </span>
                    @endif

                    @if($backUrl && $backLabel)
                        <a href="{{ $backUrl }}" class="chq-top-pill-glass">
                            <i class="fa-solid fa-arrow-left"></i> {{ $backLabel }}
                        </a>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="no-print" style="padding:10px 14px;border-radius:10px;background:#ecfdf5;border:1.5px solid #6ee7b7;color:#065f46;font-size:13px;font-weight:700;display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="no-print" style="padding:10px 14px;border-radius:10px;background:#fff1f2;border:1.5px solid #fda4af;color:#9f1239;font-size:13px;font-weight:700;display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="no-print" style="padding:10px 14px;border-radius:10px;background:#fff1f2;border:1.5px solid #fda4af;color:#9f1239;font-size:13px;font-weight:600;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</x-app-layout>
