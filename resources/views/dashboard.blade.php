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
           MAIN DASHBOARD — GLOWING ELECTRIC ROYAL BLUE & LOGIN NIGHT MODE
           Font Family: Inter (Strict No-Italic Policy)
           ========================================================================= */
        .erp-dash-shell {
            font-family: var(--erp-font-family, 'Inter', system-ui, -apple-system, sans-serif);
            font-style: normal;
            position: relative;
            min-height: calc(100vh - 64px);
            padding: 16px 18px 38px;
            color: #0B2863;
            overflow-x: clip;
            background:
                radial-gradient(ellipse 68% 58% at 22% 16%, rgba(56, 189, 248, 0.34) 0%, transparent 62%),
                radial-gradient(ellipse 58% 54% at 84% 78%, rgba(14, 165, 233, 0.28) 0%, transparent 60%),
                linear-gradient(180deg, #042566 0%, #0A4DC0 46%, #04225E 100%);
            transition: background 0.45s ease, color 0.35s ease;
        }
        .erp-dash-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            box-sizing: border-box;
            font-style: normal !important;
        }
        /* Flowing Luminous Cyan Glow Canvas Behind Dashboard Cards (Day / Light On) */
        .dash-ambient-canvas {
            position: fixed;
            inset: 62px 0 0 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(circle 420px at 26% 24%, rgba(56, 189, 248, 0.22) 0%, transparent 72%),
                radial-gradient(circle 380px at 78% 28%, rgba(250, 204, 21, 0.09) 0%, transparent 70%);
            opacity: 1;
            transition: opacity 0.45s ease;
        }
        /* Night / Light OFF State (Matches Portal Login Night Sky across ALL Color Themes) */
        .erp-dash-shell.lights-off {
            background:
                radial-gradient(ellipse 60% 56% at 28% 36%, rgba(11, 63, 152, 0.26) 0%, transparent 72%),
                radial-gradient(ellipse 52% 52% at 78% 72%, rgba(7, 50, 128, 0.22) 0%, transparent 70%),
                linear-gradient(180deg, #021132 0%, #010A20 58%, #010614 100%) !important;
            color: #E2EEFF !important;
        }
        .erp-dash-shell.lights-off .dash-ambient-canvas {
            opacity: 0 !important;
        }

        .erp-dash-wrap {
            position: relative;
            z-index: 2;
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

        /* Glowing Neon-Rimmed Dashboard Cards (Day Bright Glow -> Night Login Card) */
        .dash-lock-card {
            background: linear-gradient(180deg, #FFFFFF 0%, #F4F9FF 100%);
            border: 2px solid #7DD3FC;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow:
                0 0 24px rgba(56, 189, 248, 0.50),
                0 14px 30px rgba(2, 16, 52, 0.34),
                inset 0 1px 0 #FFFFFF;
            transition: box-shadow 0.35s ease, transform 0.25s ease, border-color 0.3s ease, background 0.35s ease;
        }
        .dash-lock-card:hover {
            transform: translateY(-2px);
            box-shadow:
                0 0 30px rgba(56, 189, 248, 0.68),
                0 18px 34px rgba(2, 16, 52, 0.42),
                inset 0 1px 0 #FFFFFF;
        }
        .erp-dash-shell.lights-off .dash-lock-card {
            background: linear-gradient(165deg, rgba(6, 34, 92, 0.95) 0%, rgba(3, 19, 58, 0.97) 58%, rgba(2, 12, 42, 0.98) 100%);
            border: 1.5px solid #229BFF;
            box-shadow:
                0 0 24px rgba(0, 150, 255, 0.32),
                0 18px 36px rgba(0, 4, 18, 0.72),
                inset 0 0 24px rgba(14, 114, 232, 0.18);
            color: #F0F7FF;
        }

        /* Luminous Royal Header Strip across All Dashboard Cards */
        .dash-section-bar {
            background: linear-gradient(180deg, #1E82F5 0%, #095CD0 54%, #053A96 100%);
            border-bottom: 1.5px solid rgba(125, 211, 252, 0.75);
            min-height: 46px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.45);
        }
        .erp-dash-shell.lights-off .dash-section-bar {
            background: linear-gradient(180deg, rgba(16, 78, 178, 0.85) 0%, rgba(6, 34, 94, 0.96) 100%);
            border-bottom-color: rgba(56, 189, 248, 0.42);
        }
        .dash-tab-left {
            display: flex;
            align-items: center;
            min-width: 0;
        }
        .dash-curved-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            background: transparent;
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 800;
            white-space: nowrap;
            text-shadow: 0 1px 3px rgba(0, 12, 42, 0.35);
        }
        .dash-tab-left > svg,
        .dash-tab-cap { display: none !important; }
        .dash-tab-ico {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.32) 0%, rgba(255, 255, 255, 0.14) 100%);
            border: 1px solid rgba(255, 255, 255, 0.65);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #FFFFFF;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 12, 42, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.6);
        }
        .dash-section-right {
            padding: 6px 14px;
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
            border-radius: 999px;
            background: linear-gradient(180deg, #FFFFFF 0%, #E0F2FE 100%);
            border: 1.5px solid #BAE6FD;
            color: #072A6E;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(2, 16, 52, 0.24), inset 0 1px 0 #FFFFFF;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .dash-view-btn:hover {
            background: #FFFFFF;
            border-color: #FFFFFF;
            color: #0052B4;
            box-shadow: 0 0 14px rgba(186, 230, 253, 0.90);
            transform: translateY(-1px);
        }
        .erp-dash-shell.lights-off .dash-view-btn {
            background: rgba(14, 165, 233, 0.22);
            border-color: rgba(103, 210, 255, 0.65);
            color: #E0F2FE;
        }
        .erp-dash-shell.lights-off .dash-view-btn:hover {
            background: #0EA5E9;
            color: #FFFFFF;
        }

        /* SECTION 01: Welcome Banner Card with 3D Lamp + Orbit Icons + Day/Night Light Switch */
        @keyframes dashFadeUp {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatParticle {
            0%, 100% { transform: translateY(0px) scale(1); opacity: 0.45; }
            50% { transform: translateY(-9px) scale(1.16); opacity: 0.95; }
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
            border-radius: 14px;
            border: 2px solid #7DD3FC;
            background:
                radial-gradient(circle 260px at 78% 48%, rgba(250, 204, 21, 0.34) 0%, rgba(245, 158, 11, 0.16) 28%, rgba(14, 165, 233, 0.28) 56%, transparent 82%),
                linear-gradient(135deg, #052D78 0%, #0D62DE 50%, #05317B 100%);
            padding: 20px 22px;
            color: #FFFFFF;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            min-height: 222px;
            box-shadow:
                0 0 32px rgba(56, 189, 248, 0.62),
                0 16px 34px rgba(2, 18, 56, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.68);
            transition: box-shadow 0.4s ease, border-color 0.4s ease, background 0.45s ease;
        }
        .erp-dash-shell.lights-off .dash-welcome-banner {
            background:
                radial-gradient(circle 220px at 78% 48%, rgba(14, 92, 204, 0.22) 0%, transparent 74%),
                linear-gradient(145deg, #031B4E 0%, #021238 58%, #010922 100%);
            border-color: #229BFF;
            box-shadow:
                0 0 26px rgba(0, 142, 245, 0.34),
                0 18px 40px rgba(0, 4, 18, 0.80),
                inset 0 0 24px rgba(14, 114, 232, 0.20);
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
            background: radial-gradient(circle, #FFFFFF 0%, #7DD3FC 100%);
            box-shadow: 0 0 10px rgba(186, 230, 253, 0.9);
            pointer-events: none;
            z-index: 1;
            animation: floatParticle 4.2s ease-in-out infinite;
        }
        .erp-dash-shell.lights-off .dash-particle {
            opacity: 0.20 !important;
        }
        .dash-welcome-left {
            position: relative;
            z-index: 4;
            flex: 1 1 260px;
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
            background: radial-gradient(circle at 35% 35%, rgba(254, 240, 138, 0.38) 0%, rgba(255, 255, 255, 0.14) 100%);
            border: 1.5px solid rgba(253, 224, 71, 0.72);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #FDE047;
            box-shadow: 0 0 18px rgba(250, 204, 21, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.45);
            flex-shrink: 0;
            transition: all 0.35s ease;
        }
        .erp-dash-shell.lights-off .dash-greeting-icon-box {
            background: rgba(30, 58, 138, 0.48);
            border-color: rgba(125, 211, 252, 0.55);
            color: #BAE6FD;
            box-shadow: 0 0 14px rgba(56, 189, 248, 0.28);
        }
        .dash-greeting-text {
            font-size: 28px;
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: -0.02em;
            color: #FDE047;
            text-shadow: 0 2px 14px rgba(250, 204, 21, 0.45), 0 2px 4px rgba(0, 12, 42, 0.45);
            margin: 0;
            transition: color 0.35s ease, text-shadow 0.35s ease;
        }
        .erp-dash-shell.lights-off .dash-greeting-text {
            color: #E0F2FE;
            text-shadow: 0 2px 12px rgba(56, 189, 248, 0.45);
        }
        .dash-welcome-sub {
            font-size: 14.5px;
            font-weight: 600;
            color: #E0F2FE;
            margin: 0;
            line-height: 1.4;
            text-shadow: 0 1px 3px rgba(0, 12, 42, 0.45);
        }
        .dash-company-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            border-radius: 10px;
            background: linear-gradient(180deg, #FFFFFF 0%, #DFF1FF 100%);
            border: 1.5px solid #BAE6FD;
            color: #072A6E;
            font-size: 13.5px;
            font-weight: 800;
            text-decoration: none;
            width: fit-content;
            box-shadow: 0 6px 18px rgba(2, 16, 52, 0.30), 0 0 14px rgba(125, 211, 252, 0.55), inset 0 1px 0 #FFFFFF;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .dash-company-btn:hover {
            transform: translateY(-2px);
            background: #FFFFFF;
            box-shadow: 0 0 22px rgba(186, 230, 253, 0.90), 0 10px 24px rgba(2, 16, 52, 0.34);
        }
        .dash-company-btn-ico {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: linear-gradient(180deg, #1E88E5 0%, #0052B4 100%);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        /* Light On/Off Switch inside Welcome Banner */
        .dash-light-toggle-wrap {
            position: absolute;
            top: 13px;
            right: 15px;
            z-index: 8;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px 4px 12px;
            border-radius: 10px;
            background: rgba(5, 22, 62, 0.72);
            border: 1.5px solid rgba(125, 211, 252, 0.72);
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.36);
            backdrop-filter: blur(4px);
            cursor: pointer;
            font-size: 11.5px;
            font-weight: 800;
            color: #FFFFFF;
        }
        .dash-toggle-track {
            width: 34px;
            height: 19px;
            border-radius: 999px;
            background: #22C55E;
            position: relative;
            transition: background 0.25s ease;
            box-shadow: 0 0 8px rgba(34, 197, 94, 0.75);
        }
        .dash-toggle-track.is-off {
            background: #475569;
            box-shadow: none;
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

        /* Right Welcome Stage: 3D Desk Lamp SVG + Glowing Orbit Tiles */
        .dash-welcome-stage {
            position: relative;
            z-index: 3;
            width: 248px;
            height: 176px;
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
        .dash-lamp-backdrop-orb {
            position: absolute;
            top: 24px;
            left: 50%;
            transform: translateX(-50%);
            width: 154px;
            height: 154px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.42) 0%, rgba(14, 118, 255, 0.35) 55%, rgba(5, 36, 108, 0.08) 100%);
            border: 1.5px solid rgba(110, 210, 255, 0.56);
            box-shadow: 0 0 38px rgba(14, 175, 255, 0.48), inset 0 0 24px rgba(125, 211, 252, 0.30);
            transition: all 0.4s ease;
        }
        .erp-dash-shell.lights-off .dash-lamp-backdrop-orb {
            background: radial-gradient(circle, rgba(14, 65, 148, 0.22) 0%, rgba(4, 24, 68, 0.14) 70%, transparent 100%);
            border-color: rgba(56, 189, 248, 0.22);
            box-shadow: 0 0 18px rgba(13, 71, 161, 0.22);
        }
        .dash-float-badge {
            position: absolute;
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(145deg, rgba(37, 138, 245, 0.92) 0%, rgba(6, 40, 112, 0.96) 100%);
            border: 1.5px solid rgba(125, 211, 252, 0.92);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 0 16px rgba(0, 184, 255, 0.58), 0 6px 12px rgba(0, 10, 32, 0.45), inset 0 1.5px 0 rgba(255, 255, 255, 0.55);
            animation: floatIconBob 3.6s ease-in-out infinite;
            transition: all 0.35s ease;
        }
        .erp-dash-shell.lights-off .dash-float-badge {
            background: rgba(8, 34, 88, 0.85);
            border-color: rgba(56, 189, 248, 0.32);
            box-shadow: 0 0 8px rgba(14, 165, 233, 0.22);
            color: #7DD3FC;
        }
        .erp-dash-shell.lights-off #dLampWarmCone,
        .erp-dash-shell.lights-off #dLampBasePool,
        .erp-dash-shell.lights-off #dLampBulbGlow,
        .erp-dash-shell.lights-off #dLampHoodGlow,
        .erp-dash-shell.lights-off #dLampInnerOn {
            opacity: 0 !important;
        }
        .erp-dash-shell.lights-off #dLampBulbOn { opacity: 0; }
        .erp-dash-shell #dLampBulbOff { opacity: 0; transition: opacity 0.35s ease; }
        .erp-dash-shell.lights-off #dLampBulbOff { opacity: 1; }
        .erp-dash-shell #dLampPullCord { transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .erp-dash-shell #dLampPullCord.is-pulled { transform: translateY(10px); }

        /* SECTION 02: Quick Access Glossy 3D Tiles */
        .dash-quick-grid {
            padding: 15px 16px;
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
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 4px 10px;
            border-radius: 13px;
            background: linear-gradient(180deg, #FFFFFF 0%, #E7F2FF 100%);
            border: 1.5px solid #93C5FD;
            border-bottom: 3.5px solid #3B82F6;
            text-decoration: none;
            color: #072A6E;
            font-size: 11.4px;
            letter-spacing: -0.015em;
            font-weight: 800;
            text-align: center;
            box-shadow: 0 5px 14px rgba(8, 102, 217, 0.14), inset 0 1.5px 0 #FFFFFF;
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
            min-height: 100px;
        }
        .dash-qa-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 8%;
            right: 8%;
            height: 40%;
            border-radius: 0 0 50% 50%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
        }
        .dash-qa-btn:hover {
            transform: translateY(-3px);
            border-color: #0EA5E9;
            background: linear-gradient(180deg, #FFFFFF 0%, #D8ECFF 100%);
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.45), 0 8px 18px rgba(8, 102, 217, 0.20);
        }
        .dash-qa-btn:active {
            transform: translateY(1px);
            border-bottom-width: 2px;
        }
        .erp-dash-shell.lights-off .dash-qa-btn {
            background: linear-gradient(180deg, rgba(16, 62, 152, 0.82) 0%, rgba(6, 30, 86, 0.94) 100%);
            border: 1.5px solid rgba(56, 189, 248, 0.55);
            border-bottom: 3px solid rgba(14, 165, 233, 0.78);
            color: #F0F7FF;
            box-shadow: 0 4px 14px rgba(0, 8, 28, 0.55);
        }
        .erp-dash-shell.lights-off .dash-qa-btn::before {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 100%);
        }
        .erp-dash-shell.lights-off .dash-qa-btn:hover {
            border-color: #7DD3FC;
            box-shadow: 0 0 16px rgba(56, 189, 248, 0.42);
        }
        .dash-qa-ico {
            position: relative;
            z-index: 1;
            width: 56px;
            height: 54px;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: visible;
        }
        .dash-qa-ico svg {
            position: relative;
            z-index: 2;
            width: 50px;
            height: 50px;
            filter: drop-shadow(0 5px 7px rgba(7, 36, 94, 0.28));
        }
        .dash-qa-btn:hover .dash-qa-ico {
            transform: translateY(-3px) scale(1.10);
        }
        .dash-qa-title {
            position: relative;
            z-index: 1;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        /* SECTION 03: To-Do List 4 Mini KPI Cards (No Overflow / Non-Overlapping Fit) */
        .dash-todo-kpis {
            padding: 12px 12px 10px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 7px;
        }
        @media (max-width: 680px) {
            .dash-todo-kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .dash-mini-kpi {
            background: #FFFFFF;
            border: 1.5px solid #C9E1FF;
            border-radius: 13px;
            padding: 8px 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 0;
            box-shadow: 0 4px 12px rgba(15, 41, 74, 0.08), inset 0 1px 0 #FFFFFF;
            transition: transform 0.22s ease, box-shadow 0.25s ease;
        }
        .dash-mini-kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(8, 102, 217, 0.16);
        }
        .dash-mini-kpi.is-blue { background: linear-gradient(180deg, #FFFFFF 0%, #E7F2FF 100%); border-color: #7DD3FC; }
        .dash-mini-kpi.is-green { background: linear-gradient(180deg, #FFFFFF 0%, #E8FDF0 100%); border-color: #6EE7B7; }
        .dash-mini-kpi.is-amber { background: linear-gradient(180deg, #FFFFFF 0%, #FEF5D8 100%); border-color: #FCD34D; }
        .dash-mini-kpi.is-red { background: linear-gradient(180deg, #FFFFFF 0%, #FFEBEB 100%); border-color: #FCA5A5; }
        .erp-dash-shell.lights-off .dash-mini-kpi.is-blue { background: rgba(14, 65, 148, 0.45); border-color: rgba(56, 189, 248, 0.55); }
        .erp-dash-shell.lights-off .dash-mini-kpi.is-green { background: rgba(6, 78, 59, 0.45); border-color: rgba(52, 211, 153, 0.50); }
        .erp-dash-shell.lights-off .dash-mini-kpi.is-amber { background: rgba(120, 53, 15, 0.45); border-color: rgba(251, 191, 36, 0.50); }
        .erp-dash-shell.lights-off .dash-mini-kpi.is-red { background: rgba(127, 29, 29, 0.45); border-color: rgba(248, 113, 113, 0.50); }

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
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-bottom: 3px solid rgba(0, 0, 0, 0.22);
            box-shadow: 0 5px 12px rgba(15, 23, 42, 0.24), inset 0 1.5px 0 rgba(255, 255, 255, 0.58);
        }
        .dash-mini-meta {
            min-width: 0;
            flex: 0 1 auto;
            text-align: center;
        }
        .dash-mini-lbl {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #334155;
            line-height: 1.15;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dash-mini-val {
            font-size: 19px;
            font-weight: 900;
            line-height: 1.1;
            margin-top: 2px;
        }
        .erp-dash-shell.lights-off .dash-mini-lbl { color: #CBD5E1; }
        .erp-dash-shell.lights-off .dash-mini-val { color: #FFFFFF !important; }

        /* Clean Non-Overlapping Tables inside Sections 03, 05 & 06 */
        .dash-table-pad {
            padding: 0 14px 14px;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }
        .dash-table-box {
            border: 1.5px solid #93C5FD;
            border-radius: 12px;
            overflow-x: auto;
            background: #FFFFFF;
            flex: 1 1 auto;
            box-shadow: 0 3px 10px rgba(8, 102, 217, 0.08);
        }
        .dash-table-box::-webkit-scrollbar { height: 6px; width: 6px; }
        .dash-table-box::-webkit-scrollbar-thumb { background: rgba(14, 165, 233, 0.45); border-radius: 999px; }
        .dash-table-box::-webkit-scrollbar-track { background: transparent; }
        .dash-table-advance thead th { font-size: 11px; padding: 8px 5px; }
        .dash-table-advance tbody td { font-size: 11.5px; padding: 7.5px 5px; }
        .erp-dash-shell.lights-off .dash-table-box {
            background: rgba(5, 24, 68, 0.90);
            border-color: rgba(56, 189, 248, 0.45);
        }
        .dash-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }
        .dash-table thead th {
            background: linear-gradient(180deg, #1E7BE5 0%, #0858C8 100%);
            color: #FFFFFF;
            font-size: 11.5px;
            font-weight: 700;
            padding: 8.5px 7px;
            border-bottom: 1.5px solid #0284C7;
            border-right: 1px solid rgba(255, 255, 255, 0.20);
            text-align: center;
            white-space: nowrap;
            line-height: 1.25;
        }
        .dash-table thead th:last-child {
            border-right: 0;
        }
        .erp-dash-shell.lights-off .dash-table thead th {
            background: linear-gradient(180deg, rgba(16, 76, 174, 0.95) 0%, rgba(8, 42, 112, 0.98) 100%);
            border-bottom-color: rgba(56, 189, 248, 0.42);
        }
        .dash-table tbody td {
            padding: 8px 7px;
            font-size: 12px;
            font-weight: 600;
            color: #1E293B;
            border-bottom: 1px solid #E5EEF9;
            border-right: 1px solid #EDF3FC;
            text-align: center;
            white-space: nowrap;
            transition: background 0.16s ease;
        }
        .dash-table tbody td.dash-td-trunc {
            max-width: 155px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .dash-table tbody td:last-child {
            border-right: 0;
        }
        .dash-table tbody tr:last-child td {
            border-bottom: 0;
        }
        .dash-table tbody tr:hover td {
            background: #EFF6FF;
        }
        .erp-dash-shell.lights-off .dash-table tbody td {
            background-color: transparent !important;
            color: #E2EEFF !important;
            border-bottom-color: rgba(56, 189, 248, 0.16) !important;
            border-right-color: rgba(56, 189, 248, 0.14) !important;
        }
        .erp-dash-shell.lights-off .dash-table tbody tr:hover td {
            background-color: rgba(14, 165, 233, 0.16) !important;
        }
        .erp-dash-shell.lights-off .dash-table tbody td a {
            color: #7DD3FC !important;
        }
        .dash-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2.5px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* SECTION 04: 3D Budget Utilization Overview */
        .dash-budget-body {
            padding: 18px 20px 20px;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }
        .dash-budget-top {
            display: grid;
            grid-template-columns: 204px minmax(0, 1fr);
            gap: 20px;
            align-items: center;
            flex: 1 1 auto;
        }
        @media (max-width: 600px) {
            .dash-budget-top {
                grid-template-columns: minmax(0, 1fr);
                justify-items: center;
            }
        }
        .dash-donut-box {
            position: relative;
            width: 196px;
            height: 196px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle, rgba(224, 242, 254, 0.65) 0%, rgba(255, 255, 255, 0) 72%);
            box-shadow: inset 0 0 22px rgba(56, 189, 248, 0.22);
        }
        .dash-donut-center {
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 999px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EEF6FF 100%);
            border: 2px solid #BFDBFE;
            box-shadow: 0 5px 14px rgba(8, 102, 217, 0.14), inset 0 1px 0 #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .erp-dash-shell.lights-off .dash-donut-center {
            background: linear-gradient(180deg, #072259 0%, #04153D 100%);
            border-color: rgba(56, 189, 248, 0.48);
        }
        .erp-dash-shell.lights-off .dash-donut-pct { color: #FFFFFF !important; }
        .erp-dash-shell.lights-off .dash-donut-sub { color: #93C5FD !important; }

        .dash-budget-cards {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 16px;
        }
        .dash-budget-stat {
            background: linear-gradient(180deg, #FFFFFF 0%, #EDF5FF 100%);
            border: 1.5px solid #93C5FD;
            border-radius: 14px;
            padding: 18px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 6px 16px rgba(8, 102, 217, 0.11), inset 0 1px 0 #FFFFFF;
        }
        .dash-progress-row {
            background: linear-gradient(180deg, #FFFFFF 0%, #EAF3FE 100%);
            border: 1.5px solid #93C5FD;
            border-radius: 14px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(8, 102, 217, 0.08);
        }
        .erp-dash-shell.lights-off .dash-budget-stat,
        .erp-dash-shell.lights-off .dash-progress-row {
            background: rgba(10, 42, 108, 0.72);
            border-color: rgba(56, 189, 248, 0.42);
            box-shadow: 0 4px 14px rgba(0, 6, 22, 0.45);
        }
        .erp-dash-shell.lights-off .dash-budget-lbl,
        .erp-dash-shell.lights-off .dash-budget-val,
        .erp-dash-shell.lights-off .dash-progress-lbl {
            color: #F0F7FF !important;
        }
        .dash-progress-track {
            flex: 1 1 auto;
            height: 14px;
            background: #DCEBFA;
            border: 1px solid #93C5FD;
            border-radius: 999px;
            overflow: hidden;
            box-shadow: inset 0 2px 4px rgba(15, 41, 74, 0.12);
        }
        .erp-dash-shell.lights-off .dash-progress-track {
            background: rgba(4, 18, 52, 0.90);
            border-color: rgba(56, 189, 248, 0.35);
        }
        .dash-progress-fill {
            position: relative;
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #16A34A 0%, #22C55E 65%, #F59E0B 100%);
            box-shadow: 0 0 12px rgba(34, 197, 94, 0.60);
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
        .qa-vis-switch {
            position: relative;
            width: 38px;
            height: 22px;
            padding: 0;
            border: 0;
            border-radius: 999px;
            cursor: pointer;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            transition: background-color 0.2s ease;
        }
        .qa-vis-knob {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.26);
            pointer-events: none;
            transition: left 0.2s ease;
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
        $isDaytimePkt = $hour >= 6 && $hour < 18;
    @endphp

    <div id="erpDashShell"
         class="erp-dash-shell"
         :class="{ 'lights-on': lightOn, 'lights-off': !lightOn }"
         x-data="erpDashboardApp({
            initialGreeting: '{{ $serverGreeting }}',
            initialLightOn: {{ $isDaytimePkt ? 'true' : 'false' }},
            buttons: {{ Js::from($quickAccessButtons->values()) }},
            catalog: {{ Js::from($quickAccessCatalog) }},
            routeUrls: {{ Js::from(collect($quickAccessCatalog)->mapWithKeys(fn($i) => [$i['route_name'] => \Illuminate\Support\Facades\Route::has($i['route_name']) ? route($i['route_name']) : url('/dashboard')])) }},
            saveUrl: '{{ route('dashboard.quick-access.save') }}',
            resetUrl: '{{ route('dashboard.quick-access.reset') }}',
            csrfToken: '{{ csrf_token() }}'
         })">
        <script>
            (function() {
                try {
                    var shell = document.getElementById('erpDashShell');
                    if (!shell) return;
                    var now = new Date();
                    var parts = new Intl.DateTimeFormat('en-CA', {
                        timeZone: 'Asia/Karachi',
                        year: 'numeric',
                        month: '2-digit',
                        day: '2-digit',
                        hour: '2-digit',
                        hourCycle: 'h23'
                    }).formatToParts(now).reduce(function(acc, p) { acc[p.type] = p.value; return acc; }, {});
                    var hr = parseInt(parts.hour || '12', 10) % 24;
                    var phase = (hr >= 6 && hr < 18) ? 'day' : 'night';
                    var dKey = parts.year + '-' + parts.month + '-' + parts.day;
                    if (hr < 6) {
                        dKey = new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Karachi', year: 'numeric', month: '2-digit', day: '2-digit' }).format(new Date(now.getTime() - 86400000));
                    }
                    var cycleKey = dKey + '_' + phase;
                    var savedCycle = localStorage.getItem('erp_dashboard_lights_cycle');
                    var savedOverride = localStorage.getItem('erp_dashboard_lights');
                    var on = (savedCycle === cycleKey && (savedOverride === '1' || savedOverride === '0')) ? (savedOverride === '1') : (phase === 'day');
                    shell.classList.toggle('lights-on', on);
                    shell.classList.toggle('lights-off', !on);
                    document.body.classList.toggle('dash-night-shell', !on);
                } catch (e) {}
            })();
        </script>
        <svg width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden;" aria-hidden="true">
            <defs>
                <linearGradient id="qa3dWhite" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#FFFFFF"/>
                    <stop offset="65%" stop-color="#E0F2FE"/>
                    <stop offset="100%" stop-color="#93C5FD"/>
                </linearGradient>
                <linearGradient id="qa3dPaper" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#FFFFFF"/>
                    <stop offset="70%" stop-color="#F1F5F9"/>
                    <stop offset="100%" stop-color="#CBD5E1"/>
                </linearGradient>
                <linearGradient id="qa3dSide" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#60A5FA"/>
                    <stop offset="100%" stop-color="#1E40AF"/>
                </linearGradient>
                <linearGradient id="qa3dBlue" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#38BDF8"/>
                    <stop offset="50%" stop-color="#0284C7"/>
                    <stop offset="100%" stop-color="#1D4ED8"/>
                </linearGradient>
                <linearGradient id="qa3dBlueDark" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#2563EB"/>
                    <stop offset="100%" stop-color="#0B2863"/>
                </linearGradient>
                <linearGradient id="qa3dPurple" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#A78BFA"/>
                    <stop offset="55%" stop-color="#7C3AED"/>
                    <stop offset="100%" stop-color="#4C1D95"/>
                </linearGradient>
                <linearGradient id="qa3dGold" x1="10%" y1="0%" x2="90%" y2="100%">
                    <stop offset="0%" stop-color="#FEF08A"/>
                    <stop offset="45%" stop-color="#F59E0B"/>
                    <stop offset="100%" stop-color="#B45309"/>
                </linearGradient>
                <linearGradient id="qa3dMint" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#86EFAC"/>
                    <stop offset="45%" stop-color="#22C55E"/>
                    <stop offset="100%" stop-color="#15803D"/>
                </linearGradient>
                <linearGradient id="qa3dSky" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#7DD3FC"/>
                    <stop offset="50%" stop-color="#0EA5E9"/>
                    <stop offset="100%" stop-color="#0369A1"/>
                </linearGradient>
                <linearGradient id="qa3dCoral" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#FDA4AF"/>
                    <stop offset="50%" stop-color="#F43F5E"/>
                    <stop offset="100%" stop-color="#9F1239"/>
                </linearGradient>
            </defs>
        </svg>
        <div class="dash-ambient-canvas" aria-hidden="true"></div>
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

                    <!-- Right: 3D Articulated Desk Lamp (Synced with Login Page) & Orbit Nodes -->
                    <div class="dash-welcome-stage" aria-hidden="true">
                        <div class="dash-lamp-backdrop-orb"></div>

                        <!-- Floating Neon 3D Orbit Icons -->
                        <span class="dash-float-badge" style="top:14px;left:16px;animation-delay:0s;"><i class="fa-solid fa-cart-shopping"></i></span>
                        <span class="dash-float-badge" style="top:64px;left:2px;animation-delay:0.5s;"><i class="fa-solid fa-cubes"></i></span>
                        <span class="dash-float-badge" style="bottom:14px;left:18px;animation-delay:1.1s;"><i class="fa-solid fa-chart-line"></i></span>
                        <span class="dash-float-badge" style="top:14px;right:18px;animation-delay:0.3s;"><i class="fa-solid fa-gear"></i></span>
                        <span class="dash-float-badge" style="top:64px;right:2px;animation-delay:0.9s;"><i class="fa-solid fa-users"></i></span>
                        <span class="dash-float-badge" style="bottom:14px;right:18px;animation-delay:1.4s;"><i class="fa-solid fa-coins"></i></span>

                        <!-- Detailed 3D Desk Lamp SVG (Click Lamp or Pull Cord to Switch Day Glow / Login Night) -->
                        <svg viewBox="0 0 220 230" width="166" height="172" fill="none" style="position:relative;z-index:3;cursor:pointer;overflow:visible;" @click="toggleLight()">
                            <defs>
                                <radialGradient id="dWarmCone" cx="52%" cy="10%" r="80%">
                                    <stop offset="0%" stop-color="#FFF8D6" stop-opacity="0.96"/>
                                    <stop offset="32%" stop-color="#FFB638" stop-opacity="0.72"/>
                                    <stop offset="68%" stop-color="#EA760D" stop-opacity="0.28"/>
                                    <stop offset="100%" stop-color="#C2410C" stop-opacity="0"/>
                                </radialGradient>
                                <radialGradient id="dBasePool" cx="50%" cy="50%" r="58%">
                                    <stop offset="0%" stop-color="#FFDFA0" stop-opacity="0.95"/>
                                    <stop offset="42%" stop-color="#FB923C" stop-opacity="0.70"/>
                                    <stop offset="100%" stop-color="#EA580C" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="dDomeGrad" x1="25%" y1="5%" x2="80%" y2="95%">
                                    <stop offset="0%" stop-color="#4E678F"/>
                                    <stop offset="35%" stop-color="#1D2F4D"/>
                                    <stop offset="100%" stop-color="#050C1C"/>
                                </linearGradient>
                                <radialGradient id="dInnerOn" cx="50%" cy="32%" r="64%">
                                    <stop offset="0%" stop-color="#FFFFFF"/>
                                    <stop offset="28%" stop-color="#FFE18C"/>
                                    <stop offset="65%" stop-color="#FF991A"/>
                                    <stop offset="100%" stop-color="#9A3412"/>
                                </radialGradient>
                                <radialGradient id="dBulbOnGrad" cx="50%" cy="50%" r="55%">
                                    <stop offset="0%" stop-color="#FFFFFF"/>
                                    <stop offset="42%" stop-color="#FFF4C4" stop-opacity="0.96"/>
                                    <stop offset="72%" stop-color="#FFB238" stop-opacity="0.75"/>
                                    <stop offset="100%" stop-color="#F97316" stop-opacity="0"/>
                                </radialGradient>
                                <linearGradient id="dOrangeJoint" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#FFC15E"/>
                                    <stop offset="50%" stop-color="#FF7B00"/>
                                    <stop offset="100%" stop-color="#B43C00"/>
                                </linearGradient>
                                <filter id="dNeonBase" x="-30%" y="-40%" width="160%" height="180%">
                                    <feGaussianBlur stdDeviation="3" result="b"/>
                                    <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                                </filter>
                            </defs>
                            <!-- Glowing Plinth Base -->
                            <ellipse cx="110" cy="204" rx="74" ry="15" fill="#02102D" stroke="#0EA5E9" stroke-width="2" filter="url(#dNeonBase)"/>
                            <ellipse cx="110" cy="200" rx="68" ry="12.5" fill="#081C4A" stroke="#7DD3FC" stroke-width="1.5"/>
                            <ellipse cx="110" cy="191" rx="38" ry="7.5" fill="#0E2C66" stroke="#38BDF8" stroke-width="1.2"/>
                            <ellipse id="dLampBasePool" cx="116" cy="192" rx="34" ry="8" fill="url(#dBasePool)"/>

                            <!-- Warm Radiance Cone (Light ON Only) -->
                            <ellipse id="dLampHoodGlow" cx="116" cy="105" rx="68" ry="52" fill="#FF9F1C" opacity="0.28"/>
                            <path id="dLampWarmCone" d="M80 96 L156 96 L165 196 L72 196 Z" fill="url(#dWarmCone)"/>

                            <!-- Articulated Arms + Orange Joints -->
                            <line x1="98" y1="184" x2="62" y2="132" stroke="#020612" stroke-width="11" stroke-linecap="round"/>
                            <line x1="98" y1="184" x2="62" y2="132" stroke="#607BA8" stroke-width="7" stroke-linecap="round"/>
                            <circle cx="98" cy="184" r="10.5" fill="#050B18" stroke="url(#dOrangeJoint)" stroke-width="3.6"/>
                            <line x1="62" y1="132" x2="108" y2="52" stroke="#020612" stroke-width="9.5" stroke-linecap="round"/>
                            <line x1="62" y1="132" x2="108" y2="52" stroke="#7592C2" stroke-width="6" stroke-linecap="round"/>
                            <circle cx="62" cy="132" r="9" fill="#050B18" stroke="url(#dOrangeJoint)" stroke-width="3.2"/>

                            <!-- Dome Shade -->
                            <ellipse cx="110" cy="49" rx="6" ry="3.2" fill="url(#dOrangeJoint)"/>
                            <path d="M70 95 C70 43, 150 41, 158 93 Z" fill="url(#dDomeGrad)" stroke="#4A6B9B" stroke-width="1.4"/>
                            <ellipse cx="114" cy="94" rx="44" ry="16" fill="#0D182D" stroke="#F97316" stroke-width="2"/>
                            <ellipse id="dLampInnerOn" cx="114" cy="94" rx="42" ry="14.5" fill="url(#dInnerOn)"/>

                            <!-- Glowing vs Off Bulb -->
                            <circle id="dLampBulbGlow" cx="118" cy="95" r="28" fill="url(#dBulbOnGrad)"/>
                            <g id="dLampBulbOn">
                                <circle cx="118" cy="94" r="11.5" fill="#FFFFFF" filter="drop-shadow(0 0 10px #FBBF24)"/>
                            </g>
                            <g id="dLampBulbOff">
                                <circle cx="118" cy="94" r="11" fill="#94A3B8" stroke="#64748B" stroke-width="1"/>
                                <ellipse cx="114" cy="90" rx="3.5" ry="2.2" fill="#FFFFFF" opacity="0.72"/>
                            </g>

                            <!-- Hanging Pull Cord -->
                            <g id="dLampPullCord" :class="{ 'is-pulled': cordPulled }">
                                <line x1="122" y1="104" x2="122" y2="152" stroke="#FEF3C7" stroke-width="2"/>
                                <circle cx="122" cy="157" r="5.5" fill="none" stroke="#FF7B00" stroke-width="2.6"/>
                            </g>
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
                                <span class="dash-qa-ico" x-html="qa3dSvg(btn, 50)"></span>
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
                            <span class="dash-mini-ico" style="background:linear-gradient(180deg,#1E88E5 0%,#0866D9 100%);"><i class="fa-solid fa-clipboard-list"></i></span>
                            <div class="dash-mini-meta">
                                <div class="dash-mini-lbl" title="Total Tasks">Total Tasks</div>
                                <div class="dash-mini-val text-[#0B2863]" data-dash-count="{{ $todosStats['total'] }}">
                                    {{ str_pad((string) $todosStats['total'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>

                        <div class="dash-mini-kpi is-green">
                            <span class="dash-mini-ico" style="background:linear-gradient(180deg,#22C55E 0%,#15803D 100%);"><i class="fa-solid fa-check"></i></span>
                            <div class="dash-mini-meta">
                                <div class="dash-mini-lbl" title="Completed">Completed</div>
                                <div class="dash-mini-val text-[#15803D]" data-dash-count="{{ $todosStats['completed'] }}">
                                    {{ str_pad((string) $todosStats['completed'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>

                        <div class="dash-mini-kpi is-amber">
                            <span class="dash-mini-ico" style="background:linear-gradient(180deg,#FBBF24 0%,#D97706 100%);"><i class="fa-solid fa-hourglass-half"></i></span>
                            <div class="dash-mini-meta">
                                <div class="dash-mini-lbl" title="In Progress">In Progress</div>
                                <div class="dash-mini-val text-[#B45309]" data-dash-count="{{ $todosStats['in_progress'] }}">
                                    {{ str_pad((string) $todosStats['in_progress'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>

                        <div class="dash-mini-kpi is-red">
                            <span class="dash-mini-ico" style="background:linear-gradient(180deg,#EF4444 0%,#DC2626 100%);"><i class="fa-solid fa-calendar-xmark"></i></span>
                            <div class="dash-mini-meta">
                                <div class="dash-mini-lbl" title="Overdue">Overdue</div>
                                <div class="dash-mini-val text-[#DC2626]" data-dash-count="{{ $todosStats['overdue'] }}">
                                    {{ str_pad((string) $todosStats['overdue'], 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5-Row Strictly Single-Line To-Do Table -->
                    <div class="dash-table-pad">
                        <div class="dash-table-box">
                            <table class="dash-table dash-table-advance">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th style="text-align:left;padding-left:10px;">Task / Activity</th>
                                        <th>Priority</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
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
                                            <td class="dash-td-trunc" style="text-align:left;padding-left:10px;font-weight:700;color:#0B2863;max-width:190px;" title="{{ $todo->title }}">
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
                                <svg width="196" height="196" viewBox="0 0 156 156" style="transform: rotate(-90deg);filter:drop-shadow(0 6px 16px rgba(14,165,233,0.32));">
                                    <defs>
                                        <linearGradient id="budgetRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#16A34A"/>
                                            <stop offset="55%" stop-color="#22C55E"/>
                                            <stop offset="100%" stop-color="#FACC15"/>
                                        </linearGradient>
                                        <linearGradient id="budgetTrackGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#CFE2F7"/>
                                            <stop offset="50%" stop-color="#E7F1FD"/>
                                            <stop offset="100%" stop-color="#BDD7F5"/>
                                        </linearGradient>
                                    </defs>
                                    <circle cx="78" cy="78" r="56" fill="none" stroke="url(#budgetTrackGrad)" stroke-width="25"/>
                                    <circle cx="78" cy="78" r="56" fill="none"
                                            stroke="url(#budgetRingGrad)"
                                            stroke-width="25"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ number_format($circ, 2, '.', '') }}"
                                            stroke-dashoffset="{{ number_format($circ - $dashLen, 2, '.', '') }}"/>
                                </svg>
                                <div class="dash-donut-center">
                                    <div class="dash-donut-pct" style="font-size:25px;font-weight:900;color:#0B2863;line-height:1.1;">{{ number_format($budgetSummary['utilization_pct'], 2) }}%</div>
                                    <div class="dash-donut-sub" style="font-size:12.5px;font-weight:800;color:#475569;margin-top:3px;">Utilization</div>
                                </div>
                            </div>

                            <!-- Utilized & Remaining Budget Cards -->
                            <div class="dash-budget-cards">
                                <div class="dash-budget-stat">
                                    <span class="dash-mini-ico" style="background:linear-gradient(180deg,#22C55E 0%,#15803D 100%);width:48px;height:48px;font-size:20px;border-radius:12px;"><i class="fa-solid fa-money-bill-trend-up"></i></span>
                                    <div class="min-w-0 flex-1">
                                        <div class="dash-budget-lbl" style="font-size:13.5px;font-weight:800;color:#334155;">Utilized Amount</div>
                                        <div class="dash-budget-val" style="font-size:23px;font-weight:900;color:#0B2863;margin-top:3px;">PKR {{ number_format($budgetSummary['utilized'], 0) }}</div>
                                    </div>
                                </div>

                                <div class="dash-budget-stat">
                                    <span class="dash-mini-ico" style="background:linear-gradient(180deg,#FBBF24 0%,#EA580C 100%);width:48px;height:48px;font-size:20px;border-radius:12px;"><i class="fa-solid fa-piggy-bank"></i></span>
                                    <div class="min-w-0 flex-1">
                                        <div class="dash-budget-lbl" style="font-size:13.5px;font-weight:800;color:#334155;">Remaining Budget</div>
                                        <div class="dash-budget-val" style="font-size:23px;font-weight:900;color:#DC2626;margin-top:3px;">PKR {{ number_format($budgetSummary['remaining'], 0) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Budget vs Utilization Progress Bar -->
                        <div class="dash-progress-row">
                            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                                <span style="width:32px;height:32px;border-radius:9px;background:linear-gradient(180deg,#38BDF8 0%,#0866D9 100%);color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-size:15px;box-shadow:0 3px 8px rgba(8,102,217,0.3);">
                                    <i class="fa-solid fa-bullseye"></i>
                                </span>
                                <span class="dash-progress-lbl" style="font-size:13.5px;font-weight:800;color:#0B2863;line-height:1.2;">
                                    Budget Vs Utilization (Overall)
                                </span>
                            </div>

                            <div class="dash-progress-track">
                                <div class="dash-progress-fill" style="width: {{ min(100, $budgetSummary['utilization_pct']) }}%;"></div>
                            </div>

                            <strong class="dash-progress-lbl" style="font-size:18px;font-weight:900;color:#0B2863;flex-shrink:0;">{{ number_format($budgetSummary['utilization_pct'], 2) }}%</strong>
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
                            <a href="{{ route('bills.ready-to-print') }}" class="dash-view-btn">
                                <span>View All</span>
                                <i class="fa-solid fa-caret-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="dash-table-pad" style="padding-top:14px;">
                        <div class="dash-table-box">
                            <table class="dash-table dash-table-advance">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Invoice No.</th>
                                        <th>Invoice Date</th>
                                        <th style="text-align:left;padding-left:10px;">Department / Customer</th>
                                        <th>Bill Amount</th>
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
                                            <td class="dash-td-trunc" style="text-align:left;padding-left:10px;font-weight:700;color:#0B2863;" title="{{ $bill->department?->name ?? 'General' }}">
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
                            <table class="dash-table dash-table-advance">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Advance Date</th>
                                        <th style="text-align:left;padding-left:8px;">Department / Project</th>
                                        <th>Advance Amt</th>
                                        <th>Adjusted Amt</th>
                                        <th>Outstanding</th>
                                        <th>Status</th>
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
                                            <td class="dash-td-trunc" style="text-align:left;padding-left:8px;font-weight:700;color:#0B2863;max-width:130px;" title="{{ $adv->department_name }}">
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

                                    <span class="w-9 h-9 flex items-center justify-center shrink-0"
                                          x-html="qa3dSvg(item, 30)">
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
                                            class="qa-vis-switch"
                                            :style="'background:' + (item.is_visible ? '#16A34A' : '#94A3B8')"
                                            :title="item.is_visible ? 'Visible' : 'Hidden'">
                                        <span class="qa-vis-knob"
                                              :style="'left:' + (item.is_visible ? '19px' : '3px')"></span>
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
                                    <span class="w-11 h-11 flex items-center justify-center shrink-0"
                                          x-html="qa3dSvg(mod, 36)">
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
                lightOn: !!cfg.initialLightOn,
                cordPulled: false,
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
                    this.updateGreetingAndLightByPkt(true);
                    setInterval(() => this.updateGreetingAndLightByPkt(false), 60000);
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

                currentPktCycle() {
                    try {
                        const now = new Date();
                        const parts = new Intl.DateTimeFormat('en-CA', {
                            timeZone: 'Asia/Karachi',
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit',
                            hour: '2-digit',
                            hourCycle: 'h23'
                        }).formatToParts(now).reduce((acc, p) => {
                            acc[p.type] = p.value;
                            return acc;
                        }, {});
                        const hr = parseInt(parts.hour || '12', 10) % 24;
                        const phase = (hr >= 6 && hr < 18) ? 'day' : 'night';
                        let dateKey = `${parts.year}-${parts.month}-${parts.day}`;
                        if (hr < 6) {
                            const prevDay = new Date(now.getTime() - 24 * 60 * 60 * 1000);
                            dateKey = new Intl.DateTimeFormat('en-CA', {
                                timeZone: 'Asia/Karachi',
                                year: 'numeric',
                                month: '2-digit',
                                day: '2-digit'
                            }).format(prevDay);
                        }
                        return { hr, phase, cycleKey: `${dateKey}_${phase}` };
                    } catch (e) {
                        const d = new Date();
                        const hr = d.getHours();
                        const phase = (hr >= 6 && hr < 18) ? 'day' : 'night';
                        return { hr, phase, cycleKey: `${d.getFullYear()}-${d.getMonth() + 1}-${d.getDate()}_${phase}` };
                    }
                },

                syncBodyNightClass() {
                    document.body.classList.toggle('dash-night-shell', !this.lightOn);
                    if (this.$el) {
                        this.$el.classList.toggle('lights-on', !!this.lightOn);
                        this.$el.classList.toggle('lights-off', !this.lightOn);
                    }
                },

                updateGreetingAndLightByPkt(isInit) {
                    const { hr, phase, cycleKey } = this.currentPktCycle();

                    if (hr >= 5 && hr < 12) {
                        this.greeting = 'Good Morning';
                        this.greetingIcon = 'fa-sun';
                    } else if (hr >= 12 && hr < 17) {
                        this.greeting = 'Good Afternoon';
                        this.greetingIcon = 'fa-sun';
                    } else if (hr >= 17 && hr < 21) {
                        this.greeting = 'Good Evening';
                        this.greetingIcon = hr >= 18 ? 'fa-moon' : 'fa-cloud-sun';
                    } else {
                        this.greeting = 'Good Night';
                        this.greetingIcon = 'fa-moon';
                    }

                    const savedCycle = localStorage.getItem('erp_dashboard_lights_cycle');
                    const savedOverride = localStorage.getItem('erp_dashboard_lights');
                    if (savedCycle === cycleKey && (savedOverride === '1' || savedOverride === '0')) {
                        if (isInit) {
                            this.lightOn = (savedOverride === '1');
                        }
                    } else {
                        // Day/Night period changed or new cycle started: automatically switch ON in day & OFF at night
                        this.lightOn = (phase === 'day');
                        localStorage.setItem('erp_dashboard_lights_cycle', cycleKey);
                        localStorage.removeItem('erp_dashboard_lights');
                    }
                    this.syncBodyNightClass();
                },

                toggleLight() {
                    const { cycleKey } = this.currentPktCycle();
                    this.lightOn = !this.lightOn;
                    localStorage.setItem('erp_dashboard_lights_cycle', cycleKey);
                    localStorage.setItem('erp_dashboard_lights', this.lightOn ? '1' : '0');
                    this.cordPulled = true;
                    setTimeout(() => { this.cordPulled = false; }, 240);
                    this.syncBodyNightClass();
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

                qaPedestalStyle() {
                    return '';
                },

                qa3dSvg(btn, sz = 50) {
                    const ic = (btn && btn.icon_class) ? btn.icon_class : '';
                    const mk = (btn && btn.module_key) ? btn.module_key : '';
                    const wrap = (body) => `<svg width="${sz}" height="${sz}" viewBox="0 0 32 32" fill="none" aria-hidden="true">${body}</svg>`;

                    if (ic.includes('box-open') || mk === 'add_product') {
                        return wrap(`
                            <ellipse cx="16" cy="28" rx="9.5" ry="2.2" fill="#0B2863" opacity="0.16"/>
                            <polygon points="16,4 27,9.5 16,15 5,9.5" fill="url(#qa3dWhite)" stroke="#60A5FA" stroke-width="0.6"/>
                            <polygon points="5,9.5 16,15 16,27.5 5,22" fill="url(#qa3dSky)"/>
                            <polygon points="16,15 27,9.5 27,22 16,27.5" fill="url(#qa3dBlueDark)"/>
                            <polygon points="13,5.5 19,8.5 16,10 10,7" fill="url(#qa3dGold)"/>
                            <path d="M5 9.5l11 5.5 11-5.5M16 15v12.5" stroke="#BAE6FD" stroke-width="0.9" opacity="0.9"/>
                            <circle cx="24.2" cy="8.5" r="4.6" fill="url(#qa3dGold)" stroke="#ffffff" stroke-width="1.1"/>
                            <path d="M24.2 6.4v4.2M22.1 8.5h4.2" stroke="#78350F" stroke-width="1.8" stroke-linecap="round"/>
                        `);
                    }
                    if (ic.includes('cart') || mk === 'add_purchase') {
                        return wrap(`
                            <ellipse cx="17" cy="28" rx="9" ry="2" fill="#0B2863" opacity="0.15"/>
                            <path d="M3 6h4.2l2.7 12.6h14.4l2.9-9.4H8.5" stroke="url(#qa3dBlueDark)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <polygon points="9,9.3 26.8,9.3 24.2,18.2 10.5,18.2" fill="url(#qa3dBlue)"/>
                            <path d="M12 12.2h11.5M11.5 15.2h11.5" stroke="#E0F2FE" stroke-width="1.1" opacity="0.85"/>
                            <circle cx="12" cy="23.6" r="2.8" fill="url(#qa3dBlueDark)"/>
                            <circle cx="12" cy="23.6" r="1.2" fill="#BAE6FD"/>
                            <circle cx="22.5" cy="23.6" r="2.8" fill="url(#qa3dBlueDark)"/>
                            <circle cx="22.5" cy="23.6" r="1.2" fill="#BAE6FD"/>
                            <circle cx="22.5" cy="7.5" r="4.6" fill="url(#qa3dMint)" stroke="#ffffff" stroke-width="1.1"/>
                            <path d="M22.5 5.4v4.2M20.4 7.5h4.2" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                        `);
                    }
                    if (ic.includes('hand-holding') || mk === 'receive_payment') {
                        return wrap(`
                            <ellipse cx="15.5" cy="27.8" rx="9.5" ry="2" fill="#064E3B" opacity="0.15"/>
                            <rect x="7.5" y="4" width="17.5" height="10.5" rx="2.4" fill="url(#qa3dMint)" stroke="#15803D" stroke-width="0.7"/>
                            <circle cx="16.2" cy="9.2" r="3.4" fill="url(#qa3dGold)" stroke="#FEF9C3" stroke-width="0.6"/>
                            <text x="16.2" y="11" text-anchor="middle" font-size="5.4" font-weight="900" fill="#78350F">Rs</text>
                            <path d="M3.5 19.2h6.2l5.2 2.4h8.6a2 2 0 0 1 0 4H12.2l-5.6-2H3.5v-4.4z" fill="url(#qa3dBlue)"/>
                            <path d="M3.5 23.2h9l9.8 1.9H12.2l-5.6-1.5H3.5z" fill="url(#qa3dBlueDark)" opacity="0.85"/>
                        `);
                    }
                    if (ic.includes('gavel') || mk === 'create_tender') {
                        return wrap(`
                            <ellipse cx="17" cy="28" rx="9.5" ry="2" fill="#3B0764" opacity="0.15"/>
                            <rect x="10.5" y="23.2" width="16" height="4" rx="1.8" fill="url(#qa3dPurple)"/>
                            <rect x="12" y="21.2" width="13" height="2.4" rx="1" fill="url(#qa3dGold)"/>
                            <g transform="rotate(-38 14 14)">
                                <rect x="7.5" y="5.8" width="13" height="7.4" rx="2.2" fill="url(#qa3dPurple)"/>
                                <rect x="6.5" y="6.6" width="2.5" height="5.8" rx="1" fill="url(#qa3dGold)"/>
                                <rect x="19" y="6.6" width="2.5" height="5.8" rx="1" fill="url(#qa3dGold)"/>
                                <rect x="12.4" y="13.2" width="3.2" height="11.5" rx="1.5" fill="url(#qa3dGold)"/>
                            </g>
                        `);
                    }
                    if (ic.includes('coins') || mk === 'advance_payment') {
                        return wrap(`
                            <ellipse cx="16" cy="27.8" rx="10" ry="2.2" fill="#78350F" opacity="0.16"/>
                            <path d="M4.5 17.5v4.5c0 1.8 4 3.2 8.8 3.2s8.8-1.4 8.8-3.2v-4.5" fill="url(#qa3dGold)" stroke="#92400E" stroke-width="0.6"/>
                            <ellipse cx="13.3" cy="17.5" rx="8.8" ry="3.2" fill="#FDE047" stroke="#B45309" stroke-width="0.9"/>
                            <path d="M8.5 11.5v4c0 1.6 3.5 2.8 7.8 2.8s7.8-1.2 7.8-2.8v-4" fill="url(#qa3dGold)" stroke="#92400E" stroke-width="0.6"/>
                            <ellipse cx="16.3" cy="11.5" rx="7.8" ry="2.8" fill="#FEF08A" stroke="#B45309" stroke-width="0.9"/>
                            <path d="M11.8 6.5v3.4c0 1.4 2.9 2.4 6.5 2.4s6.5-1 6.5-2.4V6.5" fill="url(#qa3dGold)" stroke="#92400E" stroke-width="0.6"/>
                            <ellipse cx="18.3" cy="6.5" rx="6.5" ry="2.4" fill="#FEF9C3" stroke="#D97706" stroke-width="0.9"/>
                            <text x="18.3" y="7.8" text-anchor="middle" font-size="3.9" font-weight="900" fill="#92400E">Rs</text>
                        `);
                    }
                    if (ic.includes('book-open') || mk === 'ledger') {
                        return wrap(`
                            <ellipse cx="16" cy="27.5" rx="10.5" ry="2" fill="#0B2863" opacity="0.16"/>
                            <path d="M3.5 8.5C7 7 12 7.2 16 9.8 20 7.2 25 7 28.5 8.5v16c-3.5-1.5-8.5-1.2-12.5 1.3-4-2.5-9-2.8-12.5-1.3V8.5z" fill="url(#qa3dBlueDark)"/>
                            <path d="M5.2 6.8C8.8 5.3 12.8 5.6 16 8 19.2 5.6 23.2 5.3 26.8 6.8v14.8c-3.6-1.4-7.6-1.2-10.8 1.2-3.2-2.4-7.2-2.6-10.8-1.2V6.8z" fill="url(#qa3dPaper)" stroke="#60A5FA" stroke-width="0.8"/>
                            <line x1="16" y1="8" x2="16" y2="22.8" stroke="#2563EB" stroke-width="1.4"/>
                            <path d="M8 10.8h4.8M8 14h4.8M8 17.2h4.8M19.2 10.8H24M19.2 14H24M19.2 17.2H24" stroke="#0284C7" stroke-width="1.5" stroke-linecap="round"/>
                            <polygon points="20.5,6 23.8,6 23.8,12 22.1,10.3 20.5,12" fill="url(#qa3dCoral)"/>
                        `);
                    }
                    if (ic.includes('chart-column') || mk === 'reports') {
                        return wrap(`
                            <ellipse cx="16" cy="28" rx="10.5" ry="1.8" fill="#064E3B" opacity="0.16"/>
                            <rect x="4" y="25.5" width="24" height="2.4" rx="1.2" fill="url(#qa3dBlueDark)"/>
                            <rect x="5.2" y="16" width="5.6" height="9.6" rx="1.4" fill="url(#qa3dSky)"/>
                            <rect x="13.2" y="10.5" width="5.6" height="15.1" rx="1.4" fill="url(#qa3dMint)"/>
                            <rect x="21.2" y="5.5" width="5.6" height="20.1" rx="1.4" fill="url(#qa3dGold)"/>
                            <path d="M6.5 12.2l6.5-4 5.5 2 6.5-5.2" stroke="url(#qa3dBlueDark)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="25" cy="5" r="2.3" fill="url(#qa3dMint)" stroke="#ffffff" stroke-width="0.9"/>
                        `);
                    }
                    if (ic.includes('database') || mk === 'data_backup') {
                        return wrap(`
                            <ellipse cx="16" cy="28" rx="9.5" ry="2" fill="#881337" opacity="0.16"/>
                            <path d="M6 18.5v5c0 2 4.5 3.6 10 3.6s10-1.6 10-3.6v-5" fill="url(#qa3dCoral)"/>
                            <ellipse cx="16" cy="18.5" rx="10" ry="3.4" fill="url(#qa3dPaper)" stroke="#E11D48" stroke-width="0.6"/>
                            <path d="M6 12.2v5c0 2 4.5 3.5 10 3.5s10-1.5 10-3.5v-5" fill="url(#qa3dCoral)"/>
                            <ellipse cx="16" cy="12.2" rx="10" ry="3.4" fill="url(#qa3dPaper)" stroke="#E11D48" stroke-width="0.6"/>
                            <path d="M6 7.5v3.8c0 1.9 4.5 3.4 10 3.4s10-1.5 10-3.4V7.5" fill="url(#qa3dCoral)"/>
                            <ellipse cx="16" cy="7.5" rx="10" ry="3.3" fill="#FFE4E6" stroke="#E11D48" stroke-width="0.8"/>
                            <circle cx="10" cy="14.7" r="1.1" fill="#FEF08A"/><circle cx="10" cy="21" r="1.1" fill="#4ADE80"/>
                        `);
                    }
                    if (ic.includes('cubes') || mk === 'inventory') {
                        return wrap(`
                            <ellipse cx="16" cy="28" rx="9.5" ry="1.9" fill="#0B2863" opacity="0.15"/>
                            <polygon points="16,4 22.5,7.4 16,10.8 9.5,7.4" fill="url(#qa3dWhite)" stroke="#60A5FA" stroke-width="0.5"/>
                            <polygon points="9.5,7.4 16,10.8 16,16.8 9.5,13.4" fill="url(#qa3dSky)"/>
                            <polygon points="16,10.8 22.5,7.4 22.5,13.4 16,16.8" fill="url(#qa3dBlueDark)"/>
                            <polygon points="9.5,14.5 15.5,17.7 9.5,21 3.5,17.7" fill="#FEF08A"/>
                            <polygon points="3.5,17.7 9.5,21 9.5,27 3.5,23.7" fill="url(#qa3dGold)"/>
                            <polygon points="9.5,21 15.5,17.7 15.5,23.7 9.5,27" fill="url(#qa3dMint)"/>
                            <polygon points="22.5,14.5 28.5,17.7 22.5,21 16.5,17.7" fill="url(#qa3dWhite)" stroke="#60A5FA" stroke-width="0.5"/>
                            <polygon points="16.5,17.7 22.5,21 22.5,27 16.5,23.7" fill="url(#qa3dSky)"/>
                            <polygon points="22.5,21 28.5,17.7 28.5,23.7 22.5,27" fill="url(#qa3dBlueDark)"/>
                        `);
                    }
                    if (ic.includes('building-columns') || mk === 'bank_accounts') {
                        return wrap(`
                            <ellipse cx="16" cy="28" rx="10.5" ry="1.8" fill="#0B2863" opacity="0.16"/>
                            <polygon points="16,4 3.5,10.8 28.5,10.8" fill="url(#qa3dBlue)"/>
                            <rect x="5.8" y="12" width="3.6" height="10.4" rx="0.9" fill="url(#qa3dSky)"/>
                            <rect x="11.4" y="12" width="3.6" height="10.4" rx="0.9" fill="url(#qa3dBlueDark)"/>
                            <rect x="17" y="12" width="3.6" height="10.4" rx="0.9" fill="url(#qa3dSky)"/>
                            <rect x="22.6" y="12" width="3.6" height="10.4" rx="0.9" fill="url(#qa3dBlueDark)"/>
                            <rect x="3.5" y="23.5" width="25" height="3.8" rx="1.2" fill="url(#qa3dGold)"/>
                        `);
                    }
                    if (ic.includes('gas-pump') || mk === 'pol_bill') {
                        return wrap(`
                            <ellipse cx="14" cy="28" rx="9.5" ry="1.8" fill="#0B2863" opacity="0.15"/>
                            <rect x="5.5" y="4.8" width="14.5" height="21" rx="2.6" fill="url(#qa3dBlue)"/>
                            <rect x="8.2" y="7.5" width="9" height="6" rx="1.2" fill="#FEF08A"/>
                            <path d="M20 9.5l4.4 3v9.5a2 2 0 0 1-4 0V15h-2" stroke="url(#qa3dGold)" stroke-width="2.4" stroke-linecap="round"/>
                            <rect x="4" y="24.8" width="17.5" height="2.8" rx="1.2" fill="url(#qa3dBlueDark)"/>
                        `);
                    }
                    if (ic.includes('file-invoice') || ic.includes('file-contract') || ic.includes('receipt') || mk === 'create_invoice') {
                        return wrap(`
                            <ellipse cx="16" cy="28" rx="9.5" ry="1.8" fill="#0B2863" opacity="0.15"/>
                            <path d="M7.5 4h11l6.2 6.2v17a2 2 0 0 1-2 2H7.5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" fill="url(#qa3dPaper)" stroke="#3B82F6" stroke-width="1"/>
                            <polygon points="18.5,4 24.7,10.2 18.5,10.2" fill="url(#qa3dSky)"/>
                            <path d="M9.5 14h11M9.5 18h11M9.5 22h7" stroke="#0284C7" stroke-width="1.9" stroke-linecap="round"/>
                            <circle cx="22.8" cy="22.8" r="5" fill="url(#qa3dGold)" stroke="#ffffff" stroke-width="1.1"/>
                            <text x="22.8" y="24.5" text-anchor="middle" font-size="5.2" font-weight="900" fill="#78350F">Rs</text>
                        `);
                    }
                    if (ic.includes('list-check') || mk === 'todos') {
                        return wrap(`
                            <ellipse cx="16" cy="28.2" rx="9.5" ry="1.8" fill="#0B2863" opacity="0.15"/>
                            <rect x="6" y="5" width="20" height="23" rx="3.2" fill="url(#qa3dPaper)" stroke="#2563EB" stroke-width="1.1"/>
                            <rect x="10.5" y="2.8" width="11" height="4" rx="1.6" fill="url(#qa3dGold)"/>
                            <path d="M10 12.5l1.8 1.8 3.2-3.2M17 13h5M10 19l1.8 1.8 3.2-3.2M17 19.5h5" stroke="#16A34A" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                        `);
                    }
                    if (ic.includes('users') || ic.includes('building-user')) {
                        return wrap(`
                            <ellipse cx="16" cy="27.5" rx="9" ry="1.8" fill="#0B2863" opacity="0.15"/>
                            <circle cx="16" cy="10.2" r="4.3" fill="url(#qa3dBlue)"/>
                            <path d="M8 24.5c0-3.9 3.5-6.7 8-6.7s8 2.8 8 6.7v1.5H8v-1.5z" fill="url(#qa3dBlueDark)"/>
                            <circle cx="7.2" cy="13.5" r="2.9" fill="url(#qa3dGold)"/>
                            <circle cx="24.8" cy="13.5" r="2.9" fill="url(#qa3dGold)"/>
                        `);
                    }
                    // High-depth default 3D jewel glyph for remaining modules
                    return wrap(`
                        <ellipse cx="16" cy="28" rx="9.5" ry="1.8" fill="#0B2863" opacity="0.15"/>
                        <rect x="5" y="5" width="22" height="22" rx="6" fill="url(#qa3dBlue)"/>
                        <path d="M10 11h12M10 16h12M10 21h8" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>
                        <circle cx="23.5" cy="22.5" r="4.6" fill="url(#qa3dGold)" stroke="#FFFFFF" stroke-width="1"/>
                    `);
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
