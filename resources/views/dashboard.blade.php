@php
    $hour = (int) now('Asia/Karachi')->format('H');
    $liveWeather = is_array($liveWeather ?? null) ? $liveWeather : [];
    $fallbackWeather = match (true) {
        $hour >= 5 && $hour < 12 => ['key' => 'morning', 'text' => 'Good Morning', 'period' => 'Morning', 'temp' => '28°C', 'cond' => 'Sunny', 'icon_key' => 'clear_day'],
        $hour >= 12 && $hour < 17 => ['key' => 'afternoon', 'text' => 'Good Afternoon', 'period' => 'Afternoon', 'temp' => '32°C', 'cond' => 'Partly Cloudy', 'icon_key' => 'partly_cloudy_day'],
        $hour >= 17 && $hour < 21 => ['key' => 'evening', 'text' => 'Good Evening', 'period' => 'Evening', 'temp' => '26°C', 'cond' => 'Partly Cloudy', 'icon_key' => 'partly_cloudy_night'],
        default => ['key' => 'night', 'text' => 'Good Night', 'period' => 'Night', 'temp' => '24°C', 'cond' => 'Clear Night', 'icon_key' => 'clear_night'],
    };
    $serverGreetingState = [
        'key' => $fallbackWeather['key'],
        'text' => $fallbackWeather['text'],
        'period' => $fallbackWeather['period'],
        'temp' => $liveWeather['temp'] ?? $fallbackWeather['temp'],
        'cond' => $liveWeather['cond'] ?? $fallbackWeather['cond'],
        'icon_key' => $liveWeather['icon_key'] ?? $fallbackWeather['icon_key'],
        'is_live' => (bool) ($liveWeather['is_live'] ?? false),
    ];
    $serverGreeting = $serverGreetingState['text'];
    $rawClientName = trim((string) ($user->name ?? ''));
    $clientDisplayName = $rawClientName !== '' ? $rawClientName : 'Mr. Rizwanullah Khan';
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
        .erp-dash-row--hero {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        @media (max-width: 1120px) {
            .erp-dash-row,
            .erp-dash-row--hero {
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
            border-radius: 16px;
            border: 2px solid #7DD3FC;
            background:
                radial-gradient(circle 250px at 74% 56%, rgba(250, 204, 21, 0.28) 0%, rgba(14, 165, 233, 0.28) 46%, transparent 80%),
                radial-gradient(circle 190px at 44% 18%, rgba(56, 189, 248, 0.22) 0%, transparent 72%),
                linear-gradient(135deg, #03194F 0%, #094ABA 52%, #042264 100%);
            padding: 18px 20px;
            color: #FFFFFF;
            overflow: hidden;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 8px;
            min-height: 254px;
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
            z-index: 6;
            flex: 1 1 220px;
            min-width: 0;
            padding-top: 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0;
        }
        .dash-top-pills {
            position: absolute;
            top: 13px;
            right: 14px;
            z-index: 8;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        @media (max-width: 560px) {
            .dash-top-pills {
                top: 10px;
                right: 10px;
                gap: 6px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }
            .dash-welcome-left {
                padding-top: 52px;
            }
        }
        .dash-greeting-row {
            display: inline-flex;
            align-items: center;
            gap: clamp(9px, 0.9vw, 13px);
            flex-shrink: 0;
            position: relative;
            z-index: 2;
        }
        .dash-greeting-icon-box {
            width: clamp(42px, 3.3vw, 50px);
            height: clamp(42px, 3.3vw, 50px);
            border-radius: 13px;
            background: linear-gradient(155deg, rgba(16, 72, 184, 0.85) 0%, rgba(4, 24, 72, 0.96) 100%);
            border: 1.5px solid rgba(147, 197, 253, 0.82);
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.44), inset 0 1px 0 rgba(255, 255, 255, 0.48);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.35s ease, filter 0.35s ease, border-color 0.35s ease;
        }
        .dash-greeting-icon-box svg {
            width: clamp(27px, 2.2vw, 33px);
            height: clamp(27px, 2.2vw, 33px);
            filter: drop-shadow(0 0 8px rgba(253, 224, 71, 0.45));
        }
        .dash-greeting-vsep {
            width: 1px;
            height: clamp(28px, 2.4vw, 36px);
            background: linear-gradient(180deg, transparent 0%, rgba(186, 230, 253, 0.72) 50%, transparent 100%);
            flex-shrink: 0;
        }
        .dash-greeting-text {
            font-size: clamp(19.5px, 1.8vw, 32px) !important;
            font-weight: 800 !important;
            line-height: 1.1 !important;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            text-shadow: 0 2px 8px rgba(0, 12, 42, 0.65);
            margin: 0;
            white-space: nowrap;
            display: inline-flex;
            align-items: baseline;
            gap: 7px;
            position: relative;
            transition: color 0.35s ease, text-shadow 0.35s ease;
        }
        .dash-greet-white {
            color: #FFFFFF;
        }
        .dash-greet-gold {
            position: relative;
            display: inline-block;
            color: #FDE047;
            text-shadow: 0 2px 14px rgba(250, 204, 21, 0.42), 0 2px 4px rgba(0, 12, 42, 0.65);
        }
        .dash-greet-arc {
            position: absolute;
            left: 10%;
            right: -6px;
            bottom: -10px;
            width: 96%;
            height: 10px;
            pointer-events: none;
            overflow: visible;
        }
        .erp-dash-shell.lights-off .dash-greet-gold {
            color: #FDE047;
            text-shadow: 0 2px 14px rgba(250, 204, 21, 0.35), 0 2px 4px rgba(0, 8, 28, 0.72);
        }
        .dash-night-sky-moon {
            position: absolute;
            top: 14px;
            left: 40%;
            transform: translateX(-50%);
            width: 152px;
            height: 58px;
            pointer-events: none;
            z-index: 2;
        }
        .dash-weather-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            padding: 8px 14px 8px 10px;
            border-radius: 10px;
            background: rgba(4, 22, 66, 0.74);
            border: 1.5px solid rgba(147, 197, 253, 0.68);
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(4px);
            flex-shrink: 0;
        }
        .dash-weather-temp {
            font-size: clamp(15px, 1.25vw, 18px);
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: -0.01em;
            line-height: 1;
            white-space: nowrap;
        }
        .dash-weather-sep {
            width: 1px;
            height: 22px;
            background: rgba(147, 197, 253, 0.50);
        }
        .dash-weather-city-wrap {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 2px !important;
            row-gap: 2px !important;
            line-height: 1.02;
            white-space: nowrap;
        }
        .dash-weather-city {
            font-size: 11px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.05;
        }
        .dash-weather-cond {
            font-size: 9.5px;
            font-weight: 600;
            color: #BAE6FD;
            line-height: 1.05;
        }
        .dash-client-name-row {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: clamp(15px, 1.32vw, 18.5px);
            font-weight: 700;
            color: #FFFFFF;
            margin: 12px 0 0;
            line-height: 1.2;
            text-shadow: 0 1px 5px rgba(0, 10, 35, 0.6);
        }
        .dash-user-avatar-circle {
            width: 23px;
            height: 23px;
            border-radius: 999px;
            background: rgba(37, 117, 240, 0.62);
            border: 1.2px solid rgba(147, 197, 253, 0.72);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            flex-shrink: 0;
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.35);
        }
        .dash-welcome-sub {
            font-size: clamp(11.5px, 0.86vw, 14.5px);
            font-weight: 500;
            color: #DCEEFF;
            margin: 10px 0 0;
            line-height: 1.35;
            white-space: normal;
            max-width: 100%;
            text-shadow: 0 1px 3px rgba(0, 12, 42, 0.5);
        }
        .dash-company-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            height: 42px;
            padding: 5px 17px 5px 7px;
            margin-top: 16px;
            border-radius: 11px;
            background: linear-gradient(180deg, #FFFFFF 0%, #E5F2FF 100%);
            border: 1.5px solid #BAE6FD;
            color: #062156;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
            width: fit-content;
            box-shadow: 0 6px 18px rgba(2, 16, 52, 0.30), 0 0 14px rgba(125, 211, 252, 0.50), inset 0 1px 0 #FFFFFF;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .dash-company-btn:hover {
            transform: translateY(-2px);
            background: #FFFFFF;
            box-shadow: 0 0 22px rgba(186, 230, 253, 0.90), 0 10px 24px rgba(2, 16, 52, 0.34);
        }
        .dash-company-btn-ico {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: linear-gradient(180deg, #1E88E5 0%, #004BB5 100%);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* Light On/Off Switch inside Top-Right Pills */
        .dash-light-toggle-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 44px;
            padding: 8px 10px 8px 14px;
            border-radius: 10px;
            background: rgba(5, 22, 62, 0.74);
            border: 1.5px solid rgba(125, 211, 252, 0.72);
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.34);
            backdrop-filter: blur(4px);
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            color: #FFFFFF;
            flex-shrink: 0;
        }
        .dash-toggle-track {
            width: 36px;
            height: 20px;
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
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: #FFFFFF;
            position: absolute;
            top: 2px;
            left: 18px;
            transition: left 0.25s ease;
        }
        .dash-toggle-track.is-off .dash-toggle-knob {
            left: 2px;
        }

        /* Right Welcome Stage: Centered Under Top Pills + Curved Concentric Orbit Tiles Around Circle Ring */
        .dash-welcome-stage {
            --sw: clamp(216px, 17.2vw, 256px);
            --orb-d: calc(var(--sw) * 0.56);
            --badge-s: calc(var(--sw) * 0.152);
            position: relative;
            z-index: 4;
            width: var(--sw);
            height: clamp(172px, 13.8vw, 192px);
            flex-shrink: 0;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-top: 52px;
            margin-right: clamp(6px, 0.9vw, 18px);
        }
        @media (max-width: 680px) {
            .dash-welcome-stage {
                display: none;
            }
        }
        .dash-lamp-backdrop-orb {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: var(--orb-d);
            height: var(--orb-d);
            border-radius: 999px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.44) 0%, rgba(14, 118, 255, 0.36) 56%, rgba(5, 36, 108, 0.08) 100%);
            border: 1.5px solid rgba(147, 197, 253, 0.72);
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
            width: var(--badge-s);
            height: var(--badge-s);
            margin-left: calc(var(--badge-s) / -2);
            margin-top: calc(var(--badge-s) / -2);
            border-radius: 11px;
            background: linear-gradient(155deg, rgba(27, 98, 224, 0.90) 0%, rgba(5, 31, 96, 0.96) 100%);
            border: 1.6px solid rgba(147, 197, 253, 0.94);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.56), 0 8px 16px rgba(1, 10, 32, 0.45), inset 0 1.5px 0 rgba(255, 255, 255, 0.58);
            cursor: pointer;
            animation: none !important;
            transition: background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease, color 0.35s ease, transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 5;
        }
        .dash-float-badge--tl { left: calc(50% - var(--sw) * 0.352); top: calc(50% - var(--sw) * 0.278); }
        .dash-float-badge--ml { left: calc(50% - var(--sw) * 0.424); top: 50%; }
        .dash-float-badge--bl { left: calc(50% - var(--sw) * 0.352); top: calc(50% + var(--sw) * 0.278); }
        .dash-float-badge--tr { left: calc(50% + var(--sw) * 0.352); top: calc(50% - var(--sw) * 0.278); }
        .dash-float-badge--mr { left: calc(50% + var(--sw) * 0.424); top: 50%; }
        .dash-float-badge--br { left: calc(50% + var(--sw) * 0.352); top: calc(50% + var(--sw) * 0.278); }
        .dash-float-badge::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 5px;
            right: 5px;
            height: 11px;
            border-radius: 8px 8px 18px 18px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.42) 0%, rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
        }
        .dash-float-badge:hover {
            transform: translateY(-4px) scale(1.06);
            border-color: rgba(186, 230, 253, 0.98);
            box-shadow:
                0 0 28px rgba(56, 189, 248, 0.85),
                0 14px 26px rgba(0, 10, 35, 0.72),
                inset 0 2px 3px rgba(255, 255, 255, 0.80);
        }
        .dash-float-badge svg {
            width: clamp(17px, 1.4vw, 20px);
            height: clamp(17px, 1.4vw, 20px);
        }
        .dash-lamp-svg {
            width: clamp(124px, 10.1vw, 146px);
            height: auto;
            position: relative;
            z-index: 3;
            cursor: pointer;
            overflow: visible;
        }
        .erp-dash-shell.lights-off .dash-float-badge {
            background: rgba(8, 34, 88, 0.85);
            border-color: rgba(56, 189, 248, 0.32);
            box-shadow: 0 0 8px rgba(14, 165, 233, 0.22);
            color: #7DD3FC;
        }
        .erp-dash-shell.lights-off .dash-float-badge:hover {
            border-color: rgba(125, 211, 252, 0.75);
            color: #FFFFFF;
            box-shadow:
                0 0 22px rgba(56, 189, 248, 0.65),
                0 12px 22px rgba(0, 8, 28, 0.72),
                inset 0 1px 2px rgba(255, 255, 255, 0.45);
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
            padding: 8px 10px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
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
            flex: 1 1 auto;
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
            justify-content: flex-start;
            gap: 14px;
            box-shadow: 0 6px 16px rgba(8, 102, 217, 0.11), inset 0 1px 0 #FFFFFF;
        }
        .dash-budget-stat > .min-w-0 {
            text-align: center;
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
            <div class="erp-dash-row {{ ($canDashWelcome && $canDashQuickAccess) ? 'erp-dash-row--hero' : '' }}" style="{{ ($canDashWelcome && $canDashQuickAccess) ? '' : 'grid-template-columns:1fr;' }}">

                <!-- SECTION 01: Welcome Banner Animation + Light On/Off + Company Profile -->
                @if($canDashWelcome)
                <div class="dash-welcome-banner dash-animate-enter">
                    <!-- Bottom Golden-to-Azure Ribbon Waves & Subtle Stars -->
                    <svg class="dash-welcome-waves" viewBox="0 0 800 260" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="dashWaveGoldArc" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#FDE047" stop-opacity="0"/>
                                <stop offset="16%" stop-color="#FDE047" stop-opacity="0.95"/>
                                <stop offset="34%" stop-color="#F59E0B" stop-opacity="0.88"/>
                                <stop offset="56%" stop-color="#60A5FA" stop-opacity="0.72"/>
                                <stop offset="85%" stop-color="#38BDF8" stop-opacity="0.22"/>
                                <stop offset="100%" stop-color="#38BDF8" stop-opacity="0"/>
                            </linearGradient>
                            <linearGradient id="dashWaveRibbonFill" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#1D4ED8" stop-opacity="0.22"/>
                                <stop offset="50%" stop-color="#38BDF8" stop-opacity="0.14"/>
                                <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0.06"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,260 C165,222 300,248 440,192 C555,146 670,175 800,138 L800,260 Z" fill="url(#dashWaveRibbonFill)"/>
                        <path d="M-20,250 C145,254 275,246 425,196 C545,156 675,180 820,204" stroke="url(#dashWaveGoldArc)" stroke-width="5.2" fill="none" stroke-linecap="round"/>
                        <path d="M-20,244 C150,260 290,238 435,188 C550,148 680,172 820,198" stroke="url(#dashWaveGoldArc)" stroke-width="1.5" fill="none" opacity="0.60"/>
                    </svg>
                    <span class="dash-particle" style="width:4px;height:4px;top:14%;left:18%;"></span>
                    <span class="dash-particle" style="width:5px;height:5px;top:24%;right:21%;"></span>
                    <span class="dash-particle" style="width:4px;height:4px;top:12%;left:62%;animation-delay:0.8s;"></span>
                    <span class="dash-particle" style="width:6px;height:6px;top:28%;right:6%;animation-delay:1.5s;"></span>
                    <span class="dash-particle" style="width:4px;height:4px;bottom:18%;right:9%;animation-delay:2.1s;"></span>

                    <!-- Top-Right Weather Pill + Light On/Off Switch -->
                    <div class="dash-top-pills">
                        <div class="dash-weather-tag" :title="weatherLiveLoaded ? 'Live Karachi Weather' : 'Karachi Weather'">
                            <svg x-show="weatherIconKey === 'clear_day'" @if($serverGreetingState['icon_key'] !== 'clear_day') style="display:none;" @endif width="26" height="26" viewBox="0 0 48 48" fill="none">
                                <defs>
                                    <radialGradient id="dwSunMorn" cx="42%" cy="38%" r="60%">
                                        <stop offset="0%" stop-color="#FFFDE7"/>
                                        <stop offset="45%" stop-color="#FDE047"/>
                                        <stop offset="100%" stop-color="#F59E0B"/>
                                    </radialGradient>
                                </defs>
                                <g fill="#FDE047">
                                    <path d="M24 3L26.8 10.5H21.2L24 3Z"/>
                                    <path d="M24 45L26.8 37.5H21.2L24 45Z"/>
                                    <path d="M3 24L10.5 21.2V26.8L3 24Z"/>
                                    <path d="M45 24L37.5 21.2V26.8L45 24Z"/>
                                    <path d="M9.15 9.15L16.3 12.6L12.6 16.3L9.15 9.15Z"/>
                                    <path d="M38.85 38.85L31.7 35.4L35.4 31.7L38.85 38.85Z"/>
                                    <path d="M38.85 9.15L35.4 16.3L31.7 12.6L38.85 9.15Z"/>
                                    <path d="M9.15 38.85L12.6 31.7L16.3 35.4L9.15 38.85Z"/>
                                </g>
                                <circle cx="24" cy="24" r="10.2" fill="url(#dwSunMorn)"/>
                            </svg>
                            <svg x-show="weatherIconKey === 'partly_cloudy_day'" @if($serverGreetingState['icon_key'] !== 'partly_cloudy_day') style="display:none;" @endif width="27" height="27" viewBox="0 0 48 48" fill="none">
                                <defs>
                                    <radialGradient id="dwSunAfter" cx="40%" cy="35%" r="65%">
                                        <stop offset="0%" stop-color="#FFFDE7"/>
                                        <stop offset="48%" stop-color="#FDE047"/>
                                        <stop offset="100%" stop-color="#F59E0B"/>
                                    </radialGradient>
                                    <linearGradient id="dwCloudAfter" x1="0%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#FFFFFF"/>
                                        <stop offset="100%" stop-color="#CBD5E1"/>
                                    </linearGradient>
                                </defs>
                                <g fill="#FDE047">
                                    <path d="M31 2.5L33.2 8.2H28.8L31 2.5Z"/>
                                    <path d="M45 16L39.3 13.8V18.2L45 16Z"/>
                                    <path d="M40.8 6.4L38.2 11.8L35.4 9.0L40.8 6.4Z"/>
                                    <path d="M21.2 6.4L23.8 11.8L26.6 9.0L21.2 6.4Z"/>
                                </g>
                                <circle cx="31" cy="16" r="8.2" fill="url(#dwSunAfter)"/>
                                <path d="M12.5 40H32.5C37.0 40 40.6 36.6 40.6 32.2C40.6 28.2 37.6 24.9 33.7 24.5C32.4 19.7 28.0 16.2 22.8 16.2C17.1 16.2 12.5 20.4 12.0 25.9C8.6 26.5 6.0 29.3 6.0 32.8C6.0 36.8 8.9 40 12.5 40Z" fill="url(#dwCloudAfter)"/>
                            </svg>
                            <svg x-show="weatherIconKey === 'cloudy'" @if($serverGreetingState['icon_key'] !== 'cloudy') style="display:none;" @endif width="27" height="27" viewBox="0 0 48 48" fill="none">
                                <defs>
                                    <linearGradient id="dwCloudOnlyG" x1="15%" y1="0%" x2="85%" y2="100%">
                                        <stop offset="0%" stop-color="#FFFFFF"/>
                                        <stop offset="65%" stop-color="#E2E8F0"/>
                                        <stop offset="100%" stop-color="#CBD5E1"/>
                                    </linearGradient>
                                </defs>
                                <path d="M12.5 35.5H35.5C38.8 35.5 41.5 32.8 41.5 29.5C41.5 26.5 39.2 24.0 36.2 23.6C35.2 18.7 30.9 15.0 25.7 15.0C19.8 15.0 15.0 19.6 14.5 25.4C10.8 25.9 8.0 29.0 8.0 32.7C8.0 34.3 9.7 35.5 12.5 35.5Z" fill="url(#dwCloudOnlyG)"/>
                            </svg>
                            <svg x-show="weatherIconKey === 'fog'" @if($serverGreetingState['icon_key'] !== 'fog') style="display:none;" @endif width="27" height="27" viewBox="0 0 48 48" fill="none">
                                <path d="M13 28.5H35C37.8 28.5 40 26.4 40 23.8C40 21.4 38.1 19.4 35.7 19.0C34.8 14.8 31.1 11.8 26.6 11.8C21.5 11.8 17.4 15.7 17.0 20.7C13.7 21.1 11.2 23.8 11.2 27.0C11.2 27.9 12.0 28.5 13 28.5Z" fill="#E2E8F0"/>
                                <g stroke="#94A3B8" stroke-width="2.6" stroke-linecap="round">
                                    <line x1="11" y1="33.5" x2="37" y2="33.5"/>
                                    <line x1="14.5" y1="38.5" x2="33.5" y2="38.5"/>
                                </g>
                            </svg>
                            <svg x-show="weatherIconKey === 'rain'" @if($serverGreetingState['icon_key'] !== 'rain') style="display:none;" @endif width="27" height="27" viewBox="0 0 48 48" fill="none">
                                <path d="M12.5 31.5H35.5C38.5 31.5 41 29.0 41 26.0C41 23.3 38.9 21.1 36.2 20.7C35.2 16.0 31.0 12.5 26.0 12.5C20.4 12.5 15.8 16.8 15.3 22.3C11.7 22.8 9.0 25.7 9.0 29.2C9.0 30.6 10.4 31.5 12.5 31.5Z" fill="#E2E8F0"/>
                                <g stroke="#38BDF8" stroke-width="2.6" stroke-linecap="round">
                                    <line x1="17" y1="35" x2="14.8" y2="41"/>
                                    <line x1="25" y1="35" x2="22.8" y2="41"/>
                                    <line x1="33" y1="35" x2="30.8" y2="41"/>
                                </g>
                            </svg>
                            <svg x-show="weatherIconKey === 'thunder'" @if($serverGreetingState['icon_key'] !== 'thunder') style="display:none;" @endif width="27" height="27" viewBox="0 0 48 48" fill="none">
                                <path d="M12.5 30.5H35.5C38.5 30.5 41 28.0 41 25.0C41 22.3 38.9 20.1 36.2 19.7C35.2 15.0 31.0 11.5 26.0 11.5C20.4 11.5 15.8 15.8 15.3 21.3C11.7 21.8 9.0 24.7 9.0 28.2C9.0 29.6 10.4 30.5 12.5 30.5Z" fill="#CBD5E1"/>
                                <path d="M26 30L20.5 37.5H25L22.5 43.5L30.5 35H25.5L26 30Z" fill="#FDE047"/>
                            </svg>
                            <svg x-show="weatherIconKey === 'partly_cloudy_night'" @if($serverGreetingState['icon_key'] !== 'partly_cloudy_night') style="display:none;" @endif width="27" height="27" viewBox="0 0 48 48" fill="none">
                                <defs>
                                    <linearGradient id="dwMoonEve" x1="15%" y1="10%" x2="85%" y2="90%">
                                        <stop offset="0%" stop-color="#FFFDE7"/>
                                        <stop offset="48%" stop-color="#FDE047"/>
                                        <stop offset="100%" stop-color="#F59E0B"/>
                                    </linearGradient>
                                    <linearGradient id="dwCloudEve" x1="0%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#FFFFFF"/>
                                        <stop offset="100%" stop-color="#CBD5E1"/>
                                    </linearGradient>
                                </defs>
                                <path d="M35.5 22C30.4 22 26.3 17.9 26.3 12.8C26.3 9.3 28.4 6.2 31.4 4.8C25.6 5.1 21.0 9.9 21.0 15.7C21.0 21.7 25.9 26.6 31.9 26.6C36.2 26.6 40.0 24.1 41.7 20.6C39.9 21.5 37.8 22 35.5 22Z" fill="url(#dwMoonEve)"/>
                                <path d="M38.2 6.8L39.1 9.1L41.4 10.0L39.1 10.9L38.2 13.2L37.3 10.9L35.0 10.0L37.3 9.1L38.2 6.8Z" fill="#FEF08A"/>
                                <path d="M12.0 40H32.0C36.6 40 40.2 36.6 40.2 32.2C40.2 28.2 37.2 24.9 33.3 24.5C32.0 19.7 27.6 16.2 22.4 16.2C16.7 16.2 12.1 20.4 11.6 25.9C8.2 26.5 5.6 29.3 5.6 32.8C5.6 36.8 8.5 40 12.0 40Z" fill="url(#dwCloudEve)"/>
                            </svg>
                            <svg x-show="weatherIconKey === 'clear_night'" @if($serverGreetingState['icon_key'] !== 'clear_night') style="display:none;" @endif width="27" height="27" viewBox="0 0 48 48" fill="none">
                                <defs>
                                    <linearGradient id="dwMoonNight" x1="15%" y1="10%" x2="85%" y2="90%">
                                        <stop offset="0%" stop-color="#FFFDE7"/>
                                        <stop offset="45%" stop-color="#FDE047"/>
                                        <stop offset="100%" stop-color="#F59E0B"/>
                                    </linearGradient>
                                    <linearGradient id="dwCloudNight" x1="0%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#FFFFFF"/>
                                        <stop offset="100%" stop-color="#CBD5E1"/>
                                    </linearGradient>
                                </defs>
                                <path d="M31.5 29C24.8 29 19.4 23.6 19.4 16.9C19.4 12.1 22.2 7.9 26.3 5.9C18.6 6.3 12.5 12.7 12.5 20.5C12.5 28.6 19.1 35.1 27.2 35.1C32.9 35.1 37.8 31.8 40.2 27C37.6 28.3 34.7 29 31.5 29Z" fill="url(#dwMoonNight)"/>
                                <path d="M34.2 10.5L35.4 13.7L38.6 14.9L35.4 16.1L34.2 19.3L33.0 16.1L29.8 14.9L33.0 13.7L34.2 10.5Z" fill="#FEF08A"/>
                                <path d="M9.5 41H25.2C28.8 41 31.6 38.3 31.6 34.8C31.6 31.6 29.2 29.0 26.1 28.7C25.1 24.9 21.6 22.1 17.5 22.1C13.0 22.1 9.4 25.5 9.0 29.8C6.3 30.3 4.2 32.6 4.2 35.4C4.2 38.5 6.6 41 9.5 41Z" fill="url(#dwCloudNight)"/>
                            </svg>
                            <span class="dash-weather-temp" x-text="weatherTemp">{{ $serverGreetingState['temp'] }}</span>
                            <span class="dash-weather-sep"></span>
                            <span class="dash-weather-city-wrap">
                                <span class="dash-weather-city">Karachi</span>
                                <span class="dash-weather-cond" x-text="weatherCond">{{ $serverGreetingState['cond'] }}</span>
                            </span>
                        </div>

                        <button type="button"
                                @click="toggleLight()"
                                class="dash-light-toggle-wrap"
                                title="Toggle Dashboard Light Glow & Shadows">
                            <span x-text="lightOn ? 'Light On' : 'Light Off'">Light On</span>
                            <span class="dash-toggle-track" :class="{ 'is-off': !lightOn }">
                                <span class="dash-toggle-knob"></span>
                            </span>
                        </button>
                    </div>

                    <!-- Top-Center Realistic Sun (Day) & Full Moon with Soft Backlit Clouds (Night/Evening) -->
                    <svg x-show="greetingKey === 'morning' || greetingKey === 'afternoon'" style="display:none;" class="dash-night-sky-moon" viewBox="0 0 180 64" fill="none" aria-hidden="true">
                        <defs>
                            <radialGradient id="dSkySunGlow" cx="50%" cy="46%" r="54%">
                                <stop offset="0%" stop-color="#FFFBEB" stop-opacity="0.98"/>
                                <stop offset="38%" stop-color="#FDE047" stop-opacity="0.62"/>
                                <stop offset="72%" stop-color="#F59E0B" stop-opacity="0.22"/>
                                <stop offset="100%" stop-color="#F59E0B" stop-opacity="0"/>
                            </radialGradient>
                            <radialGradient id="dSkySunBody" cx="38%" cy="35%" r="65%">
                                <stop offset="0%" stop-color="#FFFDF0"/>
                                <stop offset="55%" stop-color="#FDE047"/>
                                <stop offset="100%" stop-color="#F59E0B"/>
                            </radialGradient>
                            <linearGradient id="dSkyDayCloudL" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.50"/>
                                <stop offset="65%" stop-color="#BAE6FD" stop-opacity="0.22"/>
                                <stop offset="100%" stop-color="#38BDF8" stop-opacity="0"/>
                            </linearGradient>
                            <filter id="dSkyCloudSoftSun" x="-20%" y="-20%" width="140%" height="140%">
                                <feGaussianBlur stdDeviation="2.4"/>
                            </filter>
                        </defs>
                        <circle cx="90" cy="25" r="29" fill="url(#dSkySunGlow)"/>
                        <circle cx="90" cy="25" r="13.5" fill="url(#dSkySunBody)"/>
                        <g filter="url(#dSkyCloudSoftSun)">
                            <path d="M22 49 C34 38 50 38 62 44 C70 35 84 37 92 48 Z" fill="url(#dSkyDayCloudL)"/>
                            <path d="M90 50 C102 39 116 39 127 45 C135 37 150 39 158 50 Z" fill="url(#dSkyDayCloudL)"/>
                        </g>
                    </svg>

                    <svg x-show="greetingKey === 'night' || greetingKey === 'evening'" style="display:none;" class="dash-night-sky-moon" viewBox="0 0 180 64" fill="none" aria-hidden="true">
                        <defs>
                            <radialGradient id="dSkyMoonGlow" cx="50%" cy="46%" r="54%">
                                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.96"/>
                                <stop offset="42%" stop-color="#E0F2FE" stop-opacity="0.58"/>
                                <stop offset="76%" stop-color="#60A5FA" stop-opacity="0.20"/>
                                <stop offset="100%" stop-color="#38BDF8" stop-opacity="0"/>
                            </radialGradient>
                            <radialGradient id="dSkyMoonBody" cx="38%" cy="35%" r="65%">
                                <stop offset="0%" stop-color="#FFFFFF"/>
                                <stop offset="68%" stop-color="#E2E8F0"/>
                                <stop offset="100%" stop-color="#CBD5E1"/>
                            </radialGradient>
                            <linearGradient id="dSkyMoonCloud" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#BAE6FD" stop-opacity="0.46"/>
                                <stop offset="60%" stop-color="#60A5FA" stop-opacity="0.22"/>
                                <stop offset="100%" stop-color="#1D4ED8" stop-opacity="0"/>
                            </linearGradient>
                            <filter id="dSkyCloudBlur" x="-20%" y="-20%" width="140%" height="140%">
                                <feGaussianBlur stdDeviation="2.6"/>
                            </filter>
                        </defs>
                        <circle cx="90" cy="24" r="28" fill="url(#dSkyMoonGlow)"/>
                        <circle cx="90" cy="24" r="13.5" fill="url(#dSkyMoonBody)"/>
                        <circle cx="85" cy="20" r="2.4" fill="#94A3B8" opacity="0.45"/>
                        <circle cx="94" cy="27" r="3.1" fill="#94A3B8" opacity="0.38"/>
                        <circle cx="95.5" cy="18.5" r="1.5" fill="#94A3B8" opacity="0.35"/>
                        <g filter="url(#dSkyCloudBlur)">
                            <path d="M18 48 C30 37 47 36 60 42 C68 33 83 35 90 47 Z" fill="url(#dSkyMoonCloud)"/>
                            <path d="M92 50 C104 38 119 38 131 44 C140 36 155 39 164 50 Z" fill="url(#dSkyMoonCloud)"/>
                        </g>
                    </svg>

                    <!-- Left: Dynamic Time Greeting Box + User Name + Welcome Text + Company Profile -->
                    <div class="dash-welcome-left">
                        <div class="dash-greeting-row">
                            <div class="dash-greeting-icon-box" aria-hidden="true">
                                <!-- Morning: Plump Glowing Sun with Rays -->
                                <svg x-show="greetingKey === 'morning'" viewBox="0 0 48 48" fill="none">
                                    <defs>
                                        <radialGradient id="dgSunMorning" cx="42%" cy="38%" r="60%">
                                            <stop offset="0%" stop-color="#FFFDE7"/>
                                            <stop offset="45%" stop-color="#FDE047"/>
                                            <stop offset="100%" stop-color="#F59E0B"/>
                                        </radialGradient>
                                    </defs>
                                    <g fill="#FDE047">
                                        <path d="M24 3L26.8 10.5H21.2L24 3Z"/>
                                        <path d="M24 45L26.8 37.5H21.2L24 45Z"/>
                                        <path d="M3 24L10.5 21.2V26.8L3 24Z"/>
                                        <path d="M45 24L37.5 21.2V26.8L45 24Z"/>
                                        <path d="M9.15 9.15L16.3 12.6L12.6 16.3L9.15 9.15Z"/>
                                        <path d="M38.85 38.85L31.7 35.4L35.4 31.7L38.85 38.85Z"/>
                                        <path d="M38.85 9.15L35.4 16.3L31.7 12.6L38.85 9.15Z"/>
                                        <path d="M9.15 38.85L12.6 31.7L16.3 35.4L9.15 38.85Z"/>
                                    </g>
                                    <circle cx="24" cy="24" r="10.2" fill="url(#dgSunMorning)" stroke="#F59E0B" stroke-width="0.8"/>
                                </svg>
                                <!-- Afternoon: Radiant Sun Behind White Cloud -->
                                <svg x-show="greetingKey === 'afternoon'" style="display:none;" viewBox="0 0 48 48" fill="none">
                                    <defs>
                                        <radialGradient id="dgSunAfter" cx="40%" cy="35%" r="65%">
                                            <stop offset="0%" stop-color="#FFFDE7"/>
                                            <stop offset="48%" stop-color="#FDE047"/>
                                            <stop offset="100%" stop-color="#F59E0B"/>
                                        </radialGradient>
                                        <linearGradient id="dgCloudAfter" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" stop-color="#FFFFFF"/>
                                            <stop offset="78%" stop-color="#F1F5F9"/>
                                            <stop offset="100%" stop-color="#CBD5E1"/>
                                        </linearGradient>
                                    </defs>
                                    <g fill="#FDE047">
                                        <path d="M16 2.5L18.2 8.2H13.8L16 2.5Z"/>
                                        <path d="M2.5 16L8.2 13.8V18.2L2.5 16Z"/>
                                        <path d="M6.4 6.4L11.8 9.0L9.0 11.8L6.4 6.4Z"/>
                                        <path d="M25.6 6.4L23.0 11.8L20.2 9.0L25.6 6.4Z"/>
                                        <path d="M6.4 25.6L9.0 20.2L11.8 23.0L6.4 25.6Z"/>
                                    </g>
                                    <circle cx="16" cy="16" r="8.2" fill="url(#dgSunAfter)"/>
                                    <path d="M16 40H35.5C39.6 40 43 36.8 43 32.8C43 29.1 40.2 26.0 36.6 25.6C35.4 21.1 31.3 17.8 26.4 17.8C21.1 17.8 16.8 21.7 16.3 26.8C13.2 27.4 10.8 30.1 10.8 33.4C10.8 37.1 13.2 40 16 40Z" fill="url(#dgCloudAfter)"/>
                                </svg>
                                <!-- Evening: Bold Golden Crescent Moon + Twinkle Stars -->
                                <svg x-show="greetingKey === 'evening'" style="display:none;" viewBox="0 0 48 48" fill="none">
                                    <defs>
                                        <linearGradient id="dgMoonEve" x1="15%" y1="10%" x2="85%" y2="90%">
                                            <stop offset="0%" stop-color="#FFFDE7"/>
                                            <stop offset="45%" stop-color="#FDE047"/>
                                            <stop offset="100%" stop-color="#F59E0B"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M29.8 33.8C22.4 33.8 16.4 27.8 16.4 20.4C16.4 15.1 19.5 10.5 24 8.3C15.5 8.8 8.8 15.8 8.8 24.4C8.8 33.3 16 40.5 24.9 40.5C31.2 40.5 36.6 36.9 39.2 31.6C36.4 33 33.2 33.8 29.8 33.8Z" fill="url(#dgMoonEve)"/>
                                    <path d="M31 11L32.4 14.6L36 16L32.4 17.4L31 21L29.6 17.4L26 16L29.6 14.6L31 11Z" fill="#FEF08A"/>
                                    <path d="M38.5 20.5L39.4 22.8L41.7 23.7L39.4 24.6L38.5 26.9L37.6 24.6L35.3 23.7L37.6 22.8L38.5 20.5Z" fill="#FDE047"/>
                                </svg>
                                <!-- Night: Plump Glowing Golden Crescent Moon + Twinkle Stars -->
                                <svg x-show="greetingKey === 'night'" style="display:none;" viewBox="0 0 48 48" fill="none">
                                    <defs>
                                        <linearGradient id="dgMoonNight" x1="18%" y1="12%" x2="88%" y2="88%">
                                            <stop offset="0%" stop-color="#FFFDE7"/>
                                            <stop offset="45%" stop-color="#FDE047"/>
                                            <stop offset="100%" stop-color="#F59E0B"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M31.2 35.0C22.8 35.0 16.0 28.2 16.0 19.8C16.0 13.8 19.5 8.6 24.6 6.1C15.0 6.7 7.4 14.6 7.4 24.3C7.4 34.4 15.6 42.6 25.7 42.6C32.8 42.6 38.9 38.5 41.8 32.5C38.6 34.1 35.0 35.0 31.2 35.0Z" fill="url(#dgMoonNight)"/>
                                    <path d="M32.4 10.6L34.0 14.8L38.2 16.4L34.0 18.0L32.4 22.2L30.8 18.0L26.6 16.4L30.8 14.8L32.4 10.6Z" fill="#FEF08A"/>
                                    <path d="M39.2 21.0L40.0 23.1L42.1 23.9L40.0 24.7L39.2 26.8L38.4 24.7L36.3 23.9L38.4 23.1L39.2 21.0Z" fill="#FDE047"/>
                                </svg>
                            </div>
                            <span class="dash-greeting-vsep" aria-hidden="true"></span>
                            <div class="dash-greeting-text" role="heading" aria-level="1">
                                <span class="dash-greet-white">Good</span>
                                <span class="dash-greet-gold" x-text="greetingPeriod">{{ $serverGreetingState['period'] }}</span>
                                <svg class="dash-greet-arc" viewBox="0 0 180 12" fill="none" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="dGreetArcG" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" stop-color="#FDE047" stop-opacity="0"/>
                                            <stop offset="28%" stop-color="#FDE047" stop-opacity="0.95"/>
                                            <stop offset="72%" stop-color="#F59E0B" stop-opacity="0.88"/>
                                            <stop offset="100%" stop-color="#FDE047" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M6,9 Q92,1 174,9" stroke="url(#dGreetArcG)" stroke-width="2.6" stroke-linecap="round" fill="none"/>
                                </svg>
                            </div>
                        </div>

                        <div class="dash-client-name-row">
                            <span class="dash-user-avatar-circle" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
                            <span>{{ $clientDisplayName }}</span>
                        </div>

                        <p class="dash-welcome-sub">
                            Welcome to <strong style="color:#FFFFFF;font-weight:800;">{{ $firmTitle }}</strong>
                        </p>

                        <a href="{{ route('company.profile') }}" class="dash-company-btn">
                            <span class="dash-company-btn-ico"><i class="fa-solid fa-building"></i></span>
                            <span>Company Profile</span>
                            <i class="fa-solid fa-chevron-right text-xs text-[#062156]"></i>
                        </a>
                    </div>

                    <!-- Right: Enlarged 3D Desk Lamp & Fixed Large Glowing Icon Tiles -->
                    <div class="dash-welcome-stage" aria-hidden="true">
                        <div class="dash-lamp-backdrop-orb"></div>

                        <!-- 6 Fixed Non-Animating Glossy Icon Tiles Along Concentric Outer Arc -->
                        <span class="dash-float-badge dash-float-badge--tl" title="Procurement">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zM7.16 14.26l.04-.12L8.1 12h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0 0 20 3H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.45C4.52 14.37 5.48 16 7 16h12v-2H7.42c-.14 0-.25-.11-.26-.24z"/></svg>
                        </span>
                        <span class="dash-float-badge dash-float-badge--ml" title="Inventory & Supply">
                            <svg viewBox="0 0 24 24" fill="none">
                                <polygon points="12,2 16.5,4.4 12,6.8 7.5,4.4" fill="#FFFFFF"/>
                                <polygon points="7.5,4.4 12,6.8 12,11.6 7.5,9.2" fill="#E2E8F0"/>
                                <polygon points="16.5,4.4 12,6.8 12,11.6 16.5,9.2" fill="#CBD5E1"/>
                                <polygon points="6.5,11.2 11,13.6 6.5,16 2,13.6" fill="#FFFFFF"/>
                                <polygon points="2,13.6 6.5,16 6.5,20.8 2,18.4" fill="#E2E8F0"/>
                                <polygon points="11,13.6 6.5,16 6.5,20.8 11,18.4" fill="#CBD5E1"/>
                                <polygon points="17.5,11.2 22,13.6 17.5,16 13,13.6" fill="#FFFFFF"/>
                                <polygon points="13,13.6 17.5,16 17.5,20.8 13,18.4" fill="#E2E8F0"/>
                                <polygon points="22,13.6 17.5,16 17.5,20.8 22,18.4" fill="#CBD5E1"/>
                            </svg>
                        </span>
                        <span class="dash-float-badge dash-float-badge--bl" title="Analytics">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="15" width="3.5" height="6" rx="1" fill="#FFFFFF"/>
                                <rect x="9.5" y="12" width="3.5" height="9" rx="1" fill="#FFFFFF"/>
                                <rect x="16" y="8" width="3.5" height="13" rx="1" fill="#FFFFFF"/>
                                <path d="M3 12L9.5 7.5L13.5 9.5L20 3.5M20 3.5H15.5M20 3.5V8" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="dash-float-badge dash-float-badge--tr" title="System Settings">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.06-.94l2.03-1.58a.49.49 0 0 0 .12-.61l-1.92-3.32a.49.49 0 0 0-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54a.484.484 0 0 0-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96a.49.49 0 0 0-.59.22L2.74 8.87a.48.48 0 0 0 .12.61l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58a.49.49 0 0 0-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6A3.6 3.6 0 1 1 12 8.4a3.6 3.6 0 0 1 0 7.2z"/></svg>
                        </span>
                        <span class="dash-float-badge dash-float-badge--mr" title="Departments & Staff">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        </span>
                        <span class="dash-float-badge dash-float-badge--br" title="Accounts & Finance">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <ellipse cx="12" cy="5.5" rx="7.5" ry="2.8"/>
                                <path d="M4.5 9.2v2.9c0 1.55 3.36 2.8 7.5 2.8s7.5-1.25 7.5-2.8V9.2c-1.6 1.1-4.35 1.75-7.5 1.75S6.1 10.3 4.5 9.2z"/>
                                <path d="M4.5 14.3v2.9c0 1.55 3.36 2.8 7.5 2.8s7.5-1.25 7.5-2.8v-2.9c-1.6 1.1-4.35 1.75-7.5 1.75s-5.9-.65-7.5-1.75z"/>
                            </svg>
                        </span>

                        <!-- Detailed 3D Desk Lamp SVG (Click Lamp or Pull Cord to Switch Day Glow / Night Theme) -->
                        <svg class="dash-lamp-svg" viewBox="32 34 156 188" width="166" height="172" fill="none" @click="toggleLight()">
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
                                <linearGradient id="dDomeGrad" x1="20%" y1="6%" x2="84%" y2="94%">
                                    <stop offset="0%" stop-color="#60A5FA"/>
                                    <stop offset="42%" stop-color="#1D4ED8"/>
                                    <stop offset="100%" stop-color="#061D56"/>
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
                 CONFIGURABLE 4 BOTTOM WIDGETS (2x2 GRID — STRICTLY MAX 4 BOXES)
                 ================================================================= -->
            @foreach(collect($bottomWidgets ?? [])->take(4)->chunk(2) as $rowIndex => $widgetRow)
                <div class="erp-dash-row" style="{{ $widgetRow->count() === 2 ? '' : 'grid-template-columns:1fr;' }}">
                    @foreach($widgetRow as $slotOffset => $widget)
                        @include('dashboard._widget_card', [
                            'widget' => $widget,
                            'slotIndex' => ($rowIndex * 2) + $slotOffset,
                        ])
                    @endforeach
                </div>
            @endforeach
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
                                        <i class="fa-solid fa-image"></i>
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
                greetingPeriod: @json($serverGreetingState['period']),
                greetingKey: @json($serverGreetingState['key']),
                weatherTemp: @json($serverGreetingState['temp']),
                weatherCond: @json($serverGreetingState['cond']),
                weatherIconKey: @json($serverGreetingState['icon_key']),
                weatherLiveLoaded: @json($serverGreetingState['is_live']),
                weatherEndpoint: @json(route('dashboard.weather')),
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
                    this.fetchLiveWeather();
                    setInterval(() => this.updateGreetingAndLightByPkt(false), 60000);
                    setInterval(() => this.fetchLiveWeather(), 300000);
                    this.animateCounters();
                },

                async fetchLiveWeather() {
                    try {
                        const res = await fetch(this.weatherEndpoint, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin'
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data && data.temp) {
                                this.weatherTemp = data.temp;
                                if (data.cond) this.weatherCond = data.cond;
                                if (data.icon_key) this.weatherIconKey = data.icon_key;
                                if (data.is_live) {
                                    this.weatherLiveLoaded = true;
                                    return;
                                }
                            }
                        }
                    } catch (_) {}

                    try {
                        const direct = await fetch('https://api.open-meteo.com/v1/forecast?latitude=24.8607&longitude=67.0011&current=temperature_2m,weather_code,is_day&timezone=Asia%2FKarachi');
                        if (!direct.ok) return;
                        const json = await direct.json();
                        const cur = json && json.current;
                        if (!cur || typeof cur.temperature_2m === 'undefined') return;
                        const tempC = Math.round(Number(cur.temperature_2m));
                        const code = Number(cur.weather_code || 0);
                        const isDay = Number(cur.is_day || 0) === 1;
                        let cond = isDay ? 'Partly Cloudy' : 'Clear Night';
                        let iconKey = isDay ? 'partly_cloudy_day' : 'clear_night';
                        if (code === 0) { cond = isDay ? 'Sunny' : 'Clear Night'; iconKey = isDay ? 'clear_day' : 'clear_night'; }
                        else if (code === 1) { cond = isDay ? 'Mainly Clear' : 'Mostly Clear'; iconKey = isDay ? 'partly_cloudy_day' : 'partly_cloudy_night'; }
                        else if (code === 2) { cond = 'Partly Cloudy'; iconKey = isDay ? 'partly_cloudy_day' : 'partly_cloudy_night'; }
                        else if (code === 3) { cond = 'Cloudy'; iconKey = 'cloudy'; }
                        else if (code === 45 || code === 48) { cond = 'Foggy'; iconKey = 'fog'; }
                        else if ([51,53,55,56,57].includes(code)) { cond = 'Light Drizzle'; iconKey = 'rain'; }
                        else if ([61,63,65,66,67,80,81,82].includes(code)) { cond = 'Rainy'; iconKey = 'rain'; }
                        else if ([95,96,99].includes(code)) { cond = 'Thunderstorm'; iconKey = 'thunder'; }
                        this.weatherTemp = `${tempC}°C`;
                        this.weatherCond = cond;
                        this.weatherIconKey = iconKey;
                        this.weatherLiveLoaded = true;
                    } catch (_) { /* keep cached/fallback weather */ }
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
                        this.greetingPeriod = 'Morning';
                        this.greetingKey = 'morning';
                        if (!this.weatherLiveLoaded) {
                            this.weatherTemp = '28°C';
                            this.weatherCond = 'Sunny';
                            this.weatherIconKey = 'clear_day';
                        }
                        this.greetingIcon = 'fa-sun';
                    } else if (hr >= 12 && hr < 17) {
                        this.greeting = 'Good Afternoon';
                        this.greetingPeriod = 'Afternoon';
                        this.greetingKey = 'afternoon';
                        if (!this.weatherLiveLoaded) {
                            this.weatherTemp = '32°C';
                            this.weatherCond = 'Partly Cloudy';
                            this.weatherIconKey = 'partly_cloudy_day';
                        }
                        this.greetingIcon = 'fa-sun';
                    } else if (hr >= 17 && hr < 21) {
                        this.greeting = 'Good Evening';
                        this.greetingPeriod = 'Evening';
                        this.greetingKey = 'evening';
                        if (!this.weatherLiveLoaded) {
                            this.weatherTemp = '26°C';
                            this.weatherCond = 'Partly Cloudy';
                            this.weatherIconKey = 'partly_cloudy_night';
                        }
                        this.greetingIcon = 'fa-moon';
                    } else {
                        this.greeting = 'Good Night';
                        this.greetingPeriod = 'Night';
                        this.greetingKey = 'night';
                        if (!this.weatherLiveLoaded) {
                            this.weatherTemp = '24°C';
                            this.weatherCond = 'Clear Night';
                            this.weatherIconKey = 'clear_night';
                        }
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
                        window.erpPopup.warning('Keep at least one Quick Access button.');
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
                            window.erpPopup.success('Quick Access buttons updated successfully!');
                        } else {
                            window.erpPopup.warning(data.message || 'Unable to save Quick Access buttons.');
                        }
                    } catch (e) {
                        window.erpPopup.warning('Network error saving Quick Access settings.');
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
                            window.erpPopup.info('Quick Access restored to default shortcuts.');
                        }
                    } finally {
                        this.saving = false;
                    }
                },
            };
        }
    </script>
</x-app-layout>
