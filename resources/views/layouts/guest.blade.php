<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Al-Madina Enterprises | ERP — Sign In</title>

        <!-- Inter Font Family (Strict No Italic Standard) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Tailwind Play CDN -->
        <script src="https://cdn.tailwindcss.com"></script>

        <style>
            *, *::before, *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
                font-style: normal !important;
            }

            .hidden {
                display: none !important;
            }

            html, body {
                font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                min-height: 100vh;
                width: 100%;
                overflow-x: hidden;
                color: #ffffff;
                background-color: #021134;
            }

            /* =========================================================
               1. MASTER FULL-SCREEN NAVY BACKGROUND (LIGHT ON vs OFF)
               ========================================================= */
            body.portal-body {
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 100vh;
                background:
                    radial-gradient(ellipse 68% 72% at 29% 50%, rgba(16, 102, 224, 0.48) 0%, rgba(7, 48, 124, 0.28) 46%, transparent 74%),
                    radial-gradient(ellipse 56% 68% at 75% 50%, rgba(8, 76, 188, 0.30) 0%, transparent 72%),
                    linear-gradient(180deg, #031a4a 0%, #021238 56%, #010a24 100%);
                transition: background 0.45s ease;
            }

            body.portal-body.lamp-off {
                background:
                    radial-gradient(ellipse 62% 64% at 29% 50%, rgba(9, 58, 142, 0.22) 0%, rgba(4, 24, 68, 0.14) 48%, transparent 74%),
                    radial-gradient(ellipse 52% 62% at 75% 50%, rgba(7, 56, 145, 0.22) 0%, transparent 72%),
                    linear-gradient(180deg, #021337 0%, #010d28 58%, #01071a 100%);
            }

            /* Soft ambient screen sheen that brightens when lamp is ON */
            .ambient-room-glow {
                position: fixed;
                inset: 0;
                pointer-events: none;
                z-index: 1;
                background:
                    radial-gradient(circle 480px at 31% 46%, rgba(255, 165, 35, 0.15) 0%, rgba(25, 145, 255, 0.16) 42%, transparent 76%);
                opacity: 1;
                transition: opacity 0.45s ease;
            }
            body.lamp-off .ambient-room-glow {
                opacity: 0;
            }

            /* =========================================================
               2. FIXED 3D GLOSSY ROYAL BLUE TOP HEADER BAR
               ========================================================= */
            .login-topbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 50;
                height: 66px;
                padding: 0 32px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                background: linear-gradient(180deg,
                    rgba(18, 108, 226, 0.96) 0%,
                    rgba(8, 70, 178, 0.97) 52%,
                    rgba(4, 42, 118, 0.98) 100%);
                border-bottom: 2px solid #30cdff;
                border-bottom-left-radius: 26px;
                border-bottom-right-radius: 26px;
                box-shadow:
                    0 5px 26px rgba(0, 180, 255, 0.50),
                    0 2px 10px rgba(0, 0, 0, 0.48),
                    inset 0 1px 0 rgba(186, 230, 253, 0.62),
                    inset 0 -3px 10px rgba(56, 189, 248, 0.40);
                backdrop-filter: blur(12px);
            }

            /* Center specular edge glint along bottom of topbar */
            .login-topbar::after {
                content: '';
                position: absolute;
                bottom: -2px;
                left: 28%;
                right: 28%;
                height: 3px;
                background: linear-gradient(90deg, transparent, #7dd3fc, #ffffff, #7dd3fc, transparent);
                border-radius: 999px;
                filter: blur(0.4px);
                pointer-events: none;
            }

            .topbar-brand-group {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .ame-logo-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: #ffffff;
                border-radius: 10px;
                padding: 5px 11px;
                box-shadow: 0 2px 8px rgba(0, 15, 50, 0.35), inset 0 1px 0 #ffffff;
                flex-shrink: 0;
            }
            .ame-logo-badge--header {
                height: 40px;
            }
            .ame-logo-badge--header img {
                height: 27px;
                width: auto;
                display: block;
                object-fit: contain;
            }

            .topbar-title-text {
                font-size: 21px;
                font-weight: 700;
                color: #ffffff;
                letter-spacing: -0.015em;
                display: flex;
                align-items: center;
                gap: 12px;
                text-shadow: 0 1px 4px rgba(0, 12, 48, 0.55);
            }

            .topbar-divider {
                width: 1.5px;
                height: 22px;
                background: rgba(186, 230, 253, 0.72);
                border-radius: 2px;
            }

            .topbar-datetime-group {
                display: flex;
                align-items: center;
                gap: 15px;
                font-size: 14.5px;
                font-weight: 700;
                color: #ffffff;
                text-shadow: 0 1px 3px rgba(0, 12, 48, 0.5);
            }

            .topbar-dt-item {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                white-space: nowrap;
            }

            /* =========================================================
               3. MAIN TWO-COLUMN STAGE (LAMP + LOGIN CARD)
               ========================================================= */
            .login-stage {
                position: relative;
                z-index: 20;
                flex: 1;
                width: 100%;
                max-width: 1360px;
                margin: 0 auto;
                padding: 78px 34px 66px;
                display: grid;
                grid-template-columns: minmax(430px, 1.06fr) minmax(420px, 530px);
                align-items: center;
                justify-content: space-between;
                gap: 44px;
            }

            /* =========================================================
               4. LEFT SHOWCASE: ORBITAL 3D ICONS + INTERACTIVE DESK LAMP
               ========================================================= */
            .lamp-showcase {
                position: relative;
                width: 100%;
                max-width: 600px;
                height: 550px;
                margin: 0 auto;
                display: flex;
                align-items: center;
                justify-content: center;
                user-select: none;
            }

            /* Circular Luminous Backdrop Sphere Behind Lamp */
            .lamp-back-sphere {
                position: absolute;
                top: 106px;
                left: 50%;
                transform: translateX(-50%);
                width: 312px;
                height: 312px;
                border-radius: 9999px;
                background: radial-gradient(circle at 50% 48%,
                    rgba(56, 189, 248, 0.44) 0%,
                    rgba(14, 118, 255, 0.52) 48%,
                    rgba(8, 62, 174, 0.34) 78%,
                    rgba(5, 36, 108, 0.14) 100%);
                border: 1.5px solid rgba(110, 210, 255, 0.52);
                box-shadow:
                    0 0 75px rgba(14, 175, 255, 0.48),
                    inset 0 0 42px rgba(96, 205, 255, 0.35);
                transition: all 0.42s ease;
                z-index: 2;
            }

            body.lamp-off .lamp-back-sphere {
                background: radial-gradient(circle at 50% 48%,
                    rgba(14, 65, 148, 0.24) 0%,
                    rgba(7, 38, 102, 0.28) 65%,
                    rgba(3, 20, 62, 0.18) 100%);
                border-color: rgba(56, 189, 248, 0.18);
                box-shadow:
                    0 0 28px rgba(13, 71, 161, 0.20),
                    inset 0 0 24px rgba(14, 165, 233, 0.10);
            }

            /* Thin orbital arc ring connecting the 7 surrounding tiles */
            .lamp-orbit-ring {
                position: absolute;
                top: 46px;
                left: 50%;
                transform: translateX(-50%);
                width: 446px;
                height: 446px;
                border-radius: 9999px;
                border: 1.2px solid rgba(82, 200, 255, 0.26);
                mask-image: linear-gradient(180deg, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 0.92) 64%, transparent 82%);
                -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 0.92) 64%, transparent 82%);
                pointer-events: none;
                transition: opacity 0.42s ease;
                z-index: 1;
            }

            body.lamp-off .lamp-orbit-ring {
                border-color: rgba(56, 189, 248, 0.10);
            }

            /* 7 Surrounding 3D Glossy Neon Square Icon Tiles */
            .orbit-tile {
                position: absolute;
                width: 66px;
                height: 66px;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(145deg, rgba(24, 102, 218, 0.90) 0%, rgba(6, 38, 108, 0.96) 100%);
                border: 1.5px solid rgba(105, 216, 255, 0.95);
                box-shadow:
                    0 0 24px rgba(0, 184, 255, 0.62),
                    0 10px 22px rgba(0, 8, 28, 0.68),
                    inset 0 2px 3px rgba(255, 255, 255, 0.65);
                color: #ffffff;
                z-index: 6;
                transition: all 0.42s ease, transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
            }

            /* Top glossy crescent highlight inside each icon tile */
            .orbit-tile::before {
                content: '';
                position: absolute;
                top: 2px;
                left: 7px;
                right: 7px;
                height: 18px;
                border-radius: 11px 11px 28px 28px;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.42) 0%, rgba(255, 255, 255, 0) 100%);
                pointer-events: none;
            }

            .orbit-tile:hover {
                transform: translateY(-4px) scale(1.06);
                box-shadow:
                    0 0 28px rgba(56, 189, 248, 0.85),
                    0 14px 26px rgba(0, 10, 35, 0.72),
                    inset 0 2px 3px rgba(255, 255, 255, 0.80);
            }

            /* Dim state for the 7 icons when Light is OFF */
            body.lamp-off .orbit-tile {
                background: linear-gradient(145deg, rgba(12, 48, 114, 0.84) 0%, rgba(4, 22, 66, 0.94) 100%);
                border-color: rgba(48, 148, 225, 0.42);
                box-shadow:
                    0 0 10px rgba(0, 110, 210, 0.24),
                    0 8px 16px rgba(0, 5, 20, 0.65),
                    inset 0 1px 1px rgba(186, 230, 253, 0.24);
                color: #b7cae4;
            }

            /* Symmetrical arc placement around lamp SVG */
            .tile-top        { top: 12px;  left: calc(50% - 33px); }
            .tile-upper-l    { top: 72px;  left: calc(50% - 165px); }
            .tile-upper-r    { top: 72px;  left: calc(50% + 99px); }
            .tile-mid-l      { top: 178px; left: calc(50% - 236px); }
            .tile-mid-r      { top: 178px; left: calc(50% + 170px); }
            .tile-bot-l      { top: 294px; left: calc(50% - 254px); }
            .tile-bot-r      { top: 294px; left: calc(50% + 188px); }

            /* Lamp SVG container centered inside showcase */
            .lamp-svg-stage {
                position: relative;
                z-index: 8;
                width: 430px;
                height: 500px;
                margin-top: 34px;
            }

            /* Accessible Native Button Overlay Positioned Directly Over Pull Cord & Orange Ring */
            .lamp-cord-btn {
                position: absolute;
                left: 51%;
                top: 43%;
                width: 64px;
                height: 128px;
                background: transparent;
                border: none;
                cursor: pointer;
                z-index: 20;
                border-radius: 14px;
            }
            .lamp-cord-btn:focus-visible {
                outline: 2px solid #38bdf8;
                outline-offset: 2px;
            }

            #pullCordGroup {
                transition: transform 0.26s cubic-bezier(0.34, 1.56, 0.64, 1);
                transform-origin: 222px 210px;
            }
            .lamp-showcase:has(.lamp-cord-btn:hover) #pullCordGroup {
                filter: drop-shadow(0 0 10px rgba(251, 146, 60, 0.92));
            }
            #pullCordGroup.cord-pulled {
                transform: translateY(15px);
            }

            /* Smooth Lighting State Transitions Inside Lamp SVG */
            #lampWarmCone,
            #lampBaseOrangePool,
            #lampBulbGlow,
            #lampHoodAmbientGlow,
            #lampInnerWarmMesh {
                transition: opacity 0.40s ease;
            }

            body.lamp-off #lampWarmCone,
            body.lamp-off #lampBaseOrangePool,
            body.lamp-off #lampBulbGlow,
            body.lamp-off #lampHoodAmbientGlow,
            body.lamp-off #lampInnerWarmMesh {
                opacity: 0 !important;
            }

            #lampBulbOff {
                opacity: 0;
                transition: opacity 0.35s ease;
            }
            body.lamp-off #lampBulbOff {
                opacity: 1;
            }

            #lampBulbOn {
                opacity: 1;
                transition: opacity 0.35s ease;
            }
            body.lamp-off #lampBulbOn {
                opacity: 0;
            }

            #lampBaseNeonGlow {
                transition: opacity 0.42s ease;
                opacity: 1;
            }
            body.lamp-off #lampBaseNeonGlow {
                opacity: 0.46;
            }

            /* =========================================================
               5. RIGHT COLUMN: 3D GLOSSY NEON LOGIN CARD
               ========================================================= */
            .neon-login-card {
                position: relative;
                width: 100%;
                max-width: 526px;
                margin: 0 auto;
                border-radius: 28px;
                padding: 30px 34px 32px;
                background: linear-gradient(165deg,
                    rgba(6, 36, 98, 0.94) 0%,
                    rgba(3, 22, 68, 0.96) 55%,
                    rgba(2, 14, 46, 0.97) 100%);
                border: 2px solid #26b4ff;
                box-shadow:
                    0 0 38px rgba(0, 166, 255, 0.46),
                    0 24px 52px rgba(0, 4, 18, 0.80),
                    inset 0 0 28px rgba(24, 142, 255, 0.24);
                backdrop-filter: blur(22px);
                -webkit-backdrop-filter: blur(22px);
                transition: box-shadow 0.42s ease, border-color 0.42s ease;
            }

            body.lamp-off .neon-login-card {
                border-color: #1994e8;
                box-shadow:
                    0 0 26px rgba(0, 138, 240, 0.32),
                    0 24px 52px rgba(0, 4, 18, 0.86),
                    inset 0 0 22px rgba(14, 114, 232, 0.18);
            }

            /* Bright specular edge flares matching mockup */
            .neon-login-card::before {
                content: '';
                position: absolute;
                top: -2px;
                left: 14%;
                right: 14%;
                height: 3.5px;
                background: linear-gradient(90deg, transparent, #38bdf8, #ffffff, #38bdf8, transparent);
                border-radius: 999px;
                box-shadow: 0 0 12px rgba(125, 211, 252, 0.85);
                pointer-events: none;
            }

            .neon-login-card::after {
                content: '';
                position: absolute;
                top: 18%;
                bottom: 18%;
                right: -2px;
                width: 3.5px;
                background: linear-gradient(180deg, transparent, #38bdf8, #ffffff, #38bdf8, transparent);
                border-radius: 999px;
                box-shadow: 0 0 12px rgba(125, 211, 252, 0.85);
                pointer-events: none;
            }

            /* Fallback clean styles for sub-pages (forgot-password, reset-password, etc.) */
            .neon-login-card label.text-gray-700,
            .neon-login-card .text-gray-600 {
                color: #e2e8f0 !important;
            }

            /* Light Ice-Blue Glossy Inputs Matching Mockup */
            .erp-login-input {
                width: 100%;
                height: 46px;
                background: linear-gradient(180deg, #fafdff 0%, #ebf3ff 100%);
                border: 1.5px solid #8ac7ff;
                border-radius: 12px;
                padding: 0 44px 0 44px;
                color: #0b1e46;
                font-size: 14.5px;
                font-weight: 500;
                outline: none;
                box-shadow:
                    0 0 14px rgba(41, 182, 246, 0.24),
                    inset 0 1px 2px rgba(13, 71, 161, 0.08);
                transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            }

            .erp-login-input::placeholder {
                color: #465a78;
                font-weight: 500;
                opacity: 0.94;
            }

            .erp-login-input:focus {
                background: #ffffff;
                border-color: #29b6f6;
                box-shadow:
                    0 0 0 3px rgba(41, 182, 246, 0.36),
                    0 0 20px rgba(0, 174, 255, 0.48);
            }

            /* 3D Royal Blue Beveled Login Button */
            .erp-signin-btn {
                width: 100%;
                height: 50px;
                border-radius: 13px;
                border: 1.5px solid #67c4ff;
                background: linear-gradient(180deg, #2a97ff 0%, #096aeb 50%, #044bb9 100%);
                color: #ffffff;
                font-size: 16.5px;
                font-weight: 700;
                letter-spacing: -0.01em;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                cursor: pointer;
                box-shadow:
                    0 7px 24px rgba(8, 134, 255, 0.58),
                    0 2px 6px rgba(0, 12, 42, 0.60),
                    inset 0 1.5px 1px rgba(255, 255, 255, 0.60),
                    inset 0 -3px 6px rgba(2, 32, 96, 0.55);
                transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.2s ease, filter 0.2s ease;
            }

            .erp-signin-btn:hover {
                transform: translateY(-2px);
                filter: brightness(1.06);
                box-shadow:
                    0 9px 30px rgba(41, 182, 246, 0.78),
                    0 4px 10px rgba(0, 12, 42, 0.65),
                    inset 0 1.5px 1px rgba(255, 255, 255, 0.75);
            }

            .erp-signin-btn:active {
                transform: translateY(1px);
            }

            /* Remember Me White Checkbox */
            .erp-remember-checkbox {
                appearance: none;
                -webkit-appearance: none;
                width: 17px;
                height: 17px;
                border-radius: 4px;
                background: #ffffff;
                border: 1.5px solid #bae6fd;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                position: relative;
                transition: all 0.15s ease;
                box-shadow: 0 1px 4px rgba(0, 10, 35, 0.45);
            }

            .erp-remember-checkbox:checked {
                background: #0866d9;
                border-color: #7dd3fc;
            }

            .erp-remember-checkbox:checked::after {
                content: '';
                width: 5px;
                height: 9px;
                border: solid #ffffff;
                border-width: 0 2px 2px 0;
                transform: rotate(42deg);
                margin-bottom: 1.5px;
            }

            /* =========================================================
               6. BOTTOM GLOSSY CURVED BLUE & WHITE LAYERED WAVES
               ========================================================= */
            .bottom-wave-layer {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                height: 152px;
                pointer-events: none;
                z-index: 10;
                overflow: hidden;
            }

            .bottom-wave-layer svg {
                width: 100%;
                height: 100%;
                display: block;
            }

            /* Responsive Breakpoints */
            @media (max-width: 1060px) {
                .login-stage {
                    grid-template-columns: 1fr;
                    gap: 18px;
                    padding: 82px 20px 96px;
                    justify-content: center;
                }
                .lamp-showcase {
                    transform: scale(0.84);
                    height: 440px;
                    margin-bottom: -24px;
                }
            }

            @media (max-width: 640px) {
                .login-topbar {
                    padding: 0 14px;
                    height: 58px;
                    border-bottom-left-radius: 16px;
                    border-bottom-right-radius: 16px;
                }
                .topbar-title-text {
                    font-size: 14px;
                    gap: 7px;
                }
                .ame-logo-badge--header {
                    height: 32px;
                    padding: 4px 8px;
                }
                .ame-logo-badge--header img {
                    height: 20px;
                }
                .topbar-datetime-group {
                    gap: 8px;
                    font-size: 11px;
                }
                .topbar-dt-date-hide-xs {
                    display: none;
                }
                .lamp-showcase {
                    transform: scale(0.68);
                    height: 340px;
                    margin-top: -26px;
                    margin-bottom: -48px;
                }
                .neon-login-card {
                    padding: 22px 18px 24px;
                    border-radius: 22px;
                }
            }
        </style>
    </head>
    <body class="portal-body lamp-lit" id="portalBody">
        <!-- Soft Dynamic Room Glow -->
        <div class="ambient-room-glow"></div>

        <!-- =========================================================
             TOP GLOSSY ROYAL BLUE BAR (FIXED FULL WIDTH)
             ========================================================= -->
        <header class="login-topbar">
            <a href="{{ route('login') }}" class="topbar-brand-group" style="text-decoration:none;">
                <span class="ame-logo-badge ame-logo-badge--header">
                    <img src="{{ asset('images/ame-logo.png') }}" alt="AME Logo">
                </span>
                <span class="topbar-title-text">
                    <span>Al-Madina Enterprises</span>
                    <span class="topbar-divider"></span>
                    <span>ERP</span>
                </span>
            </a>

            <div class="topbar-datetime-group">
                <!-- Live Date (Asia/Karachi) -->
                <span class="topbar-dt-item topbar-dt-date-hide-xs">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 1px 2px rgba(0,0,0,0.35));">
                        <rect x="3" y="4" width="18" height="17" rx="3"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                        <rect x="7" y="13" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="11" y="13" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="15" y="13" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="7" y="16.5" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                        <rect x="11" y="16.5" width="2" height="2" fill="#ffffff" stroke="none"></rect>
                    </svg>
                    <span id="liveDateText">{{ now('Asia/Karachi')->format('l, d F Y') }}</span>
                </span>

                <span class="topbar-divider topbar-dt-date-hide-xs"></span>

                <!-- Live Digital Clock (12-Hour Asia/Karachi, No PKT Text) -->
                <span class="topbar-dt-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="filter: drop-shadow(0 1px 2px rgba(0,0,0,0.35));">
                        <circle cx="12" cy="12" r="9.5"></circle>
                        <polyline points="12 6.8 12 12 15.6 13.8"></polyline>
                    </svg>
                    <span id="liveTimeText">{{ now('Asia/Karachi')->format('h:i A') }}</span>
                </span>
            </div>
        </header>

        <!-- =========================================================
             MAIN CENTER TWO-COLUMN STAGE
             ========================================================= -->
        <main class="login-stage">

            <!-- LEFT SIDE: INTERACTIVE 3D DESK LAMP & 7 SURROUNDING BUSINESS ICONS -->
            <section class="lamp-showcase" aria-label="Interactive 3D Desk Lamp">
                <!-- Orbital Ring & Circular Glowing Backdrop Sphere -->
                <div class="lamp-orbit-ring"></div>
                <div class="lamp-back-sphere"></div>

                <!-- 1. Bottom-Left: Users / Employees -->
                <div class="orbit-tile tile-bot-l" title="Users & Employees">
                    <svg width="45" height="45" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12.2a3.1 3.1 0 1 0 0-6.2 3.1 3.1 0 0 0 0 6.2zm0 1.6c-2.6 0-5.1 1.3-5.1 3.2v1.3c0 .4.3.7.7.7h8.8c.4 0 .7-.3.7-.7V17c0-1.9-2.5-3.2-5.1-3.2zm-6.1-2.5a2.3 2.3 0 1 0 0-4.6 2.3 2.3 0 0 0 0 4.6zm.1 1.5c-2.1 0-4 1-4 2.5v1c0 .3.3.6.6.6h3.2c-.1-.4-.2-.8-.2-1.3 0-1 .4-1.9 1.1-2.7-.2-.1-.5-.1-.7-.1zm12.1-1.5a2.3 2.3 0 1 0 0-4.6 2.3 2.3 0 0 0 0 4.6zm-.1 1.5c-.2 0-.5 0-.7.1.7.8 1.1 1.7 1.1 2.7 0 .5-.1.9-.2 1.3h3.2c.3 0 .6-.3.6-.6v-1c0-1.5-1.9-2.5-4-2.5z"/>
                    </svg>
                </div>

                <!-- 2. Mid-Left: Settings / Dual Gears -->
                <div class="orbit-tile tile-mid-l" title="System Configuration">
                    <svg width="46" height="46" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M10.1 8.4l.4-1.4c.1-.3.4-.5.7-.5h1.6c.3 0 .6.2.7.5l.4 1.4c.4.1.7.3 1 .5l1.3-.7c.3-.2.7-.1.9.1l1.1 1.1c.2.2.3.6.1.9l-.7 1.3c.2.3.4.6.5 1l1.4.4c.3.1.5.4.5.7v1.6c0 .3-.2.6-.5.7l-1.4.4c-.1.4-.3.7-.5 1l.7 1.3c.2.3.1.7-.1.9l-1.1 1.1c-.2.2-.6.3-.9.1l-1.3-.7c-.3.2-.6.4-1 .5l-.4 1.4c-.1.3-.4.5-.7.5h-1.6c-.3 0-.6-.2-.7-.5l-.4-1.4c-.4-.1-.7-.3-1-.5l-1.3.7c-.3.2-.7.1-.9-.1L6.7 19c-.2-.2-.3-.6-.1-.9l.7-1.3c-.2-.3-.4-.6-.5-1l-1.4-.4c-.3-.1-.5-.4-.5-.7v-1.6c0-.3.2-.6.5-.7l1.4-.4c.1-.4.3-.7.5-1l-.7-1.3c-.2-.3-.1-.7.1-.9l1.1-1.1c.2-.2.6-.3.9-.1l1.3.7c.3-.2.7-.4 1-.5zM12 16.2a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4z" transform="translate(-1.8 1.2) scale(0.86)"/>
                        <path d="M10.1 8.4l.4-1.4c.1-.3.4-.5.7-.5h1.6c.3 0 .6.2.7.5l.4 1.4c.4.1.7.3 1 .5l1.3-.7c.3-.2.7-.1.9.1l1.1 1.1c.2.2.3.6.1.9l-.7 1.3c.2.3.4.6.5 1l1.4.4c.3.1.5.4.5.7v1.6c0 .3-.2.6-.5.7l-1.4.4c-.1.4-.3.7-.5 1l.7 1.3c.2.3.1.7-.1.9l-1.1 1.1c-.2.2-.6.3-.9.1l-1.3-.7c-.3.2-.6.4-1 .5l-.4 1.4c-.1.3-.4.5-.7.5h-1.6c-.3 0-.6-.2-.7-.5l-.4-1.4c-.4-.1-.7-.3-1-.5l-1.3.7c-.3.2-.7.1-.9-.1L6.7 19c-.2-.2-.3-.6-.1-.9l.7-1.3c-.2-.3-.4-.6-.5-1l-1.4-.4c-.3-.1-.5-.4-.5-.7v-1.6c0-.3.2-.6.5-.7l1.4-.4c.1-.4.3-.7.5-1l-.7-1.3c-.2-.3-.1-.7.1-.9l1.1-1.1c.2-.2.6-.3.9-.1l1.3.7c.3-.2.7-.4 1-.5zM12 16.2a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4z" transform="translate(8.5 1.2) scale(0.56)"/>
                    </svg>
                </div>

                <!-- 3. Upper-Left: Procurement / Shopping Cart -->
                <div class="orbit-tile tile-upper-l" title="Procurement & Purchases">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9.2" cy="19.5" r="1.5" fill="currentColor" stroke="none"></circle>
                        <circle cx="17.8" cy="19.5" r="1.5" fill="currentColor" stroke="none"></circle>
                        <path d="M2.5 4.2h2.8l2.2 10.6a1.4 1.4 0 0 0 1.4 1.1h8.8a1.4 1.4 0 0 0 1.35-1.05l1.55-5.9H6.2"></path>
                        <line x1="9.2" y1="8.9" x2="8.8" y2="14"></line>
                        <line x1="13" y1="8.9" x2="13" y2="14"></line>
                        <line x1="16.8" y1="8.9" x2="17.1" y2="14"></line>
                        <line x1="7" y1="11.4" x2="19.2" y2="11.4"></line>
                    </svg>
                </div>

                <!-- 4. Top Center: Inventory / Stacked 3D Isometric Cubes -->
                <div class="orbit-tile tile-top" title="Inventory & Supply">
                    <svg width="46" height="46" viewBox="0 0 24 24" fill="none">
                        <polygon points="12,2.4 16,4.6 12,6.8 8,4.6" fill="#ffffff" fill-opacity="0.98"/>
                        <polygon points="8,4.6 12,6.8 12,11.1 8,8.9" fill="#ffffff" fill-opacity="0.84"/>
                        <polygon points="16,4.6 12,6.8 12,11.1 16,8.9" fill="#ffffff" fill-opacity="0.66"/>
                        <polygon points="7.5,10.5 11.5,12.7 7.5,14.9 3.5,12.7" fill="#ffffff" fill-opacity="0.98"/>
                        <polygon points="3.5,12.7 7.5,14.9 7.5,19.4 3.5,17.2" fill="#ffffff" fill-opacity="0.84"/>
                        <polygon points="11.5,12.7 7.5,14.9 7.5,19.4 11.5,17.2" fill="#ffffff" fill-opacity="0.64"/>
                        <polygon points="16.5,10.5 20.5,12.7 16.5,14.9 12.5,12.7" fill="#ffffff" fill-opacity="0.98"/>
                        <polygon points="12.5,12.7 16.5,14.9 16.5,19.4 12.5,17.2" fill="#ffffff" fill-opacity="0.84"/>
                        <polygon points="20.5,12.7 16.5,14.9 16.5,19.4 20.5,17.2" fill="#ffffff" fill-opacity="0.64"/>
                    </svg>
                </div>

                <!-- 5. Upper-Right: Checklist / Tender Tasks -->
                <div class="orbit-tile tile-upper-r" title="Tenders & Tasks">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 4.5H7.2A2.2 2.2 0 0 0 5 6.7v11.6a2.2 2.2 0 0 0 2.2 2.2h9.6a2.2 2.2 0 0 0 2.2-2.2V6.7a2.2 2.2 0 0 0-2.2-2.2H15"></path>
                        <rect x="9" y="2.8" width="6" height="3.2" rx="1"></rect>
                        <polyline points="8.8 12.8 11 15 15.6 10.2" stroke-width="2.2"></polyline>
                    </svg>
                </div>

                <!-- 6. Mid-Right: Reports & Analytics -->
                <div class="orbit-tile tile-mid-r" title="Reports & Analytics">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="currentColor">
                        <rect x="4" y="14" width="3.4" height="6" rx="0.8"></rect>
                        <rect x="10.2" y="11" width="3.4" height="9" rx="0.8"></rect>
                        <rect x="16.4" y="8" width="3.4" height="12" rx="0.8"></rect>
                        <path d="M4.2 10.2C8.4 9.5 13 7.6 17.5 4.4l-.8-1.1 3.7-.3-.9 3.6-.9-1.1c-4.7 3.4-9.5 5.4-14.2 6.1l-.2-1.4z"></path>
                    </svg>
                </div>

                <!-- 7. Bottom-Right: Database / Financial Coin Stacks -->
                <div class="orbit-tile tile-bot-r" title="Treasury & Accounts">
                    <svg width="45" height="45" viewBox="0 0 24 24" fill="currentColor">
                        <ellipse cx="8.6" cy="5.8" rx="4.7" ry="1.8" fill-opacity="0.98"/>
                        <path d="M3.9 7.3v2.2c0 1 2.1 1.8 4.7 1.8s4.7-.8 4.7-1.8V7.3c-1 .7-2.7 1.1-4.7 1.1s-3.7-.4-4.7-1.1z" fill-opacity="0.88"/>
                        <path d="M3.9 10.8V13c0 1 2.1 1.8 4.7 1.8s4.7-.8 4.7-1.8v-2.2c-1 .7-2.7 1.1-4.7 1.1s-3.7-.4-4.7-1.1z" fill-opacity="0.88"/>
                        <path d="M3.9 14.3v2.2c0 1 2.1 1.8 4.7 1.8s4.7-.8 4.7-1.8v-2.2c-1 .7-2.7 1.1-4.7 1.1s-3.7-.4-4.7-1.1z" fill-opacity="0.88"/>
                        <ellipse cx="15.8" cy="10.2" rx="4.7" ry="1.8" fill="#103f91" stroke="#ffffff" stroke-width="0.6"/>
                        <ellipse cx="15.8" cy="10.2" rx="4.4" ry="1.5" fill-opacity="0.98"/>
                        <path d="M11.1 11.7v2.2c0 1 2.1 1.8 4.7 1.8s4.7-.8 4.7-1.8v-2.2c-1 .7-2.7 1.1-4.7 1.1s-3.7-.4-4.7-1.1z" fill-opacity="0.92"/>
                        <path d="M11.1 15.2v2.2c0 1 2.1 1.8 4.7 1.8s4.7-.8 4.7-1.8v-2.2c-1 .7-2.7 1.1-4.7 1.1s-3.7-.4-4.7-1.1z" fill-opacity="0.92"/>
                    </svg>
                </div>

                <!-- 3D ARTICULATED DESK LAMP SVG -->
                <div class="lamp-svg-stage">
                    <button type="button"
                            id="lampPullTrigger"
                            class="lamp-cord-btn"
                            aria-pressed="true"
                            aria-label="Pull cord to toggle desk lamp light on or off"
                            title="Pull cord to switch lamp ON / OFF"
                            onclick="toggleLampState()"></button>

                    <svg viewBox="0 0 420 500" width="100%" height="100%" fill="none" xmlns="http://www.w3.org/2000/svg" style="overflow: visible;">
                        <defs>
                            <!-- Glowing Base Ring Gradient -->
                            <linearGradient id="platformEdgeGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#0284c7"/>
                                <stop offset="22%" stop-color="#38bdf8"/>
                                <stop offset="50%" stop-color="#e8f9ff"/>
                                <stop offset="78%" stop-color="#38bdf8"/>
                                <stop offset="100%" stop-color="#0284c7"/>
                            </linearGradient>

                            <!-- Metallic Dark Plinth Gradient -->
                            <radialGradient id="platformTopGrad" cx="50%" cy="42%" r="60%">
                                <stop offset="0%" stop-color="#193a7a"/>
                                <stop offset="55%" stop-color="#081a44"/>
                                <stop offset="100%" stop-color="#030b20"/>
                            </radialGradient>

                            <!-- Raised Metallic Cylinder Side Wall Gradient -->
                            <linearGradient id="plinthCylinderGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#030c22"/>
                                <stop offset="30%" stop-color="#1b3a72"/>
                                <stop offset="50%" stop-color="#3b6ab4"/>
                                <stop offset="72%" stop-color="#132d5e"/>
                                <stop offset="100%" stop-color="#02091c"/>
                            </linearGradient>

                            <!-- Warm Light Cone Beneath Hood (Light ON) -->
                            <radialGradient id="warmConeGrad" cx="52%" cy="12%" r="76%">
                                <stop offset="0%" stop-color="#fff8d6" stop-opacity="0.96"/>
                                <stop offset="28%" stop-color="#ffb638" stop-opacity="0.72"/>
                                <stop offset="65%" stop-color="#ea760d" stop-opacity="0.28"/>
                                <stop offset="100%" stop-color="#c2410c" stop-opacity="0"/>
                            </radialGradient>

                            <!-- Base Platform Warm Orange Bounce Light (Light ON) -->
                            <radialGradient id="baseOrangePool" cx="52%" cy="50%" r="58%">
                                <stop offset="0%" stop-color="#ffdfa0" stop-opacity="0.96"/>
                                <stop offset="38%" stop-color="#fb923c" stop-opacity="0.72"/>
                                <stop offset="75%" stop-color="#ea580c" stop-opacity="0.24"/>
                                <stop offset="100%" stop-color="#ea580c" stop-opacity="0"/>
                            </radialGradient>

                            <!-- Dark Dome Outer Metallic Gradient -->
                            <linearGradient id="domeOuterGrad" x1="25%" y1="5%" x2="80%" y2="95%">
                                <stop offset="0%" stop-color="#4e678f"/>
                                <stop offset="26%" stop-color="#1d2f4d"/>
                                <stop offset="65%" stop-color="#0b162c"/>
                                <stop offset="100%" stop-color="#040a16"/>
                            </linearGradient>

                            <!-- Illuminated Inner Shade Reflector (Light ON) -->
                            <radialGradient id="innerDishOnGrad" cx="52%" cy="32%" r="64%">
                                <stop offset="0%" stop-color="#ffffff"/>
                                <stop offset="22%" stop-color="#ffe18c"/>
                                <stop offset="56%" stop-color="#ff991a"/>
                                <stop offset="86%" stop-color="#d95308"/>
                                <stop offset="100%" stop-color="#9a3412"/>
                            </radialGradient>

                            <!-- Unilluminated Dark Inner Shade Reflector (Light OFF) -->
                            <radialGradient id="innerDishOffGrad" cx="52%" cy="40%" r="62%">
                                <stop offset="0%" stop-color="#22324f"/>
                                <stop offset="58%" stop-color="#0d182d"/>
                                <stop offset="100%" stop-color="#050a16"/>
                            </radialGradient>

                            <!-- Bulb Lit Radial Glow -->
                            <radialGradient id="bulbLitCorona" cx="50%" cy="48%" r="54%">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="1"/>
                                <stop offset="40%" stop-color="#fff4c4" stop-opacity="0.98"/>
                                <stop offset="70%" stop-color="#ffb238" stop-opacity="0.78"/>
                                <stop offset="100%" stop-color="#f97316" stop-opacity="0"/>
                            </radialGradient>

                            <!-- Bulb Dim (Light OFF) -->
                            <radialGradient id="bulbOffSphere" cx="42%" cy="35%" r="62%">
                                <stop offset="0%" stop-color="#f1f5f9"/>
                                <stop offset="55%" stop-color="#b8c4d6"/>
                                <stop offset="100%" stop-color="#5d6f89"/>
                            </radialGradient>

                            <!-- Metallic Lamp Arm Bar -->
                            <linearGradient id="armSteelGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#060d1c"/>
                                <stop offset="36%" stop-color="#587096"/>
                                <stop offset="68%" stop-color="#17243c"/>
                                <stop offset="100%" stop-color="#040812"/>
                            </linearGradient>

                            <!-- Orange Joint Ring Gradient -->
                            <linearGradient id="orangeJointGrad" x1="15%" y1="10%" x2="85%" y2="90%">
                                <stop offset="0%" stop-color="#ffc15e"/>
                                <stop offset="45%" stop-color="#ff7b00"/>
                                <stop offset="100%" stop-color="#b43c00"/>
                            </linearGradient>

                            <filter id="neonGlowFilter" x="-25%" y="-45%" width="150%" height="200%">
                                <feGaussianBlur stdDeviation="5.5" result="blur"/>
                                <feMerge>
                                    <feMergeNode in="blur"/>
                                    <feMergeNode in="SourceGraphic"/>
                                </feMerge>
                            </filter>

                            <filter id="softOrangeBloom" x="-40%" y="-40%" width="180%" height="180%">
                                <feGaussianBlur stdDeviation="18"/>
                            </filter>
                        </defs>

                        <!-- Floor Depth Shadow -->
                        <ellipse cx="210" cy="444" rx="182" ry="34" fill="#000410" opacity="0.90" filter="blur(9px)"/>

                        <!-- 1. LARGE 3D NEON CIRCULAR PEDESTAL PLATFORM WITH RAISED CYLINDRICAL PLINTH -->
                        <g id="lampPedestal">
                            <!-- Lower Tier Outer Ring -->
                            <ellipse cx="210" cy="430" rx="170" ry="31" fill="#02102d" stroke="#0e529c" stroke-width="2.2"/>
                            <!-- Double Neon Glowing Outer Rim Halos (Dim in Light OFF) -->
                            <ellipse id="lampBaseNeonGlow" cx="210" cy="426" rx="170" ry="31" fill="none" stroke="url(#platformEdgeGrad)" stroke-width="4.5" filter="url(#neonGlowFilter)"/>
                            <!-- Upper Deck Top Surface -->
                            <ellipse cx="210" cy="422" rx="160" ry="27" fill="url(#platformTopGrad)" stroke="#48c4ff" stroke-width="1.8"/>
                            <!-- Stepped Base Bevel Ring -->
                            <ellipse cx="210" cy="415" rx="112" ry="19" fill="#07183c" stroke="#2494f2" stroke-width="1.5"/>

                            <!-- Raised Metallic Cylindrical Plinth Puck (Visible side wall + top disc) -->
                            <path d="M128 394 L128 410 A82 14 0 0 0 292 410 L292 394 Z"
                                  fill="url(#plinthCylinderGrad)"
                                  stroke="#38bdf8"
                                  stroke-width="1.2"/>
                            <ellipse cx="210" cy="394" rx="82" ry="14.5" fill="#0d285c" stroke="#60c8ff" stroke-width="1.4"/>
                            <ellipse cx="210" cy="393" rx="64" ry="10.5" fill="#071738" stroke="#1e5fa8" stroke-width="0.9"/>

                            <!-- Warm Orange Bounce Reflection on Top of Plinth (Light ON Only) -->
                            <ellipse id="lampBaseOrangePool" cx="222" cy="395" rx="68" ry="14" fill="url(#baseOrangePool)"/>
                        </g>

                        <!-- Ambient Warm Halo Around Hood when Light ON -->
                        <ellipse id="lampHoodAmbientGlow" cx="220" cy="218" rx="138" ry="108" fill="#ff9f1c" opacity="0.34" filter="url(#softOrangeBloom)"/>

                        <!-- Warm Orange Downward Cone Projection onto Plinth (Light ON Only) -->
                        <path id="lampWarmCone"
                              d="M142 206 L300 206 L316 402 L128 402 Z"
                              fill="url(#warmConeGrad)"
                              style="filter: blur(8px);"/>

                        <!-- 2. ARTICULATED LOWER ARM (Plinth Pivot -> Left Elbow) -->
                        <g id="lampArmLower">
                            <line x1="186" y1="380" x2="114" y2="278" stroke="#020612" stroke-width="17" stroke-linecap="round"/>
                            <line x1="186" y1="380" x2="114" y2="278" stroke="url(#armSteelGrad)" stroke-width="12" stroke-linecap="round"/>
                            <line x1="182" y1="376" x2="111" y2="276" stroke="#85aad8" stroke-width="1.8" stroke-linecap="round" opacity="0.75"/>
                        </g>

                        <!-- 3. BASE ORANGE RING PIVOT JOINT -->
                        <g id="basePivotJoint">
                            <circle cx="186" cy="380" r="21" fill="#050b18" stroke="url(#orangeJointGrad)" stroke-width="7"/>
                            <circle cx="186" cy="380" r="11.5" fill="#09152e" stroke="#fdba74" stroke-width="1.2" opacity="0.88"/>
                            <circle cx="186" cy="380" r="5.5" fill="#020612"/>
                        </g>

                        <!-- 4. ARTICULATED UPPER ARM (Left Elbow -> Hood Neck Crest) -->
                        <g id="lampArmUpper">
                            <line x1="114" y1="278" x2="206" y2="116" stroke="#020612" stroke-width="15" stroke-linecap="round"/>
                            <line x1="114" y1="278" x2="206" y2="116" stroke="url(#armSteelGrad)" stroke-width="10" stroke-linecap="round"/>
                            <line x1="111" y1="276" x2="203" y2="115" stroke="#85aad8" stroke-width="1.6" stroke-linecap="round" opacity="0.75"/>
                        </g>

                        <!-- 5. ELBOW ORANGE RING PIVOT JOINT -->
                        <g id="elbowPivotJoint">
                            <circle cx="114" cy="278" r="18" fill="#050b18" stroke="url(#orangeJointGrad)" stroke-width="6.2"/>
                            <circle cx="114" cy="278" r="9.8" fill="#09152e" stroke="#fdba74" stroke-width="1.1" opacity="0.88"/>
                            <circle cx="114" cy="278" r="4.5" fill="#020612"/>
                        </g>

                        <!-- 6. DESK LAMP HOOD / DOME SHADE -->
                        <g id="lampDomeGroup">
                            <!-- Orange Top Finial Cap on Crest -->
                            <ellipse cx="209" cy="110" rx="11" ry="6" fill="url(#orangeJointGrad)" stroke="#ffedd5" stroke-width="1"/>

                            <!-- Main Smooth Dome Outer Hood -->
                            <path d="M126 202 C125 96, 286 92, 304 198 Z"
                                  fill="url(#domeOuterGrad)"
                                  stroke="#415c84"
                                  stroke-width="2"/>

                            <!-- Top Blue-White Specular Crest Reflection -->
                            <path d="M152 158 C164 118, 210 108, 238 115"
                                  stroke="#93c5fd"
                                  stroke-width="3.6"
                                  stroke-linecap="round"
                                  opacity="0.35"/>

                            <!-- Outer Orange Rim Lip (Visible cleanly in both ON & OFF states) -->
                            <ellipse cx="215" cy="200" rx="89" ry="33" fill="url(#innerDishOffGrad)" stroke="#f97316" stroke-width="2.8"/>

                            <!-- Illuminated Inner Reflector Dish Overlay (Light ON Only) -->
                            <ellipse id="lampInnerWarmMesh" cx="215" cy="200" rx="86" ry="30.5"
                                     fill="url(#innerDishOnGrad)"
                                     stroke="#ffb74d"
                                     stroke-width="2.2"/>
                        </g>

                        <!-- 7. BULB RECESSED UNDER DOME -->
                        <g id="lampBulbGroup">
                            <!-- Intense Radiance Corona (Light ON Only) -->
                            <circle id="lampBulbGlow" cx="222" cy="202" r="56" fill="url(#bulbLitCorona)"/>

                            <!-- Bulb Lit Core (Light ON) -->
                            <g id="lampBulbOn">
                                <circle cx="222" cy="199" r="24" fill="#ffffff" filter="drop-shadow(0 0 16px #fbbf24) drop-shadow(0 0 30px #f97316)"/>
                                <circle cx="216" cy="193" r="8" fill="#ffffff" opacity="0.96"/>
                            </g>

                            <!-- Bulb Unlit Glass Sphere (Light OFF) -->
                            <g id="lampBulbOff">
                                <circle cx="222" cy="199" r="22" fill="url(#bulbOffSphere)" stroke="#64748b" stroke-width="1"/>
                                <ellipse cx="214" cy="191" rx="7.5" ry="4.8" transform="rotate(-25 214 191)" fill="#ffffff" opacity="0.72"/>
                            </g>
                        </g>

                        <!-- 8. INTERACTIVE HANGING PULL CORD & ORANGE PULL RING -->
                        <g id="pullCordGroup" style="pointer-events:none;">
                            <!-- Hanging Cord Rod -->
                            <line x1="224" y1="220" x2="224" y2="306" stroke="#fef3c7" stroke-width="2.8" stroke-linecap="round"/>
                            <line x1="225.2" y1="220" x2="225.2" y2="306" stroke="#d97706" stroke-width="1" stroke-linecap="round" opacity="0.82"/>

                            <!-- Socket collar above ring -->
                            <rect x="220" y="301" width="8" height="5.5" rx="2.2" fill="#f97316"/>

                            <!-- Circular Glowing Orange Pull Ring -->
                            <circle cx="224" cy="316" r="10.5" fill="none" stroke="#ff7b00" stroke-width="4.5"/>
                            <circle cx="224" cy="316" r="10.5" fill="none" stroke="#fed7aa" stroke-width="1.3" opacity="0.88"/>
                        </g>
                    </svg>
                </div>
            </section>

            <!-- RIGHT SIDE: DARK GLOSSY NEON LOGIN CARD -->
            <section class="neon-login-card">
                {{ $slot }}
            </section>

        </main>

        <!-- =========================================================
             BOTTOM CURVED BLUE & WHITE LAYERED GLOSSY WAVES
             ========================================================= -->
        <div class="bottom-wave-layer" aria-hidden="true">
            <svg viewBox="0 0 1440 160" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="waveWhiteLeft" x1="0%" y1="0%" x2="85%" y2="100%">
                        <stop offset="0%" stop-color="#ffffff"/>
                        <stop offset="28%" stop-color="#9ad8ff"/>
                        <stop offset="66%" stop-color="#1986f8"/>
                        <stop offset="100%" stop-color="#053a96" stop-opacity="0"/>
                    </linearGradient>

                    <linearGradient id="waveWhiteRight" x1="100%" y1="0%" x2="15%" y2="100%">
                        <stop offset="0%" stop-color="#ffffff"/>
                        <stop offset="30%" stop-color="#a2ddff"/>
                        <stop offset="68%" stop-color="#1782f2"/>
                        <stop offset="100%" stop-color="#053a96" stop-opacity="0"/>
                    </linearGradient>

                    <linearGradient id="waveCyanLine" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#ffffff"/>
                        <stop offset="20%" stop-color="#4fd6ff"/>
                        <stop offset="50%" stop-color="#29b8ff"/>
                        <stop offset="80%" stop-color="#4fd6ff"/>
                        <stop offset="100%" stop-color="#ffffff"/>
                    </linearGradient>

                    <linearGradient id="waveNavyBottom" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#063e9e" stop-opacity="0.86"/>
                        <stop offset="100%" stop-color="#010920"/>
                    </linearGradient>

                    <filter id="waveGlow" x="-5%" y="-30%" width="110%" height="160%">
                        <feGaussianBlur stdDeviation="4" result="blur"/>
                        <feMerge>
                            <feMergeNode in="blur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                </defs>

                <!-- Back Soft Royal Blue Wave Body -->
                <path d="M0 12 C 320 74, 590 126, 890 128 C 1150 129, 1320 84, 1440 28 L 1440 160 L 0 160 Z"
                      fill="#053b98" fill-opacity="0.58"/>

                <!-- Left Sweeping Bright Glossy Ribbon -->
                <path d="M0 0 C 260 56, 465 114, 760 134 C 495 138, 220 116, 0 76 Z"
                      fill="url(#waveWhiteLeft)"/>

                <!-- Secondary Left Cyan-White Ribbon Highlight -->
                <path d="M0 32 C 250 82, 460 124, 710 138 C 440 136, 195 110, 0 88 Z"
                      fill="#7dd3fc" fill-opacity="0.32"/>

                <!-- Right Sweeping Bright Glossy Ribbon -->
                <path d="M1440 16 C 1210 72, 1010 124, 690 136 C 1020 140, 1280 114, 1440 82 Z"
                      fill="url(#waveWhiteRight)"/>

                <!-- Lower Deep Navy Smooth Curtain -->
                <path d="M0 72 C 320 128, 630 142, 890 130 C 1140 118, 1310 74, 1440 42 L 1440 160 L 0 160 Z"
                      fill="url(#waveNavyBottom)"/>

                <!-- Luminous Electric Cyan Neon Rim Line Across Entire Bottom Wave -->
                <path d="M0 58 C 305 122, 620 140, 900 128 C 1155 118, 1320 74, 1440 40"
                      stroke="url(#waveCyanLine)"
                      stroke-width="3"
                      filter="url(#waveGlow)"/>
            </svg>
        </div>

        <!-- =========================================================
             INTERACTIVE PULL-CORD & ASIA/KARACHI LIVE CLOCK SCRIPTS
             ========================================================= -->
        <script>
            let lampState = true;

            function toggleLampState() {
                lampState = !lampState;
                const body = document.getElementById('portalBody');
                const trigger = document.getElementById('lampPullTrigger');
                const cordGroup = document.getElementById('pullCordGroup');

                if (cordGroup) {
                    cordGroup.classList.remove('cord-pulled');
                    void cordGroup.offsetWidth;
                    cordGroup.classList.add('cord-pulled');
                    setTimeout(() => {
                        cordGroup.classList.remove('cord-pulled');
                    }, 220);
                }

                if (body) {
                    body.classList.toggle('lamp-lit', lampState);
                    body.classList.toggle('lamp-off', !lampState);
                }

                if (trigger) {
                    trigger.setAttribute('aria-pressed', lampState ? 'true' : 'false');
                }
            }

            (function initAsiaKarachiClock() {
                const dateEl = document.getElementById('liveDateText');
                const timeEl = document.getElementById('liveTimeText');

                function updateDateTime() {
                    const now = new Date();
                    try {
                        if (dateEl) {
                            const parts = new Intl.DateTimeFormat('en-GB', {
                                timeZone: 'Asia/Karachi',
                                weekday: 'long',
                                day: '2-digit',
                                month: 'long',
                                year: 'numeric'
                            }).formatToParts(now);
                            const map = {};
                            parts.forEach(p => { map[p.type] = p.value; });
                            dateEl.textContent = `${map.weekday}, ${map.day} ${map.month} ${map.year}`;
                        }
                        if (timeEl) {
                            const formattedTime = new Intl.DateTimeFormat('en-US', {
                                timeZone: 'Asia/Karachi',
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: true
                            }).format(now);
                            timeEl.textContent = formattedTime;
                        }
                    } catch (e) {}
                }

                updateDateTime();
                setInterval(updateDateTime, 10000);
            })();
        </script>
    </body>
</html>
