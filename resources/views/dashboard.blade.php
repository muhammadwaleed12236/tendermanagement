@php
    $hour = (int) now('Asia/Karachi')->format('H');
    $serverGreeting = match (true) {
        $hour >= 5 && $hour < 12 => 'Good Morning',
        $hour >= 12 && $hour < 17 => 'Good Afternoon',
        $hour >= 17 && $hour < 21 => 'Good Evening',
        default => 'Good Night',
    };
    $firmTitle = ($user->company_name ?: 'Al-Madina Enterprises') . ' - ERP';
    $visibleQuickButtons = $quickAccessButtons->where('is_visible', true)->values();
    $canDashWelcome = $user->isAdmin() || $user->hasPermission('dashboard.welcome');
    $canDashQuickAccess = $user->isAdmin() || $user->hasPermission('dashboard.quick_access');
    $canDashTodos = $user->isAdmin() || $user->hasPermission('dashboard.todos');
    $canDashBudget = $user->isAdmin() || $user->hasPermission('dashboard.budget');
    $canDashInvoices = $user->isAdmin() || $user->hasPermission('dashboard.invoices');
    $canDashAdvances = $user->isAdmin() || $user->hasPermission('dashboard.advances');
@endphp

<x-app-layout>
    <style>
        /* =========================================================================
           MAIN DASHBOARD — LOCKED BLUE & WHITE THEME + ANIMATED 6-SECTION LAYOUT
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .erp-dash-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, -apple-system, sans-serif);
            font-style: normal;
            background: linear-gradient(180deg, #E2EEFB 0%, #F5F8FE 50%, #E7F1FC 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 36px;
            color: #0B2863;
            transition: background 0.35s ease;
        }
        .erp-dash-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        .erp-dash-shell.lights-off {
            background: #EDF3FA;
        }
        .erp-dash-wrap {
            max-width: 1460px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .erp-dash-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            align-items: stretch;
        }
        @media (max-width: 1120px) {
            .erp-dash-row {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* Lock PDF Rounded Container Card + Ambient Light Toggle Support */
        .dash-lock-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: box-shadow 0.35s ease, transform 0.25s ease, border-color 0.25s ease;
        }
        .erp-dash-shell.lights-on .dash-lock-card {
            box-shadow: 0 10px 26px rgba(8, 102, 217, 0.14), 0 0 0 1px rgba(56, 189, 248, 0.22);
        }
        .erp-dash-shell.lights-off .dash-lock-card {
            box-shadow: none !important;
            border-color: #93B8E4;
        }

        /* Lock PDF Curved Section Tab Header */
        .dash-section-bar {
            background: linear-gradient(90deg, #EAF3FE 0%, #F5F8FE 100%);
            border-bottom: 2px solid #1565C0;
            min-height: 46px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
        }
        .dash-tab-left {
            display: flex;
            align-items: stretch;
            min-width: 0;
        }
        .dash-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 18px 8px 16px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }
        .dash-tab-ico {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #FFFFFF;
            flex-shrink: 0;
        }
        .dash-section-right {
            padding: 7px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .dash-view-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 8px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            color: #0052B4;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .dash-view-btn:hover {
            background: #0866D9;
            border-color: #0866D9;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        /* SECTION 01: Welcome Banner Card with Lamp + Floating Icons + Fade-In */
        @keyframes dashFadeUp {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatParticle {
            0%, 100% { transform: translateY(0px) scale(1); opacity: 0.45; }
            50% { transform: translateY(-9px) scale(1.12); opacity: 0.9; }
        }
        @keyframes floatIconBob {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        .dash-animate-enter {
            animation: dashFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .dash-welcome-banner {
            position: relative;
            border-radius: 16px;
            border: 2px solid #1565C0;
            background: linear-gradient(125deg, #004DA8 0%, #0866D9 52%, #0EA5E9 100%);
            padding: 20px 22px;
            color: #FFFFFF;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 204px;
            transition: box-shadow 0.35s ease, filter 0.35s ease, background 0.35s ease;
        }
        .erp-dash-shell.lights-on .dash-welcome-banner {
            box-shadow: 0 14px 32px rgba(8, 102, 217, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.45);
        }
        .erp-dash-shell.lights-off .dash-welcome-banner {
            box-shadow: none !important;
            background: linear-gradient(125deg, #1E3A6D 0%, #274C8B 100%);
        }
        .dash-welcome-waves {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }
        .dash-particle {
            position: absolute;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.32);
            pointer-events: none;
            z-index: 1;
            animation: floatParticle 4.2s ease-in-out infinite;
        }
        .erp-dash-shell.lights-off .dash-particle {
            opacity: 0 !important;
            animation: none !important;
        }
        .dash-welcome-left {
            position: relative;
            z-index: 4;
            flex: 1 1 280px;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .dash-greeting-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .dash-greeting-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.18);
            border: 1.5px solid rgba(255, 255, 255, 0.52);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            color: #FDE047;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.14);
            flex-shrink: 0;
        }
        .dash-greeting-text {
            font-size: 28px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            margin: 0;
        }
        .dash-welcome-sub {
            font-size: 14px;
            font-weight: 600;
            color: #E0F2FE;
            margin: 0;
            line-height: 1.35;
        }
        .dash-company-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            border-radius: 11px;
            background: #FFFFFF;
            border: 2px solid #DBEAFE;
            color: #0B2863;
            font-size: 13.5px;
            font-weight: 800;
            text-decoration: none;
            width: fit-content;
            box-shadow: 0 6px 16px rgba(7, 25, 61, 0.20);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .dash-company-btn:hover {
            transform: translateY(-2px);
            background: #EFF6FF;
            box-shadow: 0 10px 22px rgba(7, 25, 61, 0.26);
        }
        .dash-company-btn-ico {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: #0866D9;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        /* Light On/Off Switch inside Welcome Banner */
        .dash-light-toggle-wrap {
            position: absolute;
            top: 14px;
            right: 16px;
            z-index: 6;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px 4px 12px;
            border-radius: 999px;
            background: rgba(7, 25, 61, 0.55);
            border: 1.5px solid rgba(186, 230, 253, 0.5);
            backdrop-filter: blur(4px);
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            color: #FFFFFF;
        }
        .dash-toggle-track {
            width: 34px;
            height: 19px;
            border-radius: 999px;
            background: #22C55E;
            position: relative;
            transition: background 0.25s ease;
        }
        .dash-toggle-track.is-off {
            background: #64748B;
        }
        .dash-toggle-knob {
            width: 15px;
            height: 15px;
            border-radius: 999px;
            background: #FFFFFF;
            position: absolute;
            top: 2px;
            left: 17px;
            transition: left 0.25s ease;
        }
        .dash-toggle-track.is-off .dash-toggle-knob {
            left: 2px;
        }

        /* Right Welcome Stage: Interactive Lamp + Floating Orbit Icons */
        .dash-welcome-stage {
            position: relative;
            z-index: 3;
            width: 240px;
            height: 162px;
            flex-shrink: 0;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }
        @media (max-width: 640px) {
            .dash-welcome-stage {
                display: none;
            }
        }
        .dash-lamp-glow {
            position: absolute;
            top: 28px;
            left: 50%;
            transform: translateX(-50%);
            width: 175px;
            height: 125px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(254, 240, 138, 0.72) 0%, rgba(250, 204, 21, 0.24) 45%, rgba(250, 204, 21, 0) 75%);
            pointer-events: none;
            transition: opacity 0.35s ease;
        }
        .erp-dash-shell.lights-off .dash-lamp-glow {
            opacity: 0 !important;
        }
        .dash-float-badge {
            position: absolute;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.14);
            animation: floatIconBob 3.6s ease-in-out infinite;
        }
        .erp-dash-shell.lights-off .dash-float-badge {
            box-shadow: none !important;
        }

        /* SECTION 02: Quick Access 3D Buttons */
        .dash-quick-grid {
            padding: 16px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 11px;
            flex: 1 1 auto;
            align-content: center;
        }
        @media (max-width: 768px) {
            .dash-quick-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .dash-qa-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 8px;
            border-radius: 12px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFF6FF 100%);
            border: 1.5px solid #C9E1FF;
            border-bottom: 3.5px solid #93C5FD;
            text-decoration: none;
            color: #0B2863;
            font-size: 12.5px;
            font-weight: 700;
            text-align: center;
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
            min-height: 82px;
        }
        .erp-dash-shell.lights-on .dash-qa-btn {
            box-shadow: 0 4px 12px rgba(21, 101, 192, 0.10);
        }
        .erp-dash-shell.lights-off .dash-qa-btn {
            box-shadow: none !important;
        }
        .dash-qa-btn:hover {
            transform: translateY(-3px);
            border-color: #0866D9;
            background: linear-gradient(180deg, #FFFFFF 0%, #DBEAFE 100%);
        }
        .dash-qa-btn:active {
            transform: translateY(1px);
            border-bottom-width: 2px;
        }
        .dash-qa-ico {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.18);
            transition: transform 0.2s ease;
        }
        .dash-qa-btn:hover .dash-qa-ico {
            transform: scale(1.08);
        }
        .dash-qa-title {
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        /* SECTION 03: To-Do List 4 Mini KPI Cards (Lock PDF Shadow Icon Style) */
        .dash-todo-kpis {
            padding: 14px 14px 10px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }
        @media (max-width: 640px) {
            .dash-todo-kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .dash-mini-kpi {
            background: #FFFFFF;
            border: 1.5px solid #C9E1FF;
            border-radius: 12px;
            padding: 10px 11px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.22s ease, box-shadow 0.25s ease;
        }
        .dash-mini-kpi:hover {
            transform: translateY(-2px);
        }
        .dash-mini-kpi.is-blue { background: linear-gradient(180deg, #FFFFFF 0%, #EFF6FF 100%); border-color: #93C5FD; }
        .dash-mini-kpi.is-green { background: linear-gradient(180deg, #FFFFFF 0%, #F0FDF4 100%); border-color: #86EFAC; }
        .dash-mini-kpi.is-amber { background: linear-gradient(180deg, #FFFFFF 0%, #FFFBEB 100%); border-color: #FDE68A; }
        .dash-mini-kpi.is-red { background: linear-gradient(180deg, #FFFFFF 0%, #FEF2F2 100%); border-color: #FCA5A5; }
        .dash-mini-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 5px 12px rgba(15, 23, 42, 0.16);
        }
        .dash-mini-lbl {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
        }
        .dash-mini-val {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.1;
            margin-top: 2px;
        }

        /* Lock PDF Compact Table inside Sections 03, 05 & 06 */
        .dash-table-pad {
            padding: 0 14px 14px;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }
        .dash-table-box {
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            overflow-x: auto;
            background: #FFFFFF;
            flex: 1 1 auto;
        }
        .dash-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .dash-table thead th {
            background: linear-gradient(180deg, #EAF3FE 0%, #DCEBFA 100%);
            color: #0B2863;
            font-size: 12px;
            font-weight: 700;
            padding: 9px 8px;
            border-bottom: 1.5px solid #9DC0EC;
            border-right: 1px solid #D5E5F7;
            text-align: center;
            white-space: nowrap;
        }
        .dash-table thead th:last-child {
            border-right: 0;
        }
        .dash-table tbody td {
            padding: 8px 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #1F2937;
            border-bottom: 1px solid #E5EEF9;
            border-right: 1px solid #EDF3FC;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: background 0.16s ease;
        }
        .dash-table tbody td:last-child {
            border-right: 0;
        }
        .dash-table tbody tr:last-child td {
            border-bottom: 0;
        }
        .dash-table tbody tr:hover td {
            background: #EAF3FF;
        }
        .dash-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2.5px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* SECTION 04: Budget Utilization Overview */
        .dash-budget-body {
            padding: 16px 18px 18px;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }
        .dash-budget-top {
            display: grid;
            grid-template-columns: 190px minmax(0, 1fr);
            gap: 18px;
            align-items: center;
        }
        @media (max-width: 600px) {
            .dash-budget-top {
                grid-template-columns: minmax(0, 1fr);
                justify-items: center;
            }
        }
        .dash-donut-box {
            position: relative;
            width: 170px;
            height: 170px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dash-donut-center {
            position: absolute;
            text-align: center;
        }
        .dash-budget-cards {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .dash-budget-stat {
            background: #F8FBFF;
            border: 1.5px solid #C9E1FF;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .dash-progress-row {
            background: #F5F8FE;
            border: 1.5px solid #C9E1FF;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .dash-progress-track {
            flex: 1 1 auto;
            height: 12px;
            background: #DCEBFA;
            border-radius: 999px;
            overflow: hidden;
        }
        .dash-progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #16A34A 0%, #22C55E 65%, #F59E0B 100%);
            transition: width 1.1s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Quick Access Customize Modal */
        .qa-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 95;
            background: rgba(11, 40, 99, 0.56);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .qa-modal-card {
            width: 100%;
            max-width: 960px;
            max-height: 90vh;
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 55px rgba(11, 40, 99, 0.32);
            display: flex;
            flex-direction: column;
        }
        .qa-modal-head {
            background: linear-gradient(90deg, #0D47A1 0%, #0866D9 100%);
            color: #FFFFFF;
            padding: 13px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 800;
        }
        .qa-modal-body {
            padding: 16px 18px;
            background: #E3F2FD;
            overflow-y: auto;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 14px;
        }
        @media (max-width: 820px) {
            .qa-modal-body {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .qa-panel {
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .qa-panel-head {
            padding: 10px 12px;
            background: linear-gradient(180deg, #0D47A1 0%, #1565C0 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .qa-manage-list {
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 410px;
            overflow-y: auto;
        }
        .qa-manage-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 9px;
            border: 1.5px solid #C9E1FF;
            border-radius: 10px;
            background: #F8FBFF;
            cursor: grab;
            transition: background 0.16s ease, border-color 0.16s ease;
        }
        .qa-manage-row:hover {
            background: #EFF6FF;
            border-color: #0866D9;
        }
        .qa-avail-grid {
            padding: 12px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 9px;
            max-height: 365px;
            overflow-y: auto;
        }
        @media (max-width: 520px) {
            .qa-avail-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .qa-avail-card {
            position: relative;
            border: 1.5px solid #C9E1FF;
            border-radius: 10px;
            background: #FFFFFF;
            padding: 11px 6px 9px;
            text-align: center;
            cursor: pointer;
            transition: all 0.18s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .qa-avail-card:hover {
            border-color: #0866D9;
            background: #F0F7FF;
            transform: translateY(-2px);
        }
        .qa-add-dot {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #16A34A;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>

    @php
        $circ = 2 * pi() * 58;
        $dashLen = ($budgetSummary['utilization_pct'] / 100) * $circ;
    @endphp

    <div class="erp-dash-shell"
         :class="lightOn ? 'lights-on' : 'lights-off'"
         x-data="erpDashboardApp({
            initialGreeting: '{{ $serverGreeting }}',
            buttons: {{ Js::from($quickAccessButtons->values()) }},
            catalog: {{ Js::from($quickAccessCatalog) }},
            routeUrls: {{ Js::from(collect($quickAccessCatalog)->mapWithKeys(fn($i) => [$i['route_name'] => \Illuminate\Support\Facades\Route::has($i['route_name']) ? route($i['route_name']) : url('/dashboard')])) }},
            saveUrl: '{{ route('dashboard.quick-access.save') }}',
            resetUrl: '{{ route('dashboard.quick-access.reset') }}',
            csrfToken: '{{ csrf_token() }}'
         })">
        <div class="erp-dash-wrap">

            @if(session('success'))
                <div class="px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            <!-- =================================================================
                 ROW 1: SECTION 01 (WELCOME BANNER) + SECTION 02 (QUICK ACCESS)
                 ================================================================= -->
            @if($canDashWelcome || $canDashQuickAccess)
            <div class="erp-dash-row" style="{{ ($canDashWelcome && $canDashQuickAccess) ? '' : 'grid-template-columns:1fr;' }}">

                <!-- SECTION 01: Welcome Banner Animation + Light On/Off + Company Profile -->
                @if($canDashWelcome)
                <div class="dash-welcome-banner dash-animate-enter">
                    <!-- Subtle Waves & Floating Particles -->
                    <svg class="dash-welcome-waves" viewBox="0 0 680 220" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,220 C160,150 280,190 420,120 C520,70 600,90 680,35 L680,220 Z" fill="#FFFFFF" fill-opacity="0.08"/>
                        <path d="M120,220 C270,175 360,115 510,130 C590,138 640,95 680,68 L680,220 Z" fill="#FFFFFF" fill-opacity="0.10"/>
                    </svg>
                    <span class="dash-particle" style="width:8px;height:8px;top:24%;left:48%;"></span>
                    <span class="dash-particle" style="width:6px;height:6px;top:68%;left:42%;animation-delay:0.8s;"></span>
                    <span class="dash-particle" style="width:10px;height:10px;top:20%;right:30%;animation-delay:1.5s;"></span>
                    <span class="dash-particle" style="width:5px;height:5px;bottom:22%;right:36%;animation-delay:2.1s;"></span>

                    <!-- Light On/Off Toggle Pill -->
                    <button type="button"
                            @click="toggleLight()"
                            class="dash-light-toggle-wrap"
                            title="Toggle Dashboard Light Glow & Shadows">
                        <span x-text="lightOn ? 'Light On' : 'Light Off'">Light On</span>
                        <span class="dash-toggle-track" :class="{ 'is-off': !lightOn }">
                            <span class="dash-toggle-knob"></span>
                        </span>
                    </button>

                    <!-- Left: Dynamic Time Greeting + Firm Title + Company Profile Button -->
                    <div class="dash-welcome-left">
                        <div class="dash-greeting-row">
                            <div class="dash-greeting-icon-box" aria-hidden="true">
                                <i class="fa-solid" :class="greetingIcon"></i>
                            </div>
                            <h1 class="dash-greeting-text" x-text="greeting">{{ $serverGreeting }}</h1>
                        </div>

                        <p class="dash-welcome-sub">
                            Welcome to <strong style="color:#FFFFFF;">{{ $firmTitle }}</strong>
                        </p>

                        <a href="{{ route('company.profile') }}" class="dash-company-btn">
                            <span class="dash-company-btn-ico"><i class="fa-solid fa-building"></i></span>
                            <span>Company Profile</span>
                            <i class="fa-solid fa-chevron-right text-xs text-[#0866D9]"></i>
                        </a>
                    </div>

                    <!-- Right: Animated Desk Lamp & Floating ERP Feature Icons -->
                    <div class="dash-welcome-stage" aria-hidden="true">
                        <div class="dash-lamp-glow"></div>

                        <!-- Floating Feature Nodes -->
                        <span class="dash-float-badge" style="top:16px;left:18px;animation-delay:0s;"><i class="fa-solid fa-cart-shopping"></i></span>
                        <span class="dash-float-badge" style="top:64px;left:4px;animation-delay:0.5s;"><i class="fa-solid fa-file-invoice"></i></span>
                        <span class="dash-float-badge" style="bottom:14px;left:22px;animation-delay:1.1s;"><i class="fa-solid fa-chart-line"></i></span>
                        <span class="dash-float-badge" style="top:18px;right:20px;animation-delay:0.3s;"><i class="fa-solid fa-gear"></i></span>
                        <span class="dash-float-badge" style="top:66px;right:4px;animation-delay:0.9s;"><i class="fa-solid fa-users"></i></span>
                        <span class="dash-float-badge" style="bottom:14px;right:20px;animation-delay:1.4s;"><i class="fa-solid fa-coins"></i></span>

                        <!-- Sleek Vector Desk Lamp -->
                        <svg width="120" height="122" viewBox="0 0 120 122" fill="none" style="position:relative;z-index:2;cursor:pointer;" @click="toggleLight()">
                            <!-- Desk Base -->
                            <ellipse cx="60" cy="112" rx="34" ry="7" fill="#071A42"/>
                            <rect x="46" y="104" width="28" height="8" rx="4" fill="#1E3A8A" stroke="#60A5FA" stroke-width="1.2"/>
                            <!-- Articulated Arm -->
                            <path d="M60 105 L44 68 L64 38" stroke="#CBD5E1" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="44" cy="68" r="4.5" fill="#0EA5E9" stroke="#FFFFFF" stroke-width="1.5"/>
                            <!-- Shade -->
                            <path d="M52 24 L82 32 L78 52 L44 42 Z" fill="#0F172A" stroke="#93C5FD" stroke-width="1.5"/>
                            <!-- Bulb Light Beam -->
                            <circle cx="62" cy="48" r="9" :fill="lightOn ? '#FEF08A' : '#475569'"/>
                            <path x-show="lightOn" d="M48 48 L22 106 L96 106 L74 52 Z" fill="url(#lampCone)" opacity="0.55"/>
                            <defs>
                                <linearGradient id="lampCone" x1="60" y1="48" x2="60" y2="108" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#FEF08A" stop-opacity="0.85"/>
                                    <stop offset="100%" stop-color="#FEF08A" stop-opacity="0"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                </div>
                @endif

                <!-- SECTION 02: Quick Access (3D Buttons + Customize Quick Access Modal) -->
                @if($canDashQuickAccess)
                <div class="dash-lock-card dash-animate-enter" style="animation-delay:0.06s;">
                    <div class="dash-section-bar">
                        <div class="dash-tab-left">
                            <div class="dash-curved-tab">
                                <span class="dash-tab-ico"><i class="fa-solid fa-grid-2 fa-table-cells-large"></i></span>
                                <span>Quick Access</span>
                            </div>
                            <svg width="26" height="46" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>

                        <div class="dash-section-right">
                            @if($canCustomizeQuickAccess)
                                <button type="button" @click="openModal()" class="dash-view-btn">
                                    <i class="fa-solid fa-gear text-[#0866D9]"></i>
                                    <span>Customize Quick Access</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="dash-quick-grid">
                        <template x-for="btn in visibleButtons" :key="btn.module_key + '-' + btn.sort_order">
                            <a :href="routeUrls[btn.route_name] || '/dashboard'" class="dash-qa-btn" :title="btn.title">
                                <span class="dash-qa-ico" :style="'background:' + (btn.accent_color || '#0866D9')">
                                    <i :class="btn.icon_class"></i>
                                </span>
                                <span class="dash-qa-title" x-text="btn.title"></span>
                            </a>
                        </template>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- =================================================================
                 ROW 2: SECTION 03 (TO-DO LIST) + SECTION 04 (BUDGET UTILIZATION)
                 ================================================================= -->
            @if($canDashTodos || $canDashBudget)
            <div class="erp-dash-row" style="{{ ($canDashTodos && $canDashBudget) ? '' : 'grid-template-columns:1fr;' }}">

                <!-- SECTION 03: To-Do List -->
                @if($canDashTodos)
                <div class="dash-lock-card dash-animate-enter" style="animation-delay:0.12s;">
                    <div class="dash-section-bar">
                        <div class="dash-tab-left">
                            <div class="dash-curved-tab">
                                <span class="dash-tab-ico"><i class="fa-solid fa-list-check"></i></span>
                                <span>To-Do List</span>
                            </div>
                            <svg width="26" height="46" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>

                        <div class="dash-section-right">
                            <a href="{{ route('todos.index') }}" class="dash-view-btn">
                                <span>View All</span>
                                <i class="fa-solid fa-caret-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 4 Animated Counter Mini Cards -->
                    <div class="dash-todo-kpis">
                        <div class="dash-mini-kpi is-blue">
                            <span class="dash-mini-ico" style="background:#0866D9;"><i class="fa-solid fa-clipboard-list"></i></span>
                            <div>
                                <div class="dash-mini-lbl">Total Tasks</div>
                                <div class="dash-mini-val text-[#0B2863]" data-dash-count="{{ $todosStats['total'] }}">
                                    {{ str_pad((string) $todosStats['total'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>

                        <div class="dash-mini-kpi is-green">
                            <span class="dash-mini-ico" style="background:#16A34A;"><i class="fa-solid fa-check"></i></span>
                            <div>
                                <div class="dash-mini-lbl">Completed</div>
                                <div class="dash-mini-val text-[#15803D]" data-dash-count="{{ $todosStats['completed'] }}">
                                    {{ str_pad((string) $todosStats['completed'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>

                        <div class="dash-mini-kpi is-amber">
                            <span class="dash-mini-ico" style="background:#F59E0B;"><i class="fa-solid fa-hourglass-half"></i></span>
                            <div>
                                <div class="dash-mini-lbl">In Progress</div>
                                <div class="dash-mini-val text-[#B45309]" data-dash-count="{{ $todosStats['in_progress'] }}">
                                    {{ str_pad((string) $todosStats['in_progress'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>

                        <div class="dash-mini-kpi is-red">
                            <span class="dash-mini-ico" style="background:#DC2626;"><i class="fa-solid fa-calendar-xmark"></i></span>
                            <div>
                                <div class="dash-mini-lbl">Overdue</div>
                                <div class="dash-mini-val text-[#DC2626]" data-dash-count="{{ $todosStats['overdue'] }}">
                                    {{ str_pad((string) $todosStats['overdue'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5-Row Strictly Single-Line To-Do Table -->
                    <div class="dash-table-pad">
                        <div class="dash-table-box">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th style="width:52px;">Sr. No.</th>
                                        <th style="width:auto;text-align:left;padding-left:10px;">Task / Activity</th>
                                        <th style="width:94px;">Priority</th>
                                        <th style="width:104px;">Due Date</th>
                                        <th style="width:112px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($upcomingTodos as $idx => $todo)
                                        @php
                                            $prio = strtolower((string) ($todo->priority ?? 'medium'));
                                            $prioColor = match ($prio) {
                                                'urgent', 'high' => '#DC2626',
                                                'medium' => '#0866D9',
                                                default => '#0D9488',
                                            };
                                            $isOverdue = $todo->status !== 'completed' && $todo->due_date && $todo->due_date->isPast();
                                            $statusText = $todo->status === 'completed'
                                                ? 'Completed'
                                                : ($isOverdue ? 'Overdue' : ($todo->status === 'in_progress' ? 'In Progress' : 'Pending'));
                                            $statusStyle = match ($statusText) {
                                                'Completed' => 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;',
                                                'Overdue' => 'background:#FEE2E2;color:#DC2626;border:1px solid #FCA5A5;',
                                                'In Progress' => 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;',
                                                default => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;',
                                            };
                                        @endphp
                                        <tr>
                                            <td style="font-weight:700;color:#475569;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="text-align:left;padding-left:10px;font-weight:700;color:#0B2863;" title="{{ $todo->title }}">
                                                {{ $todo->title }}
                                            </td>
                                            <td style="font-weight:700;color:{{ $prioColor }};">
                                                <i class="fa-solid fa-angles-right text-[10px] mr-0.5"></i>{{ ucfirst($prio) }}
                                            </td>
                                            <td style="font-size:12px;">{{ $todo->due_date ? $todo->due_date->format('d-M-Y') : '-' }}</td>
                                            <td>
                                                <span class="dash-badge" style="{{ $statusStyle }}">{{ $statusText }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="padding:24px;color:#64748B;">No Tasks Found In To-Do List</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <!-- SECTION 04: Budget Utilization Overview -->
                @if($canDashBudget)
                <div class="dash-lock-card dash-animate-enter" style="animation-delay:0.18s;">
                    <div class="dash-section-bar">
                        <div class="dash-tab-left">
                            <div class="dash-curved-tab">
                                <span class="dash-tab-ico"><i class="fa-solid fa-chart-pie"></i></span>
                                <span>Budget Utilization Overview</span>
                            </div>
                            <svg width="26" height="46" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>

                        <div class="dash-section-right">
                            <a href="{{ route('department-budgets.index') }}" class="dash-view-btn">
                                <span>View All</span>
                                <i class="fa-solid fa-caret-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="dash-budget-body">
                        <div class="dash-budget-top">
                            <!-- 3D Ring Donut Chart -->
                            <div class="dash-donut-box">
                                <svg width="168" height="168" viewBox="0 0 156 156" style="transform: rotate(-90deg);">
                                    <defs>
                                        <linearGradient id="budgetRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#16A34A"/>
                                            <stop offset="65%" stop-color="#22C55E"/>
                                            <stop offset="100%" stop-color="#F59E0B"/>
                                        </linearGradient>
                                    </defs>
                                    <circle cx="78" cy="78" r="58" fill="none" stroke="#E2EEF9" stroke-width="20"/>
                                    <circle cx="78" cy="78" r="58" fill="none"
                                            stroke="url(#budgetRingGrad)"
                                            stroke-width="20"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ number_format($circ, 2, '.', '') }}"
                                            stroke-dashoffset="{{ number_format($circ - $dashLen, 2, '.', '') }}"/>
                                </svg>
                                <div class="dash-donut-center">
                                    <div style="font-size:24px;font-weight:800;color:#0B2863;line-height:1.1;">{{ number_format($budgetSummary['utilization_pct'], 2) }}%</div>
                                    <div style="font-size:12px;font-weight:700;color:#475569;margin-top:2px;">Utilization</div>
                                </div>
                            </div>

                            <!-- Utilized & Remaining Budget Cards -->
                            <div class="dash-budget-cards">
                                <div class="dash-budget-stat">
                                    <span class="dash-mini-ico" style="background:#16A34A;"><i class="fa-solid fa-money-bill-trend-up"></i></span>
                                    <div class="min-w-0 flex-1">
                                        <div style="font-size:13px;font-weight:700;color:#334155;">Utilized Amount</div>
                                        <div style="font-size:21px;font-weight:800;color:#0B2863;margin-top:2px;">PKR {{ number_format($budgetSummary['utilized'], 0) }}</div>
                                    </div>
                                </div>

                                <div class="dash-budget-stat">
                                    <span class="dash-mini-ico" style="background:#F59E0B;"><i class="fa-solid fa-piggy-bank"></i></span>
                                    <div class="min-w-0 flex-1">
                                        <div style="font-size:13px;font-weight:700;color:#334155;">Remaining Budget</div>
                                        <div style="font-size:21px;font-weight:800;color:#DC2626;margin-top:2px;">PKR {{ number_format($budgetSummary['remaining'], 0) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Budget vs Utilization Progress Bar -->
                        <div class="dash-progress-row">
                            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                                <span style="width:28px;height:28px;border-radius:8px;background:#DBEAFE;color:#0866D9;display:inline-flex;align-items:center;justify-content:center;font-size:14px;">
                                    <i class="fa-solid fa-bullseye"></i>
                                </span>
                                <span style="font-size:12.5px;font-weight:700;color:#0B2863;line-height:1.2;">
                                    Budget Vs Utilization (Overall)
                                </span>
                            </div>

                            <div class="dash-progress-track">
                                <div class="dash-progress-fill" style="width: {{ min(100, $budgetSummary['utilization_pct']) }}%;"></div>
                            </div>

                            <strong style="font-size:16px;font-weight:800;color:#0B2863;flex-shrink:0;">{{ number_format($budgetSummary['utilization_pct'], 2) }}%</strong>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- =================================================================
                 ROW 3: SECTION 05 (RECENT INVOICES) + SECTION 06 (ADVANCE TRANSACTIONS)
                 ================================================================= -->
            @if($canDashInvoices || $canDashAdvances)
            <div class="erp-dash-row" style="{{ ($canDashInvoices && $canDashAdvances) ? '' : 'grid-template-columns:1fr;' }}">

                <!-- SECTION 05: Recent Invoices -->
                @if($canDashInvoices)
                <div class="dash-lock-card dash-animate-enter" style="animation-delay:0.24s;">
                    <div class="dash-section-bar">
                        <div class="dash-tab-left">
                            <div class="dash-curved-tab">
                                <span class="dash-tab-ico"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                                <span>Recent Invoices</span>
                            </div>
                            <svg width="26" height="46" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>

                        <div class="dash-section-right">
                            <a href="{{ route('bills.index') }}" class="dash-view-btn">
                                <span>View All</span>
                                <i class="fa-solid fa-caret-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="dash-table-pad" style="padding-top:14px;">
                        <div class="dash-table-box">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th style="width:54px;">Sr. No.</th>
                                        <th style="width:112px;">Invoice No.</th>
                                        <th style="width:105px;">Invoice Date</th>
                                        <th style="width:auto;text-align:left;padding-left:10px;">Department / Customer</th>
                                        <th style="width:128px;">Bill Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentInvoices as $idx => $bill)
                                        <tr>
                                            <td style="font-weight:700;color:#475569;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td>
                                                <a href="{{ route('bills.show', $bill->id) }}" style="color:#0866D9;font-weight:800;text-decoration:none;">
                                                    {{ $bill->bill_number ? ('INV-' . $bill->bill_number) : ('INV-' . str_pad((string) $bill->id, 4, '0', STR_PAD_LEFT)) }}
                                                </a>
                                            </td>
                                            <td style="font-size:12px;">{{ $bill->invoice_date ? $bill->invoice_date->format('d-M-Y') : ($bill->created_at?->format('d-M-Y') ?? '-') }}</td>
                                            <td style="text-align:left;padding-left:10px;font-weight:700;color:#0B2863;" title="{{ $bill->department?->name ?? 'General' }}">
                                                {{ $bill->department?->name ?? ($bill->company?->name ?? 'General Department') }}
                                            </td>
                                            <td style="font-weight:800;color:#0F172A;">Rs. {{ number_format((float) $bill->net_amount, 0) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="padding:24px;color:#64748B;">No Recent Invoices Found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <!-- SECTION 06: Recent Advance Transactions -->
                @if($canDashAdvances)
                <div class="dash-lock-card dash-animate-enter" style="animation-delay:0.30s;">
                    <div class="dash-section-bar">
                        <div class="dash-tab-left">
                            <div class="dash-curved-tab">
                                <span class="dash-tab-ico"><i class="fa-solid fa-coins"></i></span>
                                <span>Recent Advance Transactions</span>
                            </div>
                            <svg width="26" height="46" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                            </svg>
                        </div>

                        <div class="dash-section-right">
                            <a href="{{ route('advance-payments.register') }}" class="dash-view-btn">
                                <span>View All</span>
                                <i class="fa-solid fa-caret-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="dash-table-pad" style="padding-top:14px;">
                        <div class="dash-table-box">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th style="width:48px;">Sr. No.</th>
                                        <th style="width:94px;">Advance Date</th>
                                        <th style="width:auto;text-align:left;padding-left:8px;">Department / Project</th>
                                        <th style="width:104px;">Advance Amt</th>
                                        <th style="width:104px;">Adjusted Amt</th>
                                        <th style="width:96px;">Outstanding</th>
                                        <th style="width:86px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentAdvances as $idx => $adv)
                                        @php
                                            $advBadgeStyle = match ($adv->status) {
                                                'Adjusted' => 'background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;',
                                                'Partial' => 'background:#FEF3C7;color:#B45309;border:1px solid #FDE68A;',
                                                default => 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;',
                                            };
                                        @endphp
                                        <tr>
                                            <td style="font-weight:700;color:#475569;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-size:11.5px;">{{ $adv->advance_date }}</td>
                                            <td style="text-align:left;padding-left:8px;font-weight:700;color:#0B2863;" title="{{ $adv->department_name }}">
                                                {{ $adv->department_name }}
                                            </td>
                                            <td style="font-weight:700;">Rs. {{ number_format($adv->advance_amount, 0) }}</td>
                                            <td style="font-weight:700;color:#15803D;">Rs. {{ number_format($adv->adjusted_amount, 0) }}</td>
                                            <td style="font-weight:700;color:{{ $adv->outstanding > 0 ? '#DC2626' : '#64748B' }};">Rs. {{ number_format($adv->outstanding, 0) }}</td>
                                            <td>
                                                <span class="dash-badge" style="{{ $advBadgeStyle }}">{{ $adv->status }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" style="padding:24px;color:#64748B;">No Recent Advance Transactions Found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>

        <!-- =================================================================
             CUSTOMIZE QUICK ACCESS MODAL (Drag & Drop + Unlimited Buttons)
             ================================================================= -->
        <div x-show="modalOpen"
             @keydown.escape.window="modalOpen = false"
             class="qa-modal-backdrop"
             style="display:none;"
             role="dialog"
             aria-modal="true"
             aria-label="Customize Quick Access">
            <div class="qa-modal-card" @click.outside="modalOpen = false">
                <div class="qa-modal-head">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-gear"></i>
                        <span>Customize Quick Access</span>
                    </div>
                    <button type="button" @click="modalOpen = false" class="bg-transparent border-0 text-white text-xl cursor-pointer leading-none">&times;</button>
                </div>

                <div class="qa-modal-body">
                    <!-- Left Column: Manage Quick Access (Drag & Drop Order, Rename, Icon, Visibility, Delete) -->
                    <div class="qa-panel">
                        <div class="qa-panel-head">
                            <span><i class="fa-solid fa-arrows-up-down-left-right mr-1.5"></i> Manage Quick Access</span>
                            <span class="text-[11px] font-semibold bg-white/15 px-2 py-0.5 rounded-md">Drag &amp; Drop To Change Order</span>
                        </div>

                        <div class="qa-manage-list">
                            <template x-for="(item, idx) in draftButtons" :key="item._uid">
                                <div class="qa-manage-row"
                                     draggable="true"
                                     @dragstart="dragIdx = idx"
                                     @dragover.prevent
                                     @drop="reorderDraft(idx)">
                                    <span class="text-slate-400 text-xs px-1" title="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></span>

                                    <span class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-sm shrink-0"
                                          :style="'background:' + (item.accent_color || '#0866D9')">
                                        <i :class="item.icon_class"></i>
                                    </span>

                                    <div class="flex-1 min-w-0">
                                        <template x-if="editingUid === item._uid">
                                            <input type="text"
                                                   x-model="item.title"
                                                   @keydown.enter.prevent="editingUid = null"
                                                   @blur="editingUid = null"
                                                   class="w-full px-2 py-1 text-xs font-bold border border-blue-400 rounded-md focus:outline-none">
                                        </template>
                                        <template x-if="editingUid !== item._uid">
                                            <div class="text-[13px] font-bold text-[#0B2863] truncate" x-text="item.title"></div>
                                        </template>
                                    </div>

                                    <!-- Edit Button Title -->
                                    <button type="button"
                                            @click="editingUid = (editingUid === item._uid ? null : item._uid)"
                                            class="w-7 h-7 rounded-md bg-blue-50 text-[#0866D9] border border-blue-200 flex items-center justify-center text-xs cursor-pointer"
                                            title="Edit Title">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <!-- Change Icon Picker Trigger -->
                                    <button type="button"
                                            @click="cycleIcon(idx)"
                                            class="w-7 h-7 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 flex items-center justify-center text-xs cursor-pointer"
                                            title="Cycle Icon Style">
                                        <i class="fa-regular fa-image"></i>
                                    </button>

                                    <!-- Show / Hide Switch -->
                                    <button type="button"
                                            @click="item.is_visible = !item.is_visible"
                                            class="w-9 h-5 rounded-full relative transition cursor-pointer border-0"
                                            :style="'background:' + (item.is_visible ? '#16A34A' : '#94A3B8')"
                                            :title="item.is_visible ? 'Visible' : 'Hidden'">
                                        <span class="w-4 h-4 rounded-full bg-white absolute top-0.5 transition-all"
                                              :style="'left:' + (item.is_visible ? '18px' : '2px')"></span>
                                    </button>

                                    <!-- Remove Button -->
                                    <button type="button"
                                            @click="removeDraft(idx)"
                                            class="w-7 h-7 rounded-md bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-xs cursor-pointer"
                                            title="Remove Button">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Right Column: Available Modules (Add Unlimited Buttons) -->
                    <div class="qa-panel">
                        <div class="qa-panel-head">
                            <span><i class="fa-solid fa-circle-plus mr-1.5"></i> Available Modules (Add Buttons)</span>
                            <input type="text"
                                   x-model="moduleSearch"
                                   placeholder="Search Module..."
                                   class="px-2.5 py-1 rounded-md text-xs text-slate-900 bg-white border-0 w-36 focus:outline-none">
                        </div>

                        <div class="qa-avail-grid">
                            <template x-for="mod in filteredCatalog" :key="mod.module_key">
                                <button type="button" @click="addFromCatalog(mod)" class="qa-avail-card">
                                    <span class="qa-add-dot"><i class="fa-solid fa-plus"></i></span>
                                    <span class="w-10 h-10 rounded-xl text-white flex items-center justify-center text-base shadow-sm"
                                          :style="'background:' + mod.accent_color">
                                        <i :class="mod.icon_class"></i>
                                    </span>
                                    <span class="text-[11.5px] font-bold text-[#0B2863] leading-tight" x-text="mod.title"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Footer Controls -->
                <div class="px-5 py-3 bg-[#F5F8FE] border-t border-[#BFD7F4] flex flex-wrap items-center justify-between gap-3">
                    <button type="button"
                            @click="resetToDefault()"
                            :disabled="saving"
                            class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold inline-flex items-center gap-2 cursor-pointer hover:bg-slate-100">
                        <i class="fa-solid fa-rotate-left text-[#0866D9]"></i>
                        <span>Reset To Default</span>
                    </button>

                    <div class="flex items-center gap-2.5">
                        <button type="button"
                                @click="modalOpen = false"
                                class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-bold cursor-pointer hover:bg-slate-100">
                            Cancel
                        </button>
                        <button type="button"
                                @click="saveQuickAccess()"
                                :disabled="saving"
                                class="px-5 py-2 rounded-lg bg-[#0866D9] hover:bg-[#0052B4] border-0 text-white text-xs font-extrabold inline-flex items-center gap-2 cursor-pointer shadow">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span x-text="saving ? 'Saving...' : 'Save Changes'">Save Changes</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function erpDashboardApp(cfg) {
            const iconCycle = [
                'fa-solid fa-box-open',
                'fa-solid fa-cart-plus',
                'fa-solid fa-hand-holding-dollar',
                'fa-solid fa-gavel',
                'fa-solid fa-coins',
                'fa-solid fa-book-open',
                'fa-solid fa-chart-column',
                'fa-solid fa-database',
                'fa-solid fa-file-invoice-dollar',
                'fa-solid fa-building-columns',
                'fa-solid fa-cubes',
                'fa-solid fa-sliders',
            ];
            let uidSeq = 1;

            return {
                lightOn: localStorage.getItem('erp_dashboard_lights') !== '0',
                greeting: cfg.initialGreeting || 'Good Morning',
                greetingIcon: 'fa-sun',
                buttons: (cfg.buttons || []).map(b => ({ ...b, _uid: 'b-' + (uidSeq++) })),
                draftButtons: [],
                catalog: cfg.catalog || [],
                routeUrls: cfg.routeUrls || {},
                moduleSearch: '',
                modalOpen: false,
                editingUid: null,
                dragIdx: null,
                saving: false,

                init() {
                    this.updateGreetingByPkt();
                    setInterval(() => this.updateGreetingByPkt(), 60000);
                    this.animateCounters();
                },

                get visibleButtons() {
                    return this.buttons.filter(b => !!b.is_visible);
                },

                get filteredCatalog() {
                    const q = (this.moduleSearch || '').trim().toLowerCase();
                    if (!q) return this.catalog;
                    return this.catalog.filter(m => m.title.toLowerCase().includes(q));
                },

                updateGreetingByPkt() {
                    try {
                        const hr = parseInt(new Intl.DateTimeFormat('en-US', {
                            timeZone: 'Asia/Karachi',
                            hour: '2-digit',
                            hour12: false
                        }).format(new Date()), 10);

                        if (hr >= 5 && hr < 12) {
                            this.greeting = 'Good Morning';
                            this.greetingIcon = 'fa-sun';
                        } else if (hr >= 12 && hr < 17) {
                            this.greeting = 'Good Afternoon';
                            this.greetingIcon = 'fa-sun';
                        } else if (hr >= 17 && hr < 21) {
                            this.greeting = 'Good Evening';
                            this.greetingIcon = 'fa-cloud-sun';
                        } else {
                            this.greeting = 'Good Night';
                            this.greetingIcon = 'fa-moon';
                        }
                    } catch (e) {}
                },

                toggleLight() {
                    this.lightOn = !this.lightOn;
                    localStorage.setItem('erp_dashboard_lights', this.lightOn ? '1' : '0');
                },

                animateCounters() {
                    document.querySelectorAll('[data-dash-count]').forEach(el => {
                        const target = parseInt(el.getAttribute('data-dash-count') || '0', 10);
                        if (target <= 0) return;
                        let current = 0;
                        const steps = 18;
                        const inc = Math.max(1, Math.ceil(target / steps));
                        const timer = setInterval(() => {
                            current = Math.min(target, current + inc);
                            el.textContent = String(current).padStart(2, '0');
                            if (current >= target) clearInterval(timer);
                        }, 24);
                    });
                },

                openModal() {
                    this.draftButtons = this.buttons.map(b => ({ ...b, _uid: 'd-' + (uidSeq++) }));
                    this.moduleSearch = '';
                    this.editingUid = null;
                    this.modalOpen = true;
                },

                reorderDraft(targetIdx) {
                    if (this.dragIdx === null || this.dragIdx === targetIdx) return;
                    const copy = [...this.draftButtons];
                    const [moved] = copy.splice(this.dragIdx, 1);
                    copy.splice(targetIdx, 0, moved);
                    this.draftButtons = copy;
                    this.dragIdx = null;
                },

                cycleIcon(idx) {
                    const cur = this.draftButtons[idx].icon_class;
                    const pos = iconCycle.indexOf(cur);
                    this.draftButtons[idx].icon_class = iconCycle[(pos + 1) % iconCycle.length];
                },

                removeDraft(idx) {
                    this.draftButtons.splice(idx, 1);
                },

                addFromCatalog(mod) {
                    this.draftButtons.push({
                        _uid: 'n-' + (uidSeq++),
                        module_key: mod.module_key,
                        title: mod.title,
                        route_name: mod.route_name,
                        icon_class: mod.icon_class,
                        accent_color: mod.accent_color,
                        is_visible: true,
                    });
                },

                async saveQuickAccess() {
                    if (!this.draftButtons.length) {
                        alert('Keep at least one Quick Access button.');
                        return;
                    }
                    this.saving = true;
                    try {
                        const res = await fetch(cfg.saveUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': cfg.csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                buttons: this.draftButtons.map(b => ({
                                    module_key: b.module_key,
                                    title: b.title,
                                    route_name: b.route_name,
                                    icon_class: b.icon_class,
                                    accent_color: b.accent_color || '#0866D9',
                                    is_visible: !!b.is_visible,
                                })),
                            }),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.buttons = data.buttons.map(b => ({ ...b, _uid: 's-' + (uidSeq++) }));
                            this.modalOpen = false;
                        } else {
                            alert(data.message || 'Unable to save Quick Access buttons.');
                        }
                    } catch (e) {
                        alert('Network error saving Quick Access settings.');
                    } finally {
                        this.saving = false;
                    }
                },

                async resetToDefault() {
                    this.saving = true;
                    try {
                        const res = await fetch(cfg.resetUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': cfg.csrfToken,
                                'Accept': 'application/json',
                            },
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.buttons = data.buttons.map(b => ({ ...b, _uid: 'r-' + (uidSeq++) }));
                            this.draftButtons = this.buttons.map(b => ({ ...b, _uid: 'rd-' + (uidSeq++) }));
                        }
                    } finally {
                        this.saving = false;
                    }
                },
            };
        }
    </script>
</x-app-layout>
