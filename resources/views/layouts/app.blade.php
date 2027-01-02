@php
    $erpModuleId = \App\Services\ErpThemeService::resolveModuleFromRequest(request());
    $erpColors = \App\Services\ErpThemeService::getSettings('color_theme', $erpModuleId);
    $erpDefaultColors = \App\Services\ErpThemeService::defaultColors();
    $erpFonts = \App\Services\ErpThemeService::getSettings('font_system', $erpModuleId);
    $erpHasFontOverrides = \Illuminate\Support\Facades\Schema::hasTable('erp_system_settings') && \App\Models\ErpSystemSetting::where('category', 'font_system')
        ->where(function ($q) use ($erpModuleId) {
            $q->where('scope_type', 'global')
              ->orWhere(function ($q2) use ($erpModuleId) {
                  $q2->where('scope_type', 'module')->where('module_id', $erpModuleId);
              });
        })->exists();
    $selectedFontFamily = $erpFonts['font_family'] ?? 'Inter';
    $erpCustomFonts = \App\Services\ErpThemeService::getCustomUploadedFonts();
    $erpGoogleFontFamilies = \App\Services\ErpThemeService::googleFontFamilies();
    $erpActivePreset = strtolower((string) ($erpColors['active_preset'] ?? 'blue'));
    $erpHasColorOverrides = ($erpActivePreset !== 'blue');
    if (!$erpHasColorOverrides) {
        foreach ($erpDefaultColors as $dk => $dv) {
            if ($dk === 'active_preset') {
                continue;
            }
            if (strtoupper((string) ($erpColors[$dk] ?? $dv)) !== strtoupper((string) $dv)) {
                $erpHasColorOverrides = true;
                break;
            }
        }
    }
    $isCustomErpTheme = $erpHasColorOverrides;
    $erpHasExplicitTableHeaderColor = $erpHasColorOverrides && !in_array(
        strtoupper((string) ($erpColors['table_header_bg'] ?? '#0866D9')),
        ['#0866D9', '#0F766E', '#15803D', '#6D28D9', '#C2410C', '#B91C1C', '#334155'],
        true
    );
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-erp-theme="{{ $erpActivePreset }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Al-Madina Enterprises ERP') }} - Tender &amp; Financial Management</title>

        <!-- Inter Default Font + Optional System Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        @if($selectedFontFamily !== 'Inter' && in_array($selectedFontFamily, $erpGoogleFontFamilies, true))
            <link href="https://fonts.googleapis.com/css2?family={{ urlencode($selectedFontFamily) }}:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        @endif
        @if(!empty($erpCustomFonts))
            <style id="erp-custom-uploaded-fonts">
                @foreach($erpCustomFonts as $cf)
                    @@font-face {
                        font-family: '{{ $cf['name'] }}';
                        src: url('{{ asset($cf['file_path']) }}') format('{{ $cf['format'] ?? 'truetype' }}');
                        font-weight: 100 900;
                        font-style: normal;
                        font-display: swap;
                    }
                @endforeach
            </style>
        @endif
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Scripts -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style id="erp-layout-shell-css">
            :root {
                --erp-font-family: '{{ $selectedFontFamily }}', 'Inter', system-ui, -apple-system, sans-serif;
                --erp-page-bg: {{ $erpColors['page_bg'] }};
                --erp-card-bg: {{ $erpColors['card_bg'] }};
                --erp-card-border: {{ $erpColors['card_border'] }};
                --erp-primary: {{ $erpColors['top_main_heading'] }};
                --erp-section-bg: {{ $erpColors['section_bg'] }};
                --erp-section-heading-bg: {{ $erpColors['section_heading_bg'] }};
                --erp-section-heading-text: {{ $erpColors['section_heading_text'] }};
                --erp-heading-text: {{ $erpColors['heading_text'] }};
                --erp-btn-primary: {{ $erpColors['btn_primary'] }};
                --erp-btn-hover: {{ $erpColors['btn_hover'] }};
                --erp-border-line: {{ $erpColors['border_line'] }};
                --erp-table-header-bg: {{ $erpColors['table_header_bg'] }};
                --erp-table-header-text: {{ $erpColors['table_header_text'] }};
                --erp-table-body-bg: {{ $erpColors['table_body_bg'] }};
                --erp-table-body-text: {{ $erpColors['table_body_text'] }};
                --erp-table-hover: {{ $erpColors['table_row_hover'] }};
                --erp-table-total-bg: {{ $erpColors['table_total_bg'] }};
                --erp-table-total-text: {{ $erpColors['table_total_text'] }};
                --erp-table-border: {{ $erpColors['table_border'] }};
                --erp-accent-link: {{ $erpColors['accent_link'] }};
                --erp-icon-color: {{ $erpColors['icon_color'] }};
                --erp-input-border: {{ $erpColors['input_border'] }};
                --erp-input-focus-border: {{ $erpColors['input_focus_border'] }};
                --erp-btn-border: {{ $erpColors['btn_border'] }};
                --erp-font-size: {{ $erpFonts['font_size'] }}px;
                --erp-heading-weight: {{ $erpFonts['heading_weight'] }};
                --erp-heading-size: {{ $erpFonts['heading_size'] }}px;
                --erp-section-weight: {{ $erpFonts['section_heading_weight'] }};
                --erp-section-size: {{ $erpFonts['section_heading_size'] }}px;
                --erp-table-heading-weight: {{ $erpFonts['table_heading_weight'] }};
                --erp-table-heading-size: {{ $erpFonts['table_heading_size'] }}px;
                --erp-body-weight: {{ $erpFonts['body_weight'] }};
                --erp-amount-weight: {{ $erpFonts['amount_weight'] }};
                --erp-btn-weight: {{ $erpFonts['button_weight'] }};
                --erp-btn-size: {{ $erpFonts['button_size'] }}px;
                --erp-label-weight: {{ $erpFonts['label_weight'] }};
                --erp-label-size: {{ $erpFonts['label_size'] }}px;
            }

            [x-cloak] {
                display: none !important;
            }

            html, body {
                font-family: var(--erp-font-family) !important;
                background-color: var(--erp-page-bg) !important;
                font-style: normal;
            }

            /* Enforce Inter consistently across all software tables, KPI cards & data cells (excluding document print previews) */
            @media screen {
                .erp-main-content table:not(.orig-doc-wrap table):not(.invoice-sheet table) th,
                .erp-main-content table:not(.orig-doc-wrap table):not(.invoice-sheet table) td,
                .erp-main-content table:not(.orig-doc-wrap table):not(.invoice-sheet table) th *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
                .erp-main-content table:not(.orig-doc-wrap table):not(.invoice-sheet table) td *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
                .erp-main-content [class*="kpi"] *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands),
                .erp-main-content .font-mono:not(.orig-doc-wrap .font-mono):not(.invoice-sheet .font-mono):not(pre):not(code) {
                    font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
                }
            }

            /* Global Top Bar — Matching Portal Login Glossy Royal Blue Header */
            .erp-topbar {
                position: sticky;
                top: 0;
                z-index: 60;
                width: 100%;
                background: linear-gradient(180deg, rgba(18, 108, 226, 0.96) 0%, rgba(8, 70, 178, 0.97) 52%, rgba(4, 42, 118, 0.98) 100%);
                color: #FFFFFF;
                border-bottom: 2px solid #30cdff;
                border-bottom-left-radius: 14px;
                border-bottom-right-radius: 14px;
                box-shadow:
                    0 5px 26px rgba(0, 180, 255, 0.50),
                    0 2px 10px rgba(0, 0, 0, 0.48),
                    inset 0 1px 0 rgba(186, 230, 253, 0.62),
                    inset 0 -3px 10px rgba(56, 189, 248, 0.40);
                backdrop-filter: blur(12px);
                font-family: var(--erp-font-family);
            }
            .erp-topbar::after {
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
            .erp-topbar-inner {
                height: 64px;
                padding: 0 26px 0 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
            }
            .erp-topbar-left {
                display: flex;
                align-items: center;
                gap: 13px;
                min-width: 0;
            }
            .erp-sidebar-toggle {
                width: 38px;
                height: 38px;
                border-radius: 10px;
                border: 1.5px solid rgba(186, 230, 253, 0.50);
                background: rgba(255, 255, 255, 0.13);
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 16px;
                cursor: pointer;
                box-shadow: 0 2px 8px rgba(0, 15, 50, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.35);
                transition: all 0.2s ease;
                flex-shrink: 0;
            }
            .erp-sidebar-toggle:hover {
                background: rgba(56, 189, 248, 0.28);
                border-color: #E0F2FE;
                box-shadow: 0 0 12px rgba(125, 211, 252, 0.55);
            }
            .erp-brand-link {
                display: inline-flex;
                align-items: center;
                gap: 13px;
                text-decoration: none;
                min-width: 0;
            }
            .erp-brand-logo-wrap {
                height: 40px;
                padding: 5px 11px;
                border-radius: 10px;
                background: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 8px rgba(0, 15, 50, 0.35), inset 0 1px 0 #FFFFFF;
                flex-shrink: 0;
            }
            .erp-brand-logo-img {
                height: 27px;
                width: auto;
                object-fit: contain;
                display: block;
            }
            .erp-brand-fallback {
                font-weight: 900;
                font-size: 16px;
                color: #0B2863;
            }
            .erp-brand-title-group {
                display: inline-flex;
                align-items: center;
                gap: 11px;
                min-width: 0;
                text-shadow: 0 1px 4px rgba(0, 12, 48, 0.55);
            }
            .erp-brand-name {
                font-size: 20.5px;
                font-weight: 700;
                color: #FFFFFF;
                letter-spacing: -0.015em;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .erp-brand-sep {
                width: 1.5px;
                height: 21px;
                background: rgba(186, 230, 253, 0.72);
                border-radius: 2px;
                flex-shrink: 0;
            }
            .erp-brand-erp {
                font-size: 20.5px;
                font-weight: 700;
                color: #FFFFFF;
                letter-spacing: -0.015em;
                white-space: nowrap;
            }

            .erp-topbar-right {
                display: flex;
                align-items: center;
                gap: 14px;
                flex-shrink: 0;
            }
            .erp-login-dt-group {
                display: flex;
                align-items: center;
                gap: 14px;
                font-size: 14.5px;
                font-weight: 700;
                color: #FFFFFF;
                letter-spacing: -0.005em;
                text-shadow: 0 1px 3px rgba(0, 10, 40, 0.5);
                white-space: nowrap;
            }
            .erp-login-dt-item {
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }
            @media (max-width: 900px) {
                .erp-brand-name { font-size: 16px; }
                .erp-brand-erp { font-size: 16px; }
                .erp-login-dt-group { font-size: 12.5px; gap: 10px; }
            }
            @media (max-width: 720px) {
                .erp-login-dt-date-hide { display: none; }
            }
            .erp-top-icon-btn {
                position: relative;
                width: 36px;
                height: 36px;
                border-radius: 9px;
                background: rgba(255, 255, 255, 0.10);
                border: 1px solid rgba(147, 197, 253, 0.32);
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                cursor: pointer;
                text-decoration: none;
                transition: all 0.2s ease;
            }
            .erp-top-icon-btn:hover {
                background: rgba(56, 189, 248, 0.24);
                transform: translateY(-1px);
            }
            .erp-notif-count {
                position: absolute;
                top: -5px;
                right: -5px;
                min-width: 19px;
                height: 19px;
                padding: 0 5px;
                border-radius: 999px;
                background: #EF4444;
                border: 1.5px solid #09204B;
                color: #FFFFFF;
                font-size: 10px;
                font-weight: 800;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .erp-user-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 4px 10px 4px 5px;
                border-radius: 10px;
                background: rgba(255, 255, 255, 0.11);
                border: 1px solid rgba(147, 197, 253, 0.38);
                cursor: pointer;
                transition: all 0.2s ease;
            }
            .erp-user-pill:hover {
                background: rgba(255, 255, 255, 0.20);
            }
            .erp-user-avatar {
                width: 31px;
                height: 31px;
                border-radius: 999px;
                background: linear-gradient(135deg, #38BDF8 0%, #0866D9 100%);
                color: #FFFFFF;
                border: 1.5px solid #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: 800;
                overflow: hidden;
                flex-shrink: 0;
            }

            /* Topbar Popover Dropdowns */
            .erp-top-dropdown {
                position: absolute;
                right: 0;
                top: calc(100% + 8px);
                background: #FFFFFF;
                border: 1.5px solid #BFD7F4;
                border-radius: 12px;
                box-shadow: 0 18px 40px rgba(11, 40, 99, 0.22);
                overflow: hidden;
                z-index: 80;
            }
            .erp-notif-dropdown {
                width: 340px;
                max-width: calc(100vw - 24px);
            }
            .erp-profile-dropdown {
                width: 292px;
                max-width: calc(100vw - 24px);
            }
            .erp-top-dd-head {
                background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
                color: #FFFFFF;
                padding: 11px 14px;
                font-size: 13px;
                font-weight: 800;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .erp-prof-dd-header {
                padding: 12px 14px;
                background: linear-gradient(180deg, #F0F6FF 0%, #E3F0FF 100%);
                border-bottom: 1px solid #D4E4F8;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .erp-prof-dd-avatar {
                width: 40px;
                height: 40px;
                border-radius: 999px;
                background: #0866D9;
                color: #FFFFFF;
                border: 2px solid #FFFFFF;
                box-shadow: 0 3px 8px rgba(8, 102, 217, 0.25);
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 800;
                font-size: 14px;
                overflow: hidden;
                flex-shrink: 0;
            }
            .erp-prof-dd-item {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 8px 11px;
                border-radius: 9px;
                font-size: 12.5px;
                font-weight: 600;
                color: #0B2863;
                text-decoration: none;
                transition: all 0.16s ease;
            }
            .erp-prof-dd-item i {
                width: 16px;
                text-align: center;
                color: #0866D9;
                font-size: 13px;
            }
            .erp-prof-dd-item:hover, .erp-prof-dd-item.is-active {
                background: #E6F0FF;
                color: #0052B4;
                font-weight: 700;
            }
            .erp-prof-dd-item.is-logout {
                color: #DC2626;
            }
            .erp-prof-dd-item.is-logout i {
                color: #DC2626;
            }
            .erp-prof-dd-item.is-logout:hover {
                background: #FEF2F2;
            }

            /* Workspace Flex Body: Sidebar + Content */
            .erp-workspace-body {
                display: flex;
                flex: 1 1 auto;
                min-height: calc(100vh - 66px);
                width: 100%;
                position: relative;
                background: var(--erp-page-bg);
            }
            body.is-erp-dashboard .erp-app-root,
            body.is-erp-dashboard .erp-workspace-body {
                background: linear-gradient(180deg, #042463 0%, #08419E 45%, #042058 100%) !important;
            }
            body.is-erp-dashboard.dash-night-shell .erp-app-root,
            body.is-erp-dashboard.dash-night-shell .erp-workspace-body {
                background: linear-gradient(180deg, #020E2B 0%, #010A22 55%, #010615 100%) !important;
            }

            /* Left Sidebar Shell — Software Standard 14px Corner Radius */
            .erp-sidebar {
                width: 256px;
                flex-shrink: 0;
                margin: 12px 0 12px 12px;
                border-radius: 14px;
                background: linear-gradient(180deg, #093E96 0%, #062869 52%, #041845 100%);
                border: 1.5px solid rgba(96, 200, 255, 0.80);
                box-shadow:
                    0 0 26px rgba(14, 165, 233, 0.42),
                    0 12px 28px rgba(2, 14, 48, 0.36),
                    inset 0 1.5px 0 rgba(255, 255, 255, 0.42),
                    inset 0 0 20px rgba(56, 189, 248, 0.16);
                color: #FFFFFF;
                display: flex;
                flex-direction: column;
                position: sticky;
                top: 78px;
                height: calc(100vh - 90px);
                overflow: hidden;
                transition: width 0.24s cubic-bezier(0.22, 1, 0.36, 1), transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
                z-index: 45;
                font-family: var(--erp-font-family);
            }
            .erp-sidebar.is-collapsed {
                width: 74px;
            }
            .erp-sidebar.is-collapsed .erp-nav-label,
            .erp-sidebar.is-collapsed .erp-nav-chev,
            .erp-sidebar.is-collapsed .erp-nav-pill {
                display: none !important;
            }
            .erp-sidebar.is-collapsed .erp-nav-item {
                width: 46px;
                height: 46px;
                min-height: 46px;
                padding: 0;
                margin: 0 auto;
                flex-shrink: 0;
                justify-content: center;
            }
            .erp-sidebar.is-collapsed .erp-nav-ico,
            .erp-sidebar.is-collapsed .erp-nav-item.is-active .erp-nav-ico,
            .erp-sidebar.is-collapsed .erp-nav-item.is-flyout-open .erp-nav-ico {
                background: transparent !important;
                border: 0 !important;
                box-shadow: none !important;
                width: 30px;
                height: 30px;
                overflow: visible;
            }
            .erp-sidebar.is-collapsed .erp-nav-ico svg {
                width: 28px;
                height: 28px;
            }
            .erp-sidebar-scroll {
                flex: 1 1 auto;
                overflow-y: auto;
                overflow-x: hidden;
                padding: 14px 11px 18px;
                display: flex;
                flex-direction: column;
                gap: 8px;
                scrollbar-width: thin;
                scrollbar-color: rgba(147, 197, 253, 0.42) transparent;
            }
            .erp-nav-group {
                display: flex;
                flex-direction: column;
                gap: 4px;
                flex-shrink: 0;
            }
            .erp-nav-item {
                position: relative;
                width: 100%;
                min-height: 44px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 8px 13px;
                border-radius: 12px;
                border: 1.5px solid rgba(103, 210, 255, 0.65);
                background: linear-gradient(180deg, rgba(18, 92, 196, 0.90) 0%, rgba(6, 42, 114, 0.94) 55%, rgba(4, 24, 72, 0.98) 100%);
                color: #F0F7FF;
                font-size: 12.8px;
                font-weight: 700;
                text-decoration: none;
                cursor: pointer;
                text-align: left;
                overflow: hidden;
                box-shadow:
                    0 4px 12px rgba(2, 14, 48, 0.36),
                    0 0 10px rgba(56, 189, 248, 0.20),
                    inset 0 1.5px 0 rgba(255, 255, 255, 0.36);
                transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
            }
            .erp-nav-item::after {
                content: '';
                position: absolute;
                top: 1px;
                left: 4%;
                right: 4%;
                height: 36%;
                border-radius: 10px;
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0) 100%);
                pointer-events: none;
            }
            .erp-nav-item:hover:not(.is-active):not(.is-flyout-open) {
                transform: translateX(4px);
                background: linear-gradient(180deg, rgba(37, 138, 245, 0.96) 0%, rgba(10, 68, 168, 0.96) 100%);
                border-color: #BAE6FD;
                color: #FFFFFF;
                box-shadow:
                    0 0 18px rgba(56, 189, 248, 0.56),
                    0 6px 14px rgba(2, 24, 68, 0.42),
                    inset 0 1.5px 0 rgba(255, 255, 255, 0.52);
            }
            .erp-nav-item.is-active {
                background:
                    radial-gradient(78% 120% at 50% 8%, rgba(44, 214, 255, 0.94) 0%, rgba(11, 152, 255, 0.42) 56%, rgba(0, 68, 214, 0) 100%),
                    linear-gradient(180deg, #16B8FF 0%, #0588FF 45%, #004AD9 100%);
                border: 1.5px solid #96E8FF;
                color: #FFFFFF;
                box-shadow:
                    0 0 20px rgba(14, 178, 255, 0.78),
                    0 5px 14px rgba(0, 56, 185, 0.45),
                    inset 0 2px 1px rgba(235, 252, 255, 0.85),
                    inset 0 -2px 5px rgba(0, 32, 140, 0.28);
            }
            .erp-nav-ico {
                width: 30px;
                height: 30px;
                border-radius: 0;
                background: transparent !important;
                border: 0 !important;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                overflow: visible;
                box-shadow: none !important;
            }
            .erp-nav-ico svg {
                width: 28px;
                height: 28px;
                display: block;
                overflow: visible;
            }
            .erp-nav-item.is-active .erp-nav-ico {
                background: transparent !important;
                border: 0 !important;
                box-shadow: none !important;
            }
            .erp-nav-label {
                flex: 1 1 auto;
                min-width: 0;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                text-shadow: 0 1px 2px rgba(0, 12, 42, 0.35);
            }
            .erp-nav-chev {
                font-size: 11px;
                color: #BAE6FD;
                transition: transform 0.2s ease;
                flex-shrink: 0;
            }
            .erp-nav-chev.is-open {
                transform: rotate(90deg);
            }
            .erp-nav-pill {
                padding: 1.5px 7px;
                border-radius: 6px;
                font-size: 9.5px;
                font-weight: 800;
                letter-spacing: 0.03em;
                flex-shrink: 0;
            }
            .erp-nav-pill.is-rose {
                background: linear-gradient(180deg, #F43F5E 0%, #DC2626 100%);
                color: #FFFFFF;
                border: 1px solid rgba(254, 202, 202, 0.75);
                box-shadow: 0 0 10px rgba(239, 68, 68, 0.72);
            }
            .erp-nav-pill.is-amber {
                background: #F59E0B;
                color: #FFFFFF;
            }

            .erp-sidebar-footer {
                position: relative;
                z-index: 2;
                padding: 10px;
                border-top: 1px solid rgba(147, 197, 253, 0.24);
                background: linear-gradient(180deg, rgba(4, 20, 58, 0.26) 0%, rgba(3, 14, 42, 0.56) 100%);
                backdrop-filter: blur(5px);
            }
            .erp-sidebar-scroll {
                position: relative;
                z-index: 2;
            }
            .erp-sidebar-skyline {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                height: 360px;
                pointer-events: none;
                z-index: 1;
                overflow: hidden;
            }
            .erp-sidebar-skyline::after {
                display: none !important;
                content: none !important;
            }
            .erp-sidebar-skyline img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center bottom;
                opacity: 0.88;
                display: block;
                -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.08) 12%, rgba(0, 0, 0, 0.35) 25%, rgba(0, 0, 0, 0.78) 40%, #000000 54%, #000000 100%);
                mask-image: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.08) 12%, rgba(0, 0, 0, 0.35) 25%, rgba(0, 0, 0, 0.78) 40%, #000000 54%, #000000 100%);
            }
            .erp-sidebar.is-collapsed .erp-sidebar-skyline {
                display: none !important;
            }
            .erp-nav-item.is-flyout-open {
                background:
                    radial-gradient(78% 120% at 50% 8%, rgba(44, 214, 255, 0.94) 0%, rgba(11, 152, 255, 0.42) 56%, rgba(0, 68, 214, 0) 100%),
                    linear-gradient(180deg, #16B8FF 0%, #0588FF 45%, #004AD9 100%) !important;
                border: 1.5px solid #96E8FF !important;
                color: #FFFFFF !important;
                box-shadow:
                    0 0 20px rgba(14, 178, 255, 0.78),
                    0 5px 14px rgba(0, 56, 185, 0.45),
                    inset 0 2px 1px rgba(235, 252, 255, 0.85),
                    inset 0 -2px 5px rgba(0, 32, 140, 0.28) !important;
            }
            .erp-nav-item.is-flyout-open .erp-nav-ico {
                background: transparent !important;
                border: 0 !important;
                box-shadow: none !important;
            }

            /* Floating Right-Side Popover Submenu Card (Exact Blue & White Reference Design) */
            .erp-flyout-card {
                position: fixed;
                z-index: 9990;
                width: 416px;
                max-width: calc(100vw - 24px);
                background: #FFFFFF;
                border: 1.5px solid #1D64D8;
                border-radius: 14px;
                box-shadow:
                    0 22px 52px rgba(2, 24, 72, 0.36),
                    0 0 24px rgba(14, 165, 233, 0.24);
                overflow: hidden;
                font-family: var(--erp-font-family);
            }
            .erp-flyout-card.is-wide {
                width: 446px;
            }
            .erp-flyout-head {
                position: relative;
                min-height: 56px;
                padding: 11px 18px;
                background: linear-gradient(125deg, #003594 0%, #0057C8 56%, #007CE6 100%);
                color: #FFFFFF;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                overflow: hidden;
            }
            .erp-flyout-waves {
                position: absolute;
                right: 0;
                top: 0;
                bottom: 0;
                width: 190px;
                pointer-events: none;
                z-index: 1;
            }
            .erp-flyout-head-left {
                position: relative;
                z-index: 2;
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .erp-flyout-head-ico {
                width: 34px;
                height: 34px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                color: #FFFFFF;
                font-size: 21px;
                line-height: 1;
                flex-shrink: 0;
            }
            .erp-flyout-head-ico svg {
                width: 28px;
                height: 28px;
                display: block;
            }
            .erp-flyout-head-ico i {
                font-size: 21px;
                line-height: 1;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .erp-flyout-head-title {
                font-size: 17px;
                font-weight: 800;
                color: #FFFFFF;
                letter-spacing: -0.01em;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .erp-flyout-close {
                position: relative;
                z-index: 2;
                width: 26px;
                height: 26px;
                padding: 0;
                box-sizing: border-box;
                border-radius: 999px;
                border: 1.5px solid rgba(255, 255, 255, 0.72);
                background: rgba(255, 255, 255, 0.14);
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                font-weight: 700;
                line-height: 1;
                text-shadow: 0 0 2px rgba(255, 255, 255, 0.4);
                cursor: pointer;
                flex-shrink: 0;
                transition: background 0.15s ease, border-color 0.15s ease;
            }
            .erp-flyout-close svg {
                display: block;
                flex-shrink: 0;
            }
            .erp-flyout-close:hover {
                background: rgba(255, 255, 255, 0.28);
                border-color: rgba(255, 255, 255, 0.92);
            }
            .erp-flyout-body {
                padding: 14px 16px;
                background: #FFFFFF;
                display: flex;
                flex-direction: column;
                gap: 9px;
                max-height: calc(100vh - 135px);
                overflow-y: auto;
            }
            .erp-flyout-body.is-compact {
                padding: 11px 14px;
                gap: 7px;
            }
            .erp-flyout-item {
                display: flex;
                align-items: center;
                gap: 13px;
                padding: 7px 15px 7px 8px;
                border-radius: 12px;
                background: linear-gradient(180deg, #FFFFFF 0%, #EEF6FF 62%, #DBEAFE 100%);
                border: 1px solid #93C5FD;
                box-shadow: 0 2px 6px rgba(15, 41, 74, 0.08), inset 0 1px 0 #FFFFFF;
                text-decoration: none;
                transition: transform 0.16s ease, border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
            }
            .erp-flyout-body.is-compact .erp-flyout-item {
                padding: 5.5px 14px 5.5px 8px;
                gap: 12px;
            }
            .erp-flyout-item:hover,
            .erp-flyout-item.is-sub-active {
                transform: translateX(3px);
                background: linear-gradient(180deg, #F0F9FF 0%, #CFE5FF 100%);
                border-color: #1D4ED8;
                box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18), inset 0 1px 0 #FFFFFF;
            }
            .erp-flyout-ico {
                width: 46px;
                height: 38px;
                padding: 0;
                border-radius: 9px;
                background: linear-gradient(180deg, #E0F2FE 0%, #BFDBFE 100%);
                color: #0052CC;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                line-height: 1;
                flex-shrink: 0;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
            }
            .erp-flyout-ico i {
                font-size: 18px;
                width: 22px;
                height: 22px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                line-height: 1;
            }
            .erp-flyout-ico svg {
                width: 26px;
                height: 26px;
                display: block;
            }
            .erp-flyout-body.is-compact .erp-flyout-ico {
                width: 46px;
                height: 38px;
                padding: 0;
                border-radius: 9px;
                font-size: 18px;
            }
            .erp-flyout-body.is-compact .erp-flyout-ico i {
                font-size: 18px;
                width: 22px;
                height: 22px;
            }
            .erp-flyout-body.is-compact .erp-flyout-ico svg {
                width: 26px;
                height: 26px;
            }
            .erp-flyout-sep {
                width: 3px;
                height: 28px;
                border-radius: 999px;
                background: #1D4ED8;
                flex-shrink: 0;
            }
            .erp-flyout-body.is-compact .erp-flyout-sep {
                height: 25px;
            }
            .erp-flyout-label {
                flex: 1 1 auto;
                min-width: 0;
                color: #091B49;
                font-size: 14.5px;
                font-weight: 800;
                line-height: 1.25;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            @media (min-width: 1024px) and (max-width: 1460px), (min-width: 1024px) and (max-height: 820px) {
                .erp-topbar {
                    min-height: 62px;
                    height: auto;
                    padding: 0;
                }
                .erp-topbar-inner {
                    height: 62px;
                    padding: 0 18px 2px 14px;
                    gap: 10px;
                }
                .erp-sidebar-toggle {
                    width: 34px;
                    height: 34px;
                    border-radius: 9px;
                }
                .erp-brand-text {
                    font-size: 13.5px;
                }
                .erp-sidebar {
                    width: 214px;
                    margin: 8px 0 8px 10px;
                    top: 70px;
                    height: calc(100vh - 78px);
                }
                .erp-sidebar.is-collapsed {
                    width: 66px;
                }
                .erp-sidebar-scroll {
                    padding: 8px 8px 10px;
                    gap: 5px;
                }
                .erp-nav-item {
                    min-height: 34px;
                    padding: 4px 10px;
                    gap: 8px;
                    border-radius: 10px;
                    font-size: 11.8px;
                }
                .erp-nav-ico {
                    width: 22px;
                    height: 22px;
                }
                .erp-nav-ico svg {
                    width: 22px;
                    height: 22px;
                }
                .erp-sidebar-skyline {
                    bottom: 0;
                    height: 318px;
                }
                .erp-sidebar-skyline img {
                    height: 100%;
                }
                .erp-sidebar-footer {
                    padding: 7px 9px;
                }
                .erp-sidebar-firm-card {
                    padding: 6px 8px;
                    gap: 7px;
                }
                .erp-main-content {
                    min-height: calc(100vh - 62px);
                }
                .erp-main-content [class*="-shell"]:not(.erp-dash-shell):not(.erp-pagi-shell),
                .erp-main-content [class*="-page"],
                .erp-main-content [class*="-page-wrap"],
                .erp-main-content .tender-enterprise-page {
                    padding: 10px 14px 16px !important;
                }
                .erp-main-content [class*="-container"],
                .erp-main-content [class*="-wrap"]:not(.tr-table-wrap):not(.chq-tab-wrap):not(.tcm-inv-wrap):not(.ep-actions-wrap) {
                    gap: 11px;
                }
                .erp-main-content [class*="master-banner"],
                .erp-main-content .tcm-header-card,
                .erp-main-content .ts-banner,
                .erp-main-content .ep-banner,
                .erp-main-content .bsn-banner,
                .erp-main-content .cmp-banner,
                .erp-main-content .dbl-master-banner,
                .erp-main-content .dbr-banner,
                .erp-main-content .chq-topbar {
                    padding: 11px 16px !important;
                    min-height: 64px !important;
                }
                .erp-main-content .erp-master-3d-ico {
                    width: 44px !important;
                    height: 44px !important;
                }
                .erp-main-content h1,
                .erp-main-content .tcm-header-title,
                .erp-main-content .ep-banner-title,
                .erp-main-content .dbl-title {
                    font-size: 19px !important;
                    line-height: 1.2 !important;
                }
                .erp-main-content [class*="-section-bar"],
                .erp-main-content [class*="-section-strip"],
                .erp-main-content .adv-panel-head {
                    min-height: 40px !important;
                }
                .erp-main-content [class*="-curved-tab"]:not(svg):not([class*="-cap"]),
                .erp-main-content [class*="-section-tab"]:not(svg):not([class*="-cap"]),
                .erp-main-content .chq-tab-pill {
                    font-size: 14px !important;
                    padding-top: 5px !important;
                    padding-bottom: 5px !important;
                }
                .erp-main-content [class*="-curved-tab-cap"],
                .erp-main-content svg[class*="-curved-cap"],
                .erp-main-content .chq-tab-wrap > svg {
                    min-height: 40px !important;
                }
                .erp-main-content [class*="-tab-circle"],
                .erp-main-content [class*="-tab-ico"],
                .erp-main-content [class*="-tab-icon"],
                .erp-main-content .chq-tab-pill .chq-tab-ico {
                    width: 26px !important;
                    height: 26px !important;
                    min-width: 26px !important;
                    min-height: 26px !important;
                    font-size: 13px !important;
                }
                .erp-dash-shell {
                    padding: 18px 16px 20px !important;
                }
                .erp-dash-wrap,
                .erp-dash-row {
                    gap: 11px !important;
                }
            }

            @media (max-width: 1023px) {
                .erp-flyout-card,
                .erp-flyout-card.is-wide {
                    left: 12px !important;
                    right: 12px !important;
                    width: auto !important;
                }
            }
            .erp-sidebar-firm-card {
                display: flex;
                align-items: center;
                gap: 9px;
                padding: 8px 10px;
                border-radius: 10px;
                background: rgba(255, 255, 255, 0.08);
                border: 1px solid rgba(147, 197, 253, 0.24);
                transition: background 0.2s ease;
            }
            .erp-sidebar-firm-card:hover {
                background: rgba(255, 255, 255, 0.14);
            }
            .erp-firm-dot {
                width: 9px;
                height: 9px;
                border-radius: 999px;
                background: #22C55E;
                box-shadow: 0 0 8px rgba(34, 197, 94, 0.8);
                flex-shrink: 0;
            }

            .erp-main-content {
                flex: 1 1 auto;
                min-width: 0;
                background: transparent;
                min-height: calc(100vh - 66px);
            }

            @media (max-width: 1023px) {
                .erp-sidebar {
                    position: fixed;
                    left: 0;
                    top: 66px;
                    bottom: 0;
                    margin: 0;
                    border-radius: 0 14px 14px 0;
                    height: calc(100vh - 66px);
                    width: 264px !important;
                    transform: translateX(-105%);
                    z-index: 55;
                    box-shadow: 12px 0 32px rgba(7, 25, 61, 0.45);
                }
                .erp-sidebar.is-mobile-open {
                    transform: translateX(0);
                }
            }

            @media print {
                .erp-topbar, .erp-sidebar { display: none !important; }
                .erp-workspace-body { display: block !important; background: #FFFFFF !important; }
                .erp-main-content { width: 100% !important; margin: 0 !important; padding: 0 !important; background: #FFFFFF !important; }
            }

            @if($erpHasColorOverrides)
                /* Dynamic Centralized Color Theme Variable Overrides — Complete Software & SVG Coverage */
                @if($isCustomErpTheme)
                    .erp-topbar {
                        background: linear-gradient(180deg, {{ $erpColors['section_heading_bg'] }} 0%, {{ $erpColors['top_main_heading'] }} 54%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 68%, #040d1e) 100%) !important;
                        border-bottom-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 70%, #FFFFFF) !important;
                        box-shadow: 0 5px 26px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 46%, transparent), 0 3px 10px rgba(2, 14, 48, 0.38) !important;
                    }
                    .erp-topbar::after {
                        background: linear-gradient(90deg, transparent, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 75%, #FFFFFF), #ffffff, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 75%, #FFFFFF), transparent) !important;
                    }
                    .erp-sidebar {
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 84%, #030a18) 0%, color-mix(in srgb, {{ $erpColors['btn_hover'] }} 76%, #020814) 55%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 58%, #010610) 100%) !important;
                        border-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 72%, #FFFFFF) !important;
                        box-shadow: 0 0 24px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 38%, transparent), 0 10px 26px rgba(2, 14, 48, 0.36), inset 0 1.5px 0 rgba(255,255,255,0.34) !important;
                    }
                    .erp-nav-item:not(.is-active):not(.is-flyout-open) {
                        border-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 52%, rgba(255,255,255,0.45)) !important;
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 72%, #071426) 0%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 64%, #040b18) 100%) !important;
                    }
                    .erp-nav-item:hover:not(.is-active):not(.is-flyout-open) {
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 88%, #FFFFFF) 0%, {{ $erpColors['top_main_heading'] }} 100%) !important;
                        border-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 42%, #FFFFFF) !important;
                        box-shadow: 0 0 18px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 56%, transparent), 0 6px 14px rgba(2, 24, 68, 0.36), inset 0 1.5px 0 rgba(255, 255, 255, 0.52) !important;
                    }
                    .erp-nav-item.is-active,
                    .erp-nav-item.is-flyout-open {
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 78%, #FFFFFF) 0%, {{ $erpColors['section_heading_bg'] }} 50%, {{ $erpColors['top_main_heading'] }} 100%) !important;
                        border-color: rgba(255, 255, 255, 0.85) !important;
                        box-shadow: 0 0 20px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 68%, transparent), inset 0 1.5px 0 rgba(255,255,255,0.65) !important;
                    }
                    .erp-nav-chev {
                        color: color-mix(in srgb, {{ $erpColors['section_bg'] }} 70%, #FFFFFF) !important;
                    }
                    .erp-sidebar-footer {
                        border-top-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 40%, rgba(255,255,255,0.18)) !important;
                    }
                    .erp-sidebar-firm-card {
                        border-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 45%, rgba(255,255,255,0.22)) !important;
                    }
                    .erp-sidebar-skyline::after {
                        display: none !important;
                        content: none !important;
                    }
                    /* Floating Right-Side Popover Submenu Card */
                    .erp-top-dropdown {
                        border-color: {{ $erpColors['input_border'] }} !important;
                    }
                    .erp-top-dd-head {
                        background: linear-gradient(90deg, {{ $erpColors['btn_hover'] }} 0%, {{ $erpColors['top_main_heading'] }} 100%) !important;
                        color: {{ $erpColors['main_heading_color'] }} !important;
                    }
                    .erp-prof-dd-header {
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['section_bg'] }} 60%, #FFFFFF) 0%, {{ $erpColors['section_bg'] }} 100%) !important;
                        border-bottom-color: {{ $erpColors['input_border'] }} !important;
                    }
                    .erp-prof-dd-avatar {
                        background: {{ $erpColors['btn_primary'] }} !important;
                    }
                    .erp-prof-dd-item:not(.is-logout) {
                        color: {{ $erpColors['heading_text'] }} !important;
                    }
                    .erp-prof-dd-item:not(.is-logout) i {
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    .erp-prof-dd-item:not(.is-logout):hover,
                    .erp-prof-dd-item:not(.is-logout).is-active {
                        background: {{ $erpColors['section_bg'] }} !important;
                        color: {{ $erpColors['top_main_heading'] }} !important;
                    }
                    .erp-flyout-card {
                        border-color: {{ $erpColors['border_line'] }} !important;
                        box-shadow: 0 22px 52px rgba(2, 24, 72, 0.32), 0 0 24px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 34%, transparent) !important;
                    }
                    .erp-flyout-head {
                        background: linear-gradient(125deg, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 76%, #020b1c) 0%, {{ $erpColors['top_main_heading'] }} 56%, {{ $erpColors['section_heading_bg'] }} 100%) !important;
                        color: {{ $erpColors['main_heading_color'] }} !important;
                    }
                    .erp-flyout-waves path:first-child {
                        fill: rgba(255, 255, 255, 0.20) !important;
                    }
                    .erp-flyout-waves path:last-child {
                        fill: rgba(255, 255, 255, 0.14) !important;
                    }
                    .erp-flyout-item {
                        background: linear-gradient(180deg, #FFFFFF 0%, color-mix(in srgb, {{ $erpColors['section_bg'] }} 55%, #FFFFFF) 62%, {{ $erpColors['section_bg'] }} 100%) !important;
                        border-color: {{ $erpColors['input_border'] }} !important;
                    }
                    .erp-flyout-item:hover,
                    .erp-flyout-item.is-sub-active {
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['section_bg'] }} 45%, #FFFFFF) 0%, {{ $erpColors['section_bg'] }} 100%) !important;
                        border-color: {{ $erpColors['border_line'] }} !important;
                        box-shadow: 0 4px 12px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 24%, transparent), inset 0 1px 0 #FFFFFF !important;
                    }
                    .erp-flyout-ico {
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['section_bg'] }} 45%, #FFFFFF) 0%, {{ $erpColors['section_bg'] }} 100%) !important;
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    .erp-flyout-sep {
                        background: {{ $erpColors['border_line'] }} !important;
                    }
                    .erp-flyout-label {
                        color: {{ $erpColors['heading_text'] }} !important;
                    }
                    body.is-erp-dashboard:not(.dash-night-shell) .erp-app-root,
                    body.is-erp-dashboard:not(.dash-night-shell) .erp-workspace-body {
                        background: linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 62%, #041226) 0%, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 48%, #072244) 55%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 68%, #030e1e) 100%) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on {
                        background: radial-gradient(ellipse 68% 58% at 22% 16%, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 36%, transparent) 0%, transparent 62%),
                                    radial-gradient(ellipse 58% 54% at 84% 78%, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 28%, transparent) 0%, transparent 60%),
                                    linear-gradient(180deg, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 72%, #020b1c) 0%, {{ $erpColors['top_main_heading'] }} 48%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 76%, #020a18) 100%) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-ambient-canvas {
                        background: radial-gradient(circle 420px at 26% 24%, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 24%, transparent) 0%, transparent 72%),
                                    radial-gradient(circle 380px at 78% 28%, rgba(255, 255, 255, 0.08) 0%, transparent 70%) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-lock-card {
                        border-color: {{ $erpColors['section_heading_bg'] }} !important;
                        box-shadow: 0 0 22px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 42%, transparent), 0 14px 28px rgba(2, 16, 52, 0.28), inset 0 1px 0 #FFFFFF !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-section-bar {
                        background: linear-gradient(180deg, {{ $erpColors['section_heading_bg'] }} 0%, {{ $erpColors['top_main_heading'] }} 62%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 76%, #020b1c) 100%) !important;
                        border-bottom-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 75%, #FFFFFF) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-curved-tab {
                        background: transparent !important;
                        color: {{ $erpColors['section_heading_text'] }} !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-tab-left > svg {
                        display: none !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-welcome-banner {
                        background: linear-gradient(135deg, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 78%, #041026) 0%, {{ $erpColors['top_main_heading'] }} 52%, {{ $erpColors['section_heading_bg'] }} 100%) !important;
                        border-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 75%, #FFFFFF) !important;
                        box-shadow: 0 0 32px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 58%, transparent), 0 16px 34px rgba(2, 18, 56, 0.36), inset 0 1px 0 rgba(255, 255, 255, 0.65) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-lamp-backdrop-orb {
                        background: radial-gradient(circle, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 46%, transparent) 0%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 38%, transparent) 55%, rgba(5, 36, 108, 0.08) 100%) !important;
                        border-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 55%, #FFFFFF) !important;
                        box-shadow: 0 0 38px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 52%, transparent), inset 0 0 24px rgba(255, 255, 255, 0.24) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-float-badge {
                        background: linear-gradient(145deg, {{ $erpColors['section_heading_bg'] }} 0%, color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 82%, #030d1e) 100%) !important;
                        border-color: color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 55%, #FFFFFF) !important;
                        box-shadow: 0 0 16px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 62%, transparent), 0 6px 12px rgba(0, 10, 32, 0.40), inset 0 1.5px 0 rgba(255, 255, 255, 0.55) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-qa-btn {
                        background: linear-gradient(180deg, #FFFFFF 0%, {{ $erpColors['section_bg'] }} 100%) !important;
                        border-color: {{ $erpColors['input_border'] }} !important;
                        border-bottom: 3.5px solid {{ $erpColors['border_line'] }} !important;
                        color: {{ $erpColors['heading_text'] }} !important;
                        box-shadow: 0 5px 14px color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 16%, transparent), inset 0 1.5px 0 #FFFFFF !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-qa-btn:hover {
                        border-color: {{ $erpColors['border_line'] }} !important;
                        background: linear-gradient(180deg, #FFFFFF 0%, color-mix(in srgb, {{ $erpColors['section_bg'] }} 85%, {{ $erpColors['border_line'] }}) 100%) !important;
                        box-shadow: 0 0 18px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 42%, transparent), 0 8px 18px color-mix(in srgb, {{ $erpColors['top_main_heading'] }} 22%, transparent) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-company-btn {
                        border-color: {{ $erpColors['input_border'] }} !important;
                        color: {{ $erpColors['heading_text'] }} !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-company-btn-ico {
                        background: linear-gradient(180deg, {{ $erpColors['section_heading_bg'] }} 0%, {{ $erpColors['top_main_heading'] }} 100%) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-view-btn {
                        background: linear-gradient(180deg, #FFFFFF 0%, {{ $erpColors['section_bg'] }} 100%) !important;
                        color: {{ $erpColors['heading_text'] }} !important;
                        border-color: {{ $erpColors['border_line'] }} !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-view-btn i {
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-on .dash-table thead th {
                        background: {{ $erpColors['table_header_bg'] }} !important;
                        color: {{ $erpColors['table_header_text'] }} !important;
                        border-bottom-color: {{ $erpColors['table_border'] }} !important;
                    }
                    body.is-erp-dashboard.dash-night-shell .erp-app-root,
                    body.is-erp-dashboard.dash-night-shell .erp-workspace-body,
                    body.is-erp-dashboard.dash-night-shell .erp-main-content {
                        background: linear-gradient(180deg, #020E2B 0%, #010A22 55%, #010615 100%) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-off {
                        background: radial-gradient(ellipse 62% 58% at 28% 34%, color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 18%, #04163D) 0%, transparent 72%),
                                    linear-gradient(180deg, #021132 0%, #010A20 58%, #010614 100%) !important;
                        color: #E2EEFF !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-off .dash-lock-card {
                        background: linear-gradient(165deg, rgba(6, 34, 92, 0.96) 0%, rgba(3, 19, 58, 0.98) 58%, rgba(2, 12, 42, 0.99) 100%) !important;
                        border-color: #229BFF !important;
                        box-shadow: 0 0 26px rgba(0, 150, 255, 0.32), 0 18px 36px rgba(0, 4, 18, 0.72), inset 0 0 24px rgba(14, 114, 232, 0.18) !important;
                        color: #F0F7FF !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-off .dash-section-bar {
                        background: linear-gradient(180deg, rgba(16, 78, 178, 0.85) 0%, rgba(6, 34, 94, 0.96) 100%) !important;
                        border-bottom-color: rgba(56, 189, 248, 0.42) !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-off .dash-curved-tab {
                        background: transparent !important;
                        color: #FFFFFF !important;
                    }
                    body.is-erp-dashboard .erp-dash-shell.lights-off .dash-welcome-banner {
                        background: radial-gradient(circle 220px at 78% 48%, rgba(14, 92, 204, 0.22) 0%, transparent 74%),
                                    linear-gradient(145deg, #031B4E 0%, #021238 58%, #010922 100%) !important;
                        border-color: #229BFF !important;
                    }
                @endif

                .erp-main-content [class*="-shell"]:not(.erp-dash-shell):not(.erp-pagi-shell),
                .erp-main-content [class*="-page"],
                .erp-main-content [class*="-page-wrap"],
                .erp-main-content .tender-enterprise-page {
                    background: var(--erp-page-bg) !important;
                    color: {{ $erpColors['normal_text'] }} !important;
                }
                .erp-main-content [class*="master-banner"],
                .erp-main-content .tcm-header-card,
                .erp-main-content .tcm-master-banner,
                .erp-main-content .ds-master-banner,
                .erp-main-content .dw-banner,
                .erp-main-content .cp-banner,
                .erp-main-content .ts-banner,
                .erp-main-content .act-banner,
                .erp-main-content .adv-masthead,
                .erp-main-content .chq-topbar,
                .erp-main-content .studio-topbar,
                .erp-main-content .bsn-banner,
                .erp-main-content .cmp-banner,
                .erp-main-content .lhd-banner,
                .erp-main-content .lh-banner,
                .erp-main-content .epf-banner,
                .erp-main-content .epe-banner,
                .erp-main-content .ep-banner,
                .erp-main-content .epr-banner,
                .erp-main-content .eps-banner,
                .erp-main-content .bi-banner,
                .erp-main-content .dba-banner,
                .erp-main-content .ii-banner,
                .erp-main-content .rs-banner,
                .erp-main-content .fs-banner,
                .erp-main-content .bk-banner,
                .erp-main-content .ad-banner,
                .erp-main-content .td-banner,
                .erp-main-content .tsp-banner,
                .erp-main-content .tdl-banner,
                .erp-main-content .dbr-banner,
                .erp-main-content .prof-card-banner,
                .erp-main-content .usr-banner,
                .erp-main-content .usrf-banner,
                .erp-main-content .rol-banner,
                .erp-main-content .ntf-banner {
                    background: linear-gradient(95deg, {{ $erpColors['top_main_heading'] }} 0%, {{ $erpColors['btn_hover'] }} 100%) !important;
                    color: {{ $erpColors['main_heading_color'] }} !important;
                    box-shadow: 0 8px 22px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 32%, transparent) !important;
                }
                .erp-main-content [class*="banner-wave"] path {
                    fill: rgba(255, 255, 255, 0.16) !important;
                }
                .erp-main-content [class*="banner-secretariat"] svg rect[fill^="#0"],
                .erp-main-content [class*="banner-secretariat"] svg path[fill^="#0"] {
                    fill: {{ $erpColors['top_main_heading'] }} !important;
                }
                .erp-main-content [class*="-curved-tab"]:not(svg):not([class*="-cap"]):not(.dash-curved-tab),
                .erp-main-content [class*="-section-tab"]:not(svg):not([class*="-cap"]):not(.epf-section-tab-green):not(.epe-section-tab-green),
                .erp-main-content .adv-panel-title,
                .erp-main-content .chq-tab-pill.is-blue,
                .erp-main-content .chq-section-bar > div:first-child:not(.chq-tab-wrap),
                .erp-main-content .ts-curved-tab {
                    background: linear-gradient(90deg, {{ $erpColors['top_main_heading'] }} 0%, {{ $erpColors['section_heading_bg'] }} 100%) !important;
                    color: {{ $erpColors['section_heading_text'] }} !important;
                }
                .erp-main-content svg[class*="-cap"] {
                    background: transparent !important;
                    border: 0 !important;
                }
                /* Dynamic SVG Curved Cap Fills (Kills hardcoded Blue caps on non-blue themes) */
                .erp-main-content [class*="-curved-tab"]:not(.dash-curved-tab) + svg path,
                .erp-main-content [class*="-section-tab"]:not(.epf-section-tab-green):not(.epe-section-tab-green) + svg path,
                .erp-main-content .adv-panel-title + svg path,
                .erp-main-content .chq-tab-wrap > svg path,
                .erp-main-content .dw-tab-group > svg path,
                .erp-main-content .ts-curved-tab + svg path,
                .erp-main-content [class*="-tab-left"]:not(.dash-tab-left) > svg path,
                .erp-main-content [class*="-tab-group"] > svg path,
                .erp-main-content [class*="-tab-wrap"] > svg path,
                .erp-main-content svg[class*="curved"] path,
                .erp-main-content svg[viewBox="0 0 34 48"]:not(.orig-doc-wrap svg) path,
                .erp-main-content [class*="-section-bar"]:not(.dash-section-bar) svg path[fill="#0866D9"],
                .erp-main-content [class*="-section-bar"]:not(.dash-section-bar) svg path[fill="#0052B4"],
                .erp-main-content [class*="-section-bar"]:not(.dash-section-bar) svg path[fill="#1565C0"],
                .erp-main-content [class*="-sec-bar"] svg path[fill="#0866D9"],
                .erp-main-content .adv-panel-head svg path[fill="#0866D9"] {
                    fill: {{ $erpColors['section_heading_bg'] }} !important;
                }
                .erp-main-content [class*="-section-bar"]:not(.dash-section-bar),
                .erp-main-content [class*="-sec-bar"],
                .erp-main-content .adv-panel-head,
                .erp-main-content .ts-sec-bar {
                    background: color-mix(in srgb, {{ $erpColors['section_bg'] }} 42%, #FFFFFF) !important;
                    border-bottom-color: {{ $erpColors['border_line'] }} !important;
                }
                .erp-main-content .tender-btn-primary,
                .erp-main-content [class*="-btn-primary"]:not(.dcc-btn-primary-banner),
                .erp-main-content [class*="-btn-save"],
                .erp-main-content .bill-hbtn-primary,
                .erp-main-content [class*="-btn-submit"],
                .erp-main-content .tr-btn-save,
                .erp-main-content .tdl-btn-add,
                .erp-main-content .tdl-btn-add-another,
                .erp-main-content .ep-btn-search,
                .erp-main-content .ep-btn-create,
                .erp-main-content .epf-btn-sm-blue,
                .erp-main-content .epr-btn-blue,
                .erp-main-content .epe-btn-add-doc,
                .erp-main-content .dba-btn-doc,
                .erp-main-content .dbl-btn-search,
                .erp-main-content .pic-btn-add,
                .erp-main-content .pic-btn-search,
                .erp-main-content .tcm-btn-search,
                .erp-main-content .tr-btn-search,
                .erp-main-content .ts-btn-primary {
                    background: linear-gradient(180deg, {{ $erpColors['btn_primary'] }} 0%, {{ $erpColors['btn_hover'] }} 100%) !important;
                    border-color: {{ $erpColors['btn_border'] }} !important;
                    color: {{ $erpColors['btn_text'] }} !important;
                    box-shadow: 0 4px 12px color-mix(in srgb, {{ $erpColors['btn_primary'] }} 32%, transparent) !important;
                }
                .erp-main-content .dcc-btn-primary-banner {
                    background: linear-gradient(180deg, {{ $erpColors['btn_primary'] }} 0%, {{ $erpColors['btn_hover'] }} 100%) !important;
                    border-color: rgba(255, 255, 255, 0.85) !important;
                    color: {{ $erpColors['btn_text'] }} !important;
                }
                .erp-main-content .ts-page-tab.is-active,
                .erp-main-content .ts-mod-link.is-active,
                .erp-main-content .ts-ctab-btn.is-active,
                .erp-main-content .erp-pagi-btn.is-active,
                .erp-main-content .erp-pagi-shell a[style*="#0066CC"] {
                    background: linear-gradient(180deg, {{ $erpColors['btn_primary'] }} 0%, {{ $erpColors['btn_hover'] }} 100%) !important;
                    border-color: {{ $erpColors['btn_border'] }} !important;
                    color: {{ $erpColors['btn_text'] }} !important;
                }
                .erp-main-content [class*="-section-card"],
                .erp-main-content [class*="-lock-card"]:not(.dash-lock-card),
                .erp-main-content [class*="-toolbar-card"],
                .erp-main-content [class*="-filter-card"],
                .erp-main-content .bill-card,
                .erp-main-content .pol-card,
                .erp-main-content .dbr-card,
                .erp-main-content .rtp-company-card,
                .erp-main-content .td-card,
                .erp-main-content .ts-card,
                .erp-main-content .ad-summary-card,
                .erp-main-content .cmp-card,
                .erp-main-content .cp-card,
                .erp-main-content .sec-card,
                .erp-main-content .studio-card,
                .erp-main-content .dw-card,
                .erp-main-content .tdl-section,
                .erp-main-content .tdl-footer,
                .erp-main-content .ep-section,
                .erp-main-content .ep-footer,
                .erp-main-content .epr-card,
                .erp-main-content .eps-card,
                .erp-main-content .epe-status-card,
                .erp-main-content .epf-status-card,
                .erp-main-content .tr-main-card,
                .erp-main-content .tr-cal-card,
                .erp-main-content .tr-view-card,
                .erp-main-content .tcm-view-card,
                .erp-main-content .tcm-flow-card,
                .erp-main-content .dcf-card,
                .erp-main-content .dcc-card,
                .erp-main-content .fr-card,
                .erp-main-content .hl-card,
                .erp-main-content .fs-card,
                .erp-main-content .ii-card,
                .erp-main-content .bk-card,
                .erp-main-content .adv-card,
                .erp-main-content .bnk-storage-card,
                .erp-main-content .dba-dept-card,
                .erp-main-content .dbl-report-card,
                .erp-main-content .ds-info-card,
                .erp-main-content .ds-pos-card,
                .erp-main-content .usrf-role-card,
                .erp-main-content .rol-overview-card,
                .erp-main-content .lhd-panel-card,
                .erp-main-content .lhd-center-card,
                .erp-main-content .lh-summary-card,
                .erp-main-content .lh-company-card,
                .erp-main-content .pic-directory-card,
                .erp-main-content .adv-panel,
                .erp-main-content .adv-sidebar,
                .erp-main-content .chq-card,
                .erp-main-content .tr-section-card,
                .erp-main-content .erp-pagi-shell {
                    border-color: {{ $erpColors['border_line'] }} !important;
                    box-shadow: 0 5px 16px color-mix(in srgb, {{ $erpColors['border_line'] }} 18%, transparent), 0 0 0 1px color-mix(in srgb, {{ $erpColors['section_heading_bg'] }} 14%, transparent) !important;
                }
                @if($isCustomErpTheme)
                    /* All curved section tab white-badge icons (outside green exceptions) */
                    .erp-main-content [class*="-tab-circle"]:not(.dash-tab-ico),
                    .erp-main-content [class*="-tab-circle"]:not(.dash-tab-ico) i,
                    .erp-main-content [class*="-tab-ico"]:not(.dash-tab-ico),
                    .erp-main-content [class*="-tab-ico"]:not(.dash-tab-ico) i,
                    .erp-main-content .td-tab-icon,
                    .erp-main-content .td-tab-icon i,
                    .erp-main-content .tcm-tab-icon,
                    .erp-main-content .tcm-tab-icon i,
                    .erp-main-content .tr-tab-icon,
                    .erp-main-content .tr-tab-icon i,
                    .erp-main-content .tender-tab-circle,
                    .erp-main-content .tender-tab-circle i,
                    .erp-main-content .ep-tab-ico i,
                    .erp-main-content .epr-tab-ico i,
                    .erp-main-content .eps-tab-ico i,
                    .erp-main-content .tdl-tab-ico,
                    .erp-main-content .tdl-tab-ico i,
                    .erp-main-content .chq-tab-pill.is-blue .chq-tab-ico {
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    /* Table headers, section-meta, pagination arrows, labels & inline blue icons outside print previews */
                    .erp-main-content .tender-label,
                    .erp-main-content .tender-toolbar-label,
                    .erp-main-content .ep-label,
                    .erp-main-content .epf-label,
                    .erp-main-content .epe-label,
                    .erp-main-content .td-label,
                    .erp-main-content .tr-label,
                    .erp-main-content .tcm-label,
                    .erp-main-content .bill-label,
                    .erp-main-content .pol-label,
                    .erp-main-content .chq-label,
                    .erp-main-content .adv-label,
                    .erp-main-content .cmp-label,
                    .erp-main-content .usr-label,
                    .erp-main-content .rol-label,
                    .erp-main-content .dba-label,
                    .erp-main-content .fr-label,
                    .erp-main-content .tdl-label {
                        color: {{ $erpColors['label_text'] }} !important;
                    }
                    .erp-main-content [class*="-icon-left"],
                    .erp-main-content [class*="-icon-right"],
                    .erp-main-content [class*="-icon-left"] i,
                    .erp-main-content [class*="-icon-right"] i,
                    .erp-main-content [class*="-select-chevron"],
                    .erp-main-content [class*="-select-chevron"] i,
                    .erp-main-content table:not(.dash-table):not(.orig-doc-wrap table) thead th i,
                    .erp-main-content [class*="-section-meta"] i,
                    .erp-main-content [class*="-sec-meta"] i,
                    .erp-main-content [class*="-ctrl-icon"],
                    .erp-main-content [class*="-btn-banner"] i,
                    .erp-main-content [class*="-banner-btn"] i,
                    .erp-main-content .tender-label i,
                    .erp-main-content .tender-select-chevron,
                    .erp-main-content .ep-ref-link,
                    .erp-main-content .ep-doc-name,
                    .erp-main-content .ep-doc-dl,
                    .erp-main-content label:not(.orig-doc-wrap label) i[class*="fa-"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *):not(.btn-success):not([class*="kpi-icon"]):not([class*="stat-icon"]):not(.qa-btn) > i[style*="#0866D9"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color:#0866D9"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color: #0866D9"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color:#0052B4"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color: #0052B4"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color:#1D4ED8"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color: #1D4ED8"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color:#2563EB"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color: #2563EB"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color:#0066CC"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color: #0066CC"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color:#0284C7"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) i[style*="color: #0284C7"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) span[style*="color:#0866D9"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) span[style*="color: #0866D9"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) a[style*="color:#0B5ED7"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) a[style*="color: #0B5ED7"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) div[style*="color:#0866D9"],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) strong[style*="color:#0866D9"] {
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-\[\#0866D9\],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-\[\#0052B4\],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-\[\#1D4ED8\],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-blue-600,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-blue-700,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-blue-800,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-sky-600,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .text-sky-700 {
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .border-\[\#1565C0\],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .border-\[\#0866D9\],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .border-\[\#0052B4\],
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .border-blue-200,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .border-blue-300,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .border-blue-400,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .border-blue-500 {
                        border-color: {{ $erpColors['input_border'] }} !important;
                    }
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .bg-\[\#0866D9\] {
                        background-color: {{ $erpColors['btn_primary'] }} !important;
                    }
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .bg-blue-50,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .bg-blue-50\/60,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .bg-blue-50\/80,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) .bg-blue-50\/90 {
                        background-color: color-mix(in srgb, {{ $erpColors['section_bg'] }} 62%, #FFFFFF) !important;
                    }
                    .erp-main-content input[type="radio"],
                    .erp-main-content input[type="checkbox"],
                    .erp-main-content .accent-\[\#0866D9\] {
                        accent-color: {{ $erpColors['btn_primary'] }} !important;
                    }
                    /* Form Inputs, Selects, Textareas, Ctrl Wraps & White Banner Action Buttons */
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]):not([type="hidden"]):not([type="range"]):not([type="color"]),
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) select,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) textarea,
                    .erp-main-content [class*="-ctrl-wrap"],
                    .erp-main-content .tender-dt-popover,
                    .erp-main-content .tender-upload-box,
                    .erp-main-content [class*="-upload-box"],
                    .erp-main-content .tender-pill-inactive {
                        border-color: {{ $erpColors['input_border'] }} !important;
                    }
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):focus,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) select:focus,
                    .erp-main-content :not(.orig-doc-wrap):not(.orig-doc-wrap *) textarea:focus,
                    .erp-main-content [class*="-ctrl-wrap"]:focus-within {
                        border-color: {{ $erpColors['input_focus_border'] }} !important;
                        box-shadow: 0 0 0 3px color-mix(in srgb, {{ $erpColors['input_focus_border'] }} 18%, transparent) !important;
                    }
                    .erp-main-content [class*="-btn-banner"]:not(.dcc-btn-primary-banner),
                    .erp-main-content .tdl-btn-banner,
                    .erp-main-content .tr-btn-banner {
                        border-color: {{ $erpColors['input_border'] }} !important;
                        color: {{ $erpColors['heading_text'] }} !important;
                    }
                    /* Soft View Action Circle Badges & Pagination Buttons */
                    .erp-main-content .tdl-circle-view,
                    .erp-main-content [class*="-circle-view"] {
                        background-color: {{ $erpColors['section_bg'] }} !important;
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    .erp-main-content .erp-pagi-btn.is-normal,
                    .erp-main-content .tdl-pg-btn:not(.active):not(.disabled),
                    .erp-main-content .ep-pg-btn:not(.is-active):not(.is-disabled),
                    .erp-main-content .tr-pg-btn:not(.is-active):not(.is-disabled),
                    .erp-main-content .tcm-pg-btn:not(.is-active):not(.is-disabled) {
                        border-color: {{ $erpColors['input_border'] }} !important;
                        color: {{ $erpColors['heading_text'] }} !important;
                    }
                    .erp-main-content .erp-pagi-btn.is-normal i {
                        color: {{ $erpColors['icon_color'] }} !important;
                    }
                    .erp-main-content .erp-pagi-btn.is-active,
                    .erp-main-content .tdl-pg-btn.active,
                    .erp-main-content .ep-pg-btn.is-active,
                    .erp-main-content .tr-pg-btn.is-active,
                    .erp-main-content .tcm-pg-btn.is-active {
                        background: linear-gradient(180deg, {{ $erpColors['btn_primary'] }} 0%, {{ $erpColors['btn_hover'] }} 100%) !important;
                        border-color: {{ $erpColors['btn_border'] }} !important;
                        color: {{ $erpColors['btn_text'] }} !important;
                        box-shadow: 0 4px 10px color-mix(in srgb, {{ $erpColors['btn_primary'] }} 32%, transparent) !important;
                    }
                    .erp-main-content .adv-side-pill.is-active.tone-blue,
                    .erp-main-content .adv-tab-slider.slider-blue {
                        background: linear-gradient(90deg, {{ $erpColors['top_main_heading'] }} 0%, {{ $erpColors['section_heading_bg'] }} 100%) !important;
                        border-color: {{ $erpColors['border_line'] }} !important;
                    }
                @endif
                .erp-main-content [class*="-table-box"],
                .erp-main-content [class*="-table-frame"],
                .erp-main-content [class*="-table-scroll"],
                .erp-main-content [class*="-table-outer"],
                .erp-main-content [class*="-table-wrap"],
                .erp-main-content .dcc-table-card {
                    border-color: {{ $erpColors['table_border'] }} !important;
                }
                /* Lock PDF-Preserving Table Styling on Custom Themes */
                @if($erpHasExplicitTableHeaderColor)
                    .erp-main-content table:not(.dash-table):not(.orig-doc-wrap table) thead th {
                        background: {{ $erpColors['table_header_bg'] }} !important;
                        color: {{ $erpColors['table_header_text'] }} !important;
                        border-color: color-mix(in srgb, {{ $erpColors['table_border'] }} 45%, #FFFFFF) !important;
                    }
                @else
                    .erp-main-content table:not(.dash-table):not(.orig-doc-wrap table) thead th {
                        background: color-mix(in srgb, {{ $erpColors['section_bg'] }} 78%, #FFFFFF) !important;
                        color: {{ $erpColors['table_total_text'] }} !important;
                        border-color: color-mix(in srgb, {{ $erpColors['border_line'] }} 26%, #FFFFFF) !important;
                    }
                @endif
                .erp-main-content table:not(.dash-table):not(.orig-doc-wrap table) tbody td {
                    background-color: #FFFFFF;
                    color: {{ $erpColors['table_body_text'] }};
                    border-color: color-mix(in srgb, {{ $erpColors['section_bg'] }} 88%, #CBD5E1) !important;
                }
                .erp-main-content table:not(.dash-table):not(.orig-doc-wrap table) tbody tr:hover td {
                    background-color: {{ $erpColors['table_row_hover'] }} !important;
                }
                .erp-main-content table:not(.dash-table):not(.orig-doc-wrap table) tfoot td,
                .erp-main-content .erp-table-total-row td {
                    background-color: {{ $erpColors['table_total_bg'] }} !important;
                    color: {{ $erpColors['table_total_text'] }} !important;
                }
            @endif

                /* Global UI Consistency Rules: Boxless 3D Master Header Icons, Uniform Section Tabs & Form Labels */
                .erp-master-3d-ico,
                .erp-main-content .tr-header-icon,
                .erp-main-content .tender-banner-icon-box,
                .erp-main-content .tcm-header-icon,
                .erp-main-content .td-banner-icon,
                .erp-main-content .ad-banner-icon,
                .erp-main-content .tsp-banner-icon,
                .erp-main-content .epf-banner-icon,
                .erp-main-content .epe-banner-icon,
                .erp-main-content .ep-banner-icon,
                .erp-main-content .epr-banner-icon,
                .erp-main-content .eps-banner-icon,
                .erp-main-content .bill-header-icon,
                .erp-main-content .pol-header-icon,
                .erp-main-content .dbr-header-icon,
                .erp-main-content .rtp-header-icon,
                .erp-main-content .fr-header-icon,
                .erp-main-content .hl-banner-icon,
                .erp-main-content .fs-banner-icon,
                .erp-main-content .chq-topbar-icon,
                .erp-main-content .dcf-banner-icon,
                .erp-main-content .dcc-header-icon,
                .erp-main-content .ds-banner-icon,
                .erp-main-content .pic-header-icon,
                .erp-main-content .dbl-header-icon,
                .erp-main-content .dba-banner-icon,
                .erp-main-content .bi-banner-icon,
                .erp-main-content .ii-banner-icon,
                .erp-main-content .rs-banner-icon,
                .erp-main-content .bnk-banner-icon,
                .erp-main-content .exp-master-icon,
                .erp-main-content .cmp-banner-icon,
                .erp-main-content .lhd-banner-icon,
                .erp-main-content .lh-banner-icon,
                .erp-main-content .bsn-banner-icon,
                .erp-main-content .usr-banner-icon,
                .erp-main-content .usrf-banner-icon,
                .erp-main-content .rol-banner-icon,
                .erp-main-content .act-banner-icon,
                .erp-main-content .adv-masthead-icon,
                .erp-main-content .tdl-banner-icon,
                .erp-main-content .ntf-banner-icon {
                    width: 54px !important;
                    height: 54px !important;
                    padding: 0 !important;
                    border: none !important;
                    border-radius: 0 !important;
                    background: transparent !important;
                    box-shadow: none !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    flex-shrink: 0 !important;
                }

                /* Unified Software-Wide KPI Card & Icon-Box Spring Bounce on Hover (P26-P27) */
                .erp-main-content .tr-kpi-card,
                .erp-main-content .tcm-kpi-card,
                .erp-main-content .tcm-fin-card,
                .erp-main-content .chq-wave-kpi,
                .erp-main-content .chq-kpi-box,
                .erp-main-content .pic-kpi-card,
                .erp-main-content .dbl-kpi-card,
                .erp-main-content .usr-wave-kpi,
                .erp-main-content .act-wave-kpi,
                .erp-main-content .tdl-stat-card,
                .erp-main-content .ntf-wave-kpi,
                .erp-main-content .adv-kpi-card,
                .erp-main-content .bsn-wave-kpi,
                .erp-main-content .cmp-wave-kpi,
                .erp-main-content .lh-summary-card,
                .erp-main-content .cp-kpi-card,
                .erp-main-content .dba-kpi-card,
                .erp-main-content .dcc-summary-card,
                .erp-main-content .ds-kpi-card,
                .erp-main-content .ep-kpi-card,
                .erp-main-content .epr-kpi-card,
                .erp-main-content .exp-wave-kpi,
                .erp-main-content .bnk-wave-kpi,
                .erp-main-content .rs-kpi-card,
                .erp-main-content .tsp-kpi-box,
                .erp-main-content .dash-mini-kpi,
                .erp-main-content .ad-sum-item {
                    transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.24s ease !important;
                }
                .erp-main-content .tr-kpi-card:hover,
                .erp-main-content .tcm-kpi-card:hover,
                .erp-main-content .tcm-fin-card:hover,
                .erp-main-content .chq-wave-kpi:hover,
                .erp-main-content .chq-kpi-box:hover,
                .erp-main-content .pic-kpi-card:hover,
                .erp-main-content .dbl-kpi-card:hover,
                .erp-main-content .usr-wave-kpi:hover,
                .erp-main-content .act-wave-kpi:hover,
                .erp-main-content .tdl-stat-card:hover,
                .erp-main-content .ntf-wave-kpi:hover,
                .erp-main-content .adv-kpi-card:hover,
                .erp-main-content .bsn-wave-kpi:hover,
                .erp-main-content .cmp-wave-kpi:hover,
                .erp-main-content .lh-summary-card:hover,
                .erp-main-content .cp-kpi-card:hover,
                .erp-main-content .dba-kpi-card:hover,
                .erp-main-content .dcc-summary-card:hover,
                .erp-main-content .ds-kpi-card:hover,
                .erp-main-content .ep-kpi-card:hover,
                .erp-main-content .epr-kpi-card:hover,
                .erp-main-content .exp-wave-kpi:hover,
                .erp-main-content .bnk-wave-kpi:hover,
                .erp-main-content .rs-kpi-card:hover,
                .erp-main-content .tsp-kpi-box:hover,
                .erp-main-content .dash-mini-kpi:hover,
                .erp-main-content .ad-sum-item:hover {
                    transform: translateY(-4px) !important;
                    box-shadow: 0 10px 22px rgba(15, 41, 74, 0.14) !important;
                }
                .erp-main-content .tcm-kpi-card.tcm-kpi-active:hover,
                .erp-main-content .tcm-fin-card.tcm-fin-active:hover,
                .erp-main-content .tdl-stat-card.is-active:hover,
                .erp-main-content .ntf-wave-kpi.is-active:hover {
                    transform: translateY(-6px) !important;
                }
                .erp-main-content .tr-kpi-icon-box,
                .erp-main-content .tcm-card-ico,
                .erp-main-content .chq-wave-kpi-icon,
                .erp-main-content .pic-kpi-icon,
                .erp-main-content .dbl-kpi-icon,
                .erp-main-content .usr-wave-ico,
                .erp-main-content .act-wave-ico,
                .erp-main-content .tdl-stat-icon,
                .erp-main-content .ntf-wave-ico,
                .erp-main-content .adv-kpi-icon,
                .erp-main-content .bsn-wave-ico,
                .erp-main-content .cmp-wave-ico,
                .erp-main-content .lh-summary-icon,
                .erp-main-content .cp-kpi-ico,
                .erp-main-content .dba-kpi-icon,
                .erp-main-content .dcc-summary-icon,
                .erp-main-content .ds-kpi-icon,
                .erp-main-content .ep-kpi-icon,
                .erp-main-content .epr-kpi-ico,
                .erp-main-content .exp-wave-kpi-ico,
                .erp-main-content .bnk-wave-ico,
                .erp-main-content .rs-kpi-ico,
                .erp-main-content .tsp-kpi-ico,
                .erp-main-content .dash-mini-ico,
                .erp-main-content .ad-sum-icon {
                    transition: transform 0.30s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.24s ease !important;
                }
                .erp-main-content :hover > .tr-kpi-icon-box,
                .erp-main-content :hover > .tcm-card-ico,
                .erp-main-content :hover > .chq-wave-kpi-icon,
                .erp-main-content :hover > .pic-kpi-icon,
                .erp-main-content :hover > .dbl-kpi-icon,
                .erp-main-content :hover > .usr-wave-ico,
                .erp-main-content :hover > .act-wave-ico,
                .erp-main-content :hover > .tdl-stat-icon,
                .erp-main-content :hover > .ntf-wave-ico,
                .erp-main-content :hover > .adv-kpi-icon,
                .erp-main-content :hover > .bsn-wave-ico,
                .erp-main-content :hover > .cmp-wave-ico,
                .erp-main-content :hover > .lh-summary-icon,
                .erp-main-content :hover > .cp-kpi-ico,
                .erp-main-content :hover > .dba-kpi-icon,
                .erp-main-content :hover > .dcc-summary-icon,
                .erp-main-content :hover > .ds-kpi-icon,
                .erp-main-content :hover > .ep-kpi-icon,
                .erp-main-content :hover > .epr-kpi-ico,
                .erp-main-content :hover > .exp-wave-kpi-ico,
                .erp-main-content :hover > .bnk-wave-ico,
                .erp-main-content :hover > .rs-kpi-ico,
                .erp-main-content :hover > .tsp-kpi-ico,
                .erp-main-content :hover > .dash-mini-ico,
                .erp-main-content :hover > .ad-sum-icon {
                    transform: translateY(-2px) scale(1.10) rotate(-4deg) !important;
                }
                /* Global KPI & Summary Card Layout: Icon Box Left-Aligned, Card Content Center-Aligned */
                .erp-main-content .tr-kpi-card,
                .erp-main-content .tcm-kpi-card,
                .erp-main-content .tcm-fin-card,
                .erp-main-content .chq-wave-kpi,
                .erp-main-content .pic-kpi-card,
                .erp-main-content .dbl-kpi-card,
                .erp-main-content .usr-wave-kpi,
                .erp-main-content .act-wave-kpi,
                .erp-main-content .tdl-stat-card,
                .erp-main-content .ntf-wave-kpi,
                .erp-main-content .adv-kpi-card,
                .erp-main-content .bsn-wave-kpi,
                .erp-main-content .cp-kpi-card,
                .erp-main-content .dba-kpi-card,
                .erp-main-content .ep-kpi-card,
                .erp-main-content .epr-kpi-card,
                .erp-main-content .exp-wave-kpi,
                .erp-main-content .bnk-wave-kpi,
                .erp-main-content .rs-kpi-card,
                .erp-main-content .tsp-kpi-box,
                .erp-main-content .dash-mini-kpi,
                .erp-main-content .dash-budget-stat,
                .erp-main-content .tcm-sd-mini,
                .erp-main-content .tcm-fin-box,
                .erp-main-content .ds-mini-kpi,
                .erp-main-content .ad-sum-item {
                    justify-content: flex-start !important;
                }
                .erp-main-content .tr-kpi-content,
                .erp-main-content .tcm-card-content,
                .erp-main-content .chq-wave-kpi-body,
                .erp-main-content .pic-kpi-body,
                .erp-main-content .dbl-kpi-body,
                .erp-main-content .usr-wave-body,
                .erp-main-content .act-wave-body,
                .erp-main-content .tdl-stat-body,
                .erp-main-content .ntf-wave-body,
                .erp-main-content .adv-kpi-body,
                .erp-main-content .bsn-wave-body,
                .erp-main-content .cmp-wave-body,
                .erp-main-content .cp-kpi-body,
                .erp-main-content .dba-kpi-body,
                .erp-main-content .ds-kpi-text,
                .erp-main-content .ds-mini-kpi > div:last-child,
                .erp-main-content .ep-kpi-content,
                .erp-main-content .epr-kpi-body,
                .erp-main-content .exp-wave-kpi-body,
                .erp-main-content .bnk-wave-body,
                .erp-main-content .rs-kpi-body,
                .erp-main-content .tsp-kpi-body,
                .erp-main-content .dash-mini-meta,
                .erp-main-content .dash-budget-stat > .min-w-0,
                .erp-main-content .stat-card-3d:not(.stat-card-vertical) > .min-w-0.flex-1,
                .erp-main-content .tcm-sd-mini > div,
                .erp-main-content .tcm-fin-box > div,
                .erp-main-content .ad-sum-item > div:not(.ad-sum-icon),
                .erp-main-content .lh-summary-left > div:last-child {
                    flex: 1 1 auto !important;
                    min-width: 0 !important;
                    text-align: center !important;
                }
                .erp-main-content .stat-card-3d:not(.stat-card-vertical) .stat-card-label,
                .erp-main-content .stat-card-3d:not(.stat-card-vertical) .stat-card-value,
                .erp-main-content .exp-wave-kpi-val,
                .erp-main-content .bnk-wave-val {
                    justify-content: center !important;
                    text-align: center !important;
                }

                .erp-master-3d-ico-sm {
                    width: 42px !important;
                    height: 42px !important;
                    padding: 0 !important;
                    border: none !important;
                    border-radius: 0 !important;
                    background: transparent !important;
                    box-shadow: none !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    flex-shrink: 0 !important;
                }

                /* Uniform Section Tab Font Size (16px) & Icon Circle Size (30px / 15px) Across Software */
                .erp-main-content [class*="-section-bar"]:not(.chq-section-bar),
                .erp-main-content [class*="-section-strip"],
                .erp-main-content .adv-panel-head {
                    min-height: 46px !important;
                }
                .erp-main-content [class*="-curved-tab"]:not(svg):not([class*="-cap"]),
                .erp-main-content [class*="-section-tab"]:not(svg):not([class*="-cap"]),
                .erp-main-content .adv-panel-title,
                .erp-main-content .ts-curved-tab {
                    font-size: 16px !important;
                    font-weight: 700 !important;
                    line-height: 22px !important;
                    gap: 10px !important;
                }
                .erp-main-content [class*="-curved-tab-cap"],
                .erp-main-content svg[class*="-curved-cap"],
                .erp-main-content [class*="-curved-tab"] + svg[viewBox="0 0 34 48"],
                .erp-main-content [class*="-section-tab"] + svg[viewBox="0 0 34 48"] {
                    height: auto !important;
                    min-height: 46px !important;
                }
                .erp-main-content [class*="-curved-tab"] [class*="-tab-circle"],
                .erp-main-content [class*="-curved-tab"] [class*="-tab-ico"],
                .erp-main-content [class*="-curved-tab"] [class*="-tab-icon"],
                .erp-main-content [class*="-section-tab"] [class*="-tab-circle"],
                .erp-main-content [class*="-section-tab"] [class*="-tab-ico"],
                .erp-main-content [class*="-section-tab"] [class*="-tab-icon"],
                .erp-main-content .adv-panel-title .adv-tab-ico,
                .erp-main-content .ts-curved-tab .ts-tab-ico,
                .erp-main-content .chq-tab-pill .chq-tab-ico {
                    width: 30px !important;
                    height: 30px !important;
                    min-width: 30px !important;
                    min-height: 30px !important;
                    border-radius: 50% !important;
                    background: #FFFFFF !important;
                    border: none !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    flex-shrink: 0 !important;
                    font-size: 15px !important;
                    line-height: 1 !important;
                    box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16) !important;
                }
                .erp-main-content [class*="-curved-tab"]:not(.dash-curved-tab):not(.epf-section-tab-green):not(.epe-section-tab-green) [class*="-tab-circle"],
                .erp-main-content [class*="-section-tab"]:not(.epf-section-tab-green):not(.epe-section-tab-green) [class*="-tab-ico"],
                .erp-main-content [class*="-section-tab"]:not(.epf-section-tab-green):not(.epe-section-tab-green) [class*="-tab-icon"],
                .erp-main-content .adv-panel-title .adv-tab-ico {
                    color: var(--erp-icon-color, #0866D9) !important;
                }
                .erp-main-content .dash-curved-tab .dash-tab-ico {
                    width: 30px !important;
                    height: 30px !important;
                    min-width: 30px !important;
                    min-height: 30px !important;
                    border-radius: 50% !important;
                    background: #FFFFFF !important;
                    color: var(--erp-icon-color, #0866D9) !important;
                    border: none !important;
                    font-size: 15px !important;
                    box-shadow: 0 2px 6px rgba(0, 18, 52, 0.22) !important;
                }
                .erp-main-content [class*="-tab-circle"] i,
                .erp-main-content [class*="-tab-ico"] i,
                .erp-main-content [class*="-tab-icon"] i {
                    font-size: 15px !important;
                    line-height: 1 !important;
                }
                .erp-main-content [class*="-curved-tab"] > i,
                .erp-main-content [class*="-section-tab"] > i,
                .erp-main-content .adv-panel-title > i {
                    width: 30px !important;
                    height: 30px !important;
                    min-width: 30px !important;
                    min-height: 30px !important;
                    border-radius: 50% !important;
                    background: #FFFFFF !important;
                    color: var(--erp-icon-color, #0866D9) !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    flex-shrink: 0 !important;
                    font-size: 15px !important;
                    line-height: 1 !important;
                    box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16) !important;
                }
                .erp-main-content [class*="-tab-circle"] svg,
                .erp-main-content [class*="-tab-ico"] svg,
                .erp-main-content [class*="-tab-icon"] svg {
                    width: 15px !important;
                    height: 15px !important;
                }

                /* Uniform Form Field Label Size Software-Wide (Matches Create New Tender 13px / 700) */
                .erp-main-content .tender-label,
                .erp-main-content .bill-field-label,
                .erp-main-content .pol-field-label,
                .erp-main-content .dbr-field-label,
                .erp-main-content .cmp-field-label,
                .erp-main-content .act-field-label,
                .erp-main-content .bsn-filter-lbl,
                .erp-main-content .pic-form-label,
                .erp-main-content .epf-field label,
                .erp-main-content .epe-field label,
                .erp-main-content .ep-field label,
                .erp-main-content .epr-lbl,
                .erp-main-content .td-field-label,
                .erp-main-content .td-inline-label,
                .erp-main-content .dcf-label,
                .erp-main-content .dcc-field-label,
                .erp-main-content .ds-label,
                .erp-main-content .adv-label,
                .erp-main-content .adv-field label,
                .erp-main-content .chq-label,
                .erp-main-content .chq-field label,
                .erp-main-content .fr-label,
                .erp-main-content .fs-label,
                .erp-main-content .hl-label,
                .erp-main-content .tdl-label,
                .erp-main-content .tdl-field-box label,
                .erp-main-content .usrf-label,
                .erp-main-content .rs-label,
                .erp-main-content .bi-label,
                .erp-main-content .bi-field label,
                .erp-main-content .ii-label,
                .erp-main-content .ii-field label,
                .erp-main-content .dba-label,
                .erp-main-content .dba-field label,
                .erp-main-content .bnk-label,
                .erp-main-content .bnk-field label,
                .erp-main-content .exp-label,
                .erp-main-content .ad-label,
                .erp-main-content .lhd-label,
                .erp-main-content .dbl-field-label,
                .erp-main-content .tsp-f-label,
                .erp-main-content .prof-label,
                .erp-main-content .cp-label,
                .erp-main-content [class*="-field-label"],
                .erp-main-content [class*="-form-label"] {
                    font-size: 13px !important;
                    font-weight: 700 !important;
                    line-height: 1.35 !important;
                    white-space: normal !important;
                }

                @if($erpHasFontOverrides)
                /* Dynamic Centralized Font System Variable Overrides (Zero Italic) */
                .erp-main-content,
                .erp-main-content *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not(.orig-doc-wrap):not(.orig-doc-wrap *) {
                    font-family: var(--erp-font-family) !important;
                    font-style: normal !important;
                }
                .erp-main-content {
                    font-size: var(--erp-font-size) !important;
                    font-weight: var(--erp-body-weight) !important;
                }
                .erp-main-content h1:not(.orig-doc-wrap h1):not(.dash-greeting-text), .erp-main-content .erp-title-heading {
                    font-size: var(--erp-heading-size) !important;
                    font-weight: var(--erp-heading-weight) !important;
                }
                .erp-main-content [class*="-curved-tab"]:not(svg):not([class*="-cap"]):not(.dash-curved-tab),
                .erp-main-content [class*="-section-tab"]:not(svg):not([class*="-cap"]) {
                    font-size: var(--erp-section-size) !important;
                    font-weight: var(--erp-section-weight) !important;
                }
                .erp-main-content table:not(.orig-doc-wrap table) thead th {
                    font-size: var(--erp-table-heading-size) !important;
                    font-weight: var(--erp-table-heading-weight) !important;
                }
                .erp-main-content label:not(.orig-doc-wrap label) {
                    font-size: var(--erp-label-size) !important;
                    font-weight: var(--erp-label-weight) !important;
                }
            @endif
        </style>

        <style id="erp-tailwind-compat-css">
            /* Exact Tailwind utility compat layer for custom classes added after precompiled CSS bundle */
            .bg-\[\#F5F8FE\] { background-color: #F5F8FE; }
            .bg-\[\#F8FBFF\] { background-color: #F8FBFF; }
            .bg-\[\#EAF3FE\] { background-color: #EAF3FE; }
            .bg-\[\#EFF6FF\] { background-color: #EFF6FF; }
            .bg-\[\#E3F2FD\] { background-color: #E3F2FD; }
            .bg-\[\#0866D9\] { background-color: #0866D9; }
            .bg-\[\#0052B4\] { background-color: #0052B4; }
            .bg-\[\#0EA5E9\] { background-color: #0EA5E9; }
            .bg-\[\#16A34A\] { background-color: #16A34A; }
            .bg-\[\#0284C7\] { background-color: #0284C7; }
            .bg-\[\#7C3AED\] { background-color: #7C3AED; }
            .bg-\[\#DC2626\] { background-color: #DC2626; }
            .bg-\[\#FF9800\] { background-color: #FF9800; }
            .bg-blue-50\/60 { background-color: rgba(239, 246, 255, 0.6); }
            .bg-white\/15 { background-color: rgba(255, 255, 255, 0.15); }
            .bg-white\/55 { background-color: rgba(255, 255, 255, 0.55); }
            .bg-red-50 { background-color: #FEF2F2; }
            .bg-red-700 { background-color: #B91C1C; }
            .bg-amber-400 { background-color: #FBBF24; }
            .hover\:bg-blue-50\/60:hover { background-color: rgba(239, 246, 255, 0.6); }
            .hover\:bg-\[\#0052B4\]:hover { background-color: #0052B4; }
            .hover\:bg-red-700:hover { background-color: #B91C1C; }
            .hover\:opacity-95:hover { opacity: 0.95; }
            .hover\:border-\[\#0866D9\]:hover { border-color: #0866D9; }
            .from-\[\#0052B4\] { --tw-gradient-from: #0052B4; --tw-gradient-to: rgba(0, 82, 180, 0); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
            .to-\[\#0EA5E9\] { --tw-gradient-to: #0EA5E9; }
            .to-\[\#0866D9\] { --tw-gradient-to: #0866D9; }
            .text-\[\#0866D9\] { color: #0866D9; }
            .text-\[\#0052B4\] { color: #0052B4; }
            .text-\[\#0B2863\] { color: #0B2863; }
            .text-\[\#15803D\] { color: #15803D; }
            .text-\[\#16A34A\] { color: #16A34A; }
            .text-\[\#B45309\] { color: #B45309; }
            .text-\[\#DC2626\] { color: #DC2626; }
            .text-\[\#DCEEFF\] { color: #DCEEFF; }
            .text-red-900 { color: #7F1D1D; }
            .text-red-800 { color: #991B1B; }
            .text-red-700 { color: #B91C1C; }
            .text-sky-100 { color: #E0F2FE; }
            .text-sky-200 { color: #BAE6FD; }
            .border-\[\#BFD7F4\] { border-color: #BFD7F4; }
            .border-\[\#C9E1FF\] { border-color: #C9E1FF; }
            .border-\[\#9DC0EC\] { border-color: #9DC0EC; }
            .border-\[\#0866D9\] { border-color: #0866D9; }
            .border-\[\#E2EEFB\] { border-color: #E2EEFB; }
            .border-\[\#DCEBFA\] { border-color: #DCEBFA; }
            .border-\[\#1565C0\] { border-color: #1565C0; }
            .border-\[\#D5E5F7\] { border-color: #D5E5F7; }
            .border-white\/35 { border-color: rgba(255, 255, 255, 0.35); }
            .border-white\/50 { border-color: rgba(255, 255, 255, 0.5); }
            .border-white\/80 { border-color: rgba(255, 255, 255, 0.8); }
            .border-black\/10 { border-color: rgba(0, 0, 0, 0.1); }
            .border-red-400 { border-color: #F87171; }
            .border-red-300 { border-color: #FCA5A5; }
            .accent-\[\#0866D9\] { accent-color: #0866D9; }
            .accent-emerald-600 { accent-color: #059669; }
            .text-\[12\.5px\] { font-size: 12.5px; }
            .text-\[14px\] { font-size: 14px; }
            .text-\[7px\] { font-size: 7px; }
            .text-\[8\.5px\] { font-size: 8.5px; }
            .text-\[14\.5px\] { font-size: 14.5px; }
            .text-\[17px\] { font-size: 17px; }
            .text-\[19px\] { font-size: 19px; }
            .text-\[20px\] { font-size: 20px; }

            /* Missing Spacing, Grid, Gradient & Color Compat Utilities */
            .bg-gradient-to-b { background-image: linear-gradient(to bottom, var(--tw-gradient-stops)); }
            .from-\[\#1E7BE5\] { --tw-gradient-from: #1E7BE5; --tw-gradient-to: rgba(30, 123, 229, 0); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
            .from-stone-900 { --tw-gradient-from: #1c1917; --tw-gradient-to: rgba(28, 25, 23, 0); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
            .via-stone-800 { --tw-gradient-to: rgba(41, 37, 36, 0); --tw-gradient-stops: var(--tw-gradient-from), #292524, var(--tw-gradient-to); }
            .to-stone-900 { --tw-gradient-to: #1c1917; }
            .bg-\[\#1565C0\] { background-color: #1565C0; }
            .bg-\[\#F4F8FF\] { background-color: #F4F8FF; }
            .bg-\[\#FCFAF7\] { background-color: #FCFAF7; }
            .bg-\[\#ede5d8\] { background-color: #EDE5D8; }
            .bg-blue-100\/80 { background-color: rgba(219, 234, 254, 0.8); }
            .bg-blue-50\/80 { background-color: rgba(239, 246, 255, 0.8); }
            .bg-cyan-50 { background-color: #ECFEFF; }
            .bg-cyan-50\/80 { background-color: rgba(236, 254, 255, 0.8); }
            .bg-orange-50\/80 { background-color: rgba(255, 247, 237, 0.8); }
            .bg-purple-50 { background-color: #FAF5FF; }
            .bg-slate-900\/55 { background-color: rgba(15, 23, 42, 0.55); }
            .bg-stone-800 { background-color: #292524; }
            .bg-stone-900\/60 { background-color: rgba(28, 25, 23, 0.6); }
            .hover\:bg-\[\#047857\]:hover { background-color: #047857; }
            .hover\:bg-blue-50\/70:hover { background-color: rgba(239, 246, 255, 0.7); }
            .hover\:bg-orange-50\/20:hover { background-color: rgba(255, 247, 237, 0.2); }
            .hover\:bg-stone-900:hover { background-color: #1c1917; }
            .hover\:bg-white\/25:hover { background-color: rgba(255, 255, 255, 0.25); }
            .hover\:border-orange-400:hover { border-color: #FB923C; }
            .hover\:text-\[\#0B2863\]:hover { color: #0B2863; }
            .hover\:text-emerald-950:hover { color: #022C22; }
            .border-\[\#0052B4\] { border-color: #0052B4; }
            .border-\[\#065F46\] { border-color: #065F46; }
            .border-\[\#0B2863\] { border-color: #0B2863; }
            .border-\[\#6EE7B7\] { border-color: #6EE7B7; }
            .border-\[\#93C5FD\] { border-color: #93C5FD; }
            .border-\[\#B6D4F6\] { border-color: #B6D4F6; }
            .border-\[\#BFD9F8\] { border-color: #BFD9F8; }
            .border-\[\#C5DDF7\] { border-color: #C5DDF7; }
            .border-\[\#DCE8F8\] { border-color: #DCE8F8; }
            .border-\[\#FDBA74\] { border-color: #FDBA74; }
            .border-\[\#d8d0c5\] { border-color: #D8D0C5; }
            .border-cyan-300 { border-color: #67E8F9; }
            .border-emerald-600 { border-color: #059669; }
            .border-orange-200\/60 { border-color: rgba(254, 215, 170, 0.6); }
            .border-orange-600 { border-color: #EA580C; }
            .border-stone-100 { border-color: #F5F5F4; }
            .border-stone-400 { border-color: #A8A29E; }
            .focus\:border-\[\#0866D9\]:focus { border-color: #0866D9; }
            .focus\:border-blue-600:focus { border-color: #2563EB; }
            .text-\[\#0b2863\] { color: #0B2863; }
            .text-\[\#173870\] { color: #173870; }
            .text-\[\#1B4332\] { color: #1B4332; }
            .text-\[\#2B2D4B\] { color: #2B2D4B; }
            .text-\[\#315D32\] { color: #315D32; }
            .text-\[\#7C2D12\] { color: #7C2D12; }
            .text-\[\#B94E00\] { color: #B94E00; }
            .text-\[\#C2410C\], .text-\[\#c2410c\] { color: #C2410C; }
            .gap-x-3 { column-gap: 0.75rem; }
            .gap-x-5 { column-gap: 1.25rem; }
            .gap-y-2 { row-gap: 0.5rem; }
            .gap-y-3\.5 { row-gap: 0.875rem; }
            .p-7 { padding: 1.75rem; }
            .pt-1\.5 { padding-top: 0.375rem; }
            .pt-2\.5 { padding-top: 0.625rem; }
            .pb-1\.5 { padding-bottom: 0.375rem; }
            .py-0\.2 { padding-top: 0.05rem; padding-bottom: 0.05rem; }
            .py-10 { padding-top: 2.5rem; padding-bottom: 2.5rem; }
            .pl-0 { padding-left: 0; }
            .pl-5 { padding-left: 1.25rem; }
            .m-0 { margin: 0; }
            .mx-1 { margin-left: 0.25rem; margin-right: 0.25rem; }
            .mt-0 { margin-top: 0; }
            .mb-0 { margin-bottom: 0; }
            .mt-8 { margin-top: 2rem; }
            .w-4\/5 { width: 80%; }
            .w-\[64px\] { width: 64px; }
            .h-\[64px\] { height: 64px; }
            .h-14\.5 { height: 3.625rem; }
            .h-\[90vh\] { height: 90vh; }
            .min-h-\[60px\] { min-height: 60px; }
            .min-h-\[148px\] { min-height: 148px; }
            .min-h-\[500px\] { min-height: 500px; }
            .min-h-\[650px\] { min-height: 650px; }
            .min-w-\[200px\] { min-width: 200px; }
            .min-w-\[210px\] { min-width: 210px; }
            .max-h-44 { max-height: 11rem; }
            .max-h-48 { max-height: 12rem; }
            .max-h-72 { max-height: 18rem; }
            .max-w-\[160px\] { max-width: 160px; }
            .max-w-\[175px\] { max-width: 175px; }
            .max-w-\[180px\] { max-width: 180px; }
            .max-w-\[190px\] { max-width: 190px; }
            .max-w-\[98\%\] { max-width: 98%; }
            @media (min-width: 640px) {
                .sm\:col-span-4 { grid-column: span 4 / span 4; }
                .sm\:grid-cols-6 { grid-template-columns: repeat(6, minmax(0, 1fr)); }
                .sm\:p-3\.5 { padding: 0.875rem; }
                .sm\:p-4 { padding: 1rem; }
                .sm\:pr-2 { padding-right: 0.5rem; }
                .sm\:top-0 { top: 0; }
            }
            @media (min-width: 768px) {
                .md\:grid-cols-12 { grid-template-columns: repeat(12, minmax(0, 1fr)); }
                .md\:col-span-5 { grid-column: span 5 / span 5; }
                .md\:col-span-7 { grid-column: span 7 / span 7; }
            }

            /* Global Select Dropdown Option Breathing Space (Software-Wide) */
            select option {
                padding: 8px 12px;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.55;
            }
            @supports (appearance: base-select) {
                html body select:not([multiple]):not([size]):not(.no-base-select) {
                    appearance: base-select !important;
                    -webkit-appearance: base-select !important;
                    align-items: center;
                    gap: 6px;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select)::picker(select) {
                    appearance: base-select;
                    background: #FFFFFF;
                    border: 1.5px solid #7CA9E6;
                    border-radius: 10px;
                    padding: 5px;
                    margin-top: 3px;
                    box-shadow: 0 12px 28px rgba(15, 41, 74, 0.18);
                    width: max-content;
                    min-width: anchor-size(width);
                    max-height: 290px;
                    overflow-y: auto;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select) option {
                    display: flex;
                    align-items: center;
                    padding: 8px 13px;
                    min-height: 33px;
                    border-radius: 7px;
                    font-size: 13px;
                    font-weight: 600;
                    line-height: 1.45;
                    color: #0F172A;
                    background: #FFFFFF;
                    cursor: pointer;
                    white-space: nowrap;
                    transition: background-color 0.12s ease, color 0.12s ease;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select) option::checkmark {
                    display: none;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select) option:hover,
                html body select:not([multiple]):not([size]):not(.no-base-select) option:focus {
                    background: #EFF6FF;
                    color: #0052B4;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select) option:checked {
                    background: #0866D9;
                    color: #FFFFFF;
                    font-weight: 700;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select)[data-custom-arrow="1"]::picker-icon {
                    display: none !important;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select):not([data-custom-arrow="1"])::picker-icon {
                    color: #0B2863;
                    font-size: 10px;
                    margin-left: auto;
                    flex-shrink: 0;
                    transition: transform 0.15s ease;
                }
                html body select:not([multiple]):not([size]):not(.no-base-select):open::picker-icon {
                    transform: rotate(180deg);
                }
            }
            .shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
            .z-40 { z-index: 40; }
            .z-95 { z-index: 95; }
            .backdrop-blur-\[1px\] { backdrop-filter: blur(1px); }
            .backdrop-blur-\[2px\] { backdrop-filter: blur(2px); }
            .grid-cols-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
            @media (min-width: 640px) {
                .sm\:grid-cols-6 { grid-template-columns: repeat(6, minmax(0, 1fr)); }
            }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#F5F8FE] {{ request()->routeIs('dashboard') ? 'is-erp-dashboard' : '' }} {{ !empty($hideSidebar) ? 'is-erp-no-sidebar' : '' }}" x-data="{ sidebarOpen: false, sidebarCollapsed: localStorage.getItem('erp_sidebar_collapsed') === '1' }">
        @include('partials.svg_3d_defs')
        <div class="min-h-screen flex flex-col w-full erp-app-root bg-[#F5F8FE]">
            <!-- Top Executive Header Bar -->
            @include('layouts.navigation')

            <!-- Workspace Body: Left Sidebar + Page Content -->
            <div class="erp-workspace-body">
                @auth
                    @if(empty($hideSidebar))
                        @include('layouts.sidebar')
                    @endif
                @endauth

                <div class="erp-main-content">
                    @isset($header)
                        <header class="bg-white border-b border-slate-200 shadow-xs no-print print:hidden">
                            <div class="w-full px-4 sm:px-6 lg:px-8 py-4">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <main class="w-full">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>

        @include('partials.erp_global_popup')
        @include('partials.erp_bulk_delete_helper')
        @include('partials.erp_tender_reminder_modal')
        @include('bills.partials.document_design_runtime')

        <script>
            (function () {
                // Prevent duplicate dropdown chevron when Chromium base-select picker is active
                function markCustomSelectArrows(root) {
                    (root || document).querySelectorAll('select:not([multiple]):not([size])').forEach(function (sel) {
                        var hasCustom = false;
                        try {
                            var bg = window.getComputedStyle(sel).backgroundImage;
                            if (bg && bg !== 'none' && bg.indexOf('url(') !== -1) {
                                hasCustom = true;
                            }
                        } catch (e) {}
                        if (!hasCustom && sel.parentElement) {
                            var kids = sel.parentElement.children;
                            for (var i = 0; i < kids.length; i++) {
                                var el = kids[i];
                                if (el === sel) continue;
                                var cls = (el.className || '').toString();
                                var isAbsIcon = false;
                                try {
                                    isAbsIcon = window.getComputedStyle(el).position === 'absolute' && !!el.querySelector('svg, i');
                                } catch (e) {}
                                if (cls.indexOf('chevron') !== -1 || cls.indexOf('caret') !== -1 || cls.indexOf('select-arrow') !== -1 || !!el.querySelector('i.fa-chevron-down, i.fa-caret-down, i.fa-angle-down') || isAbsIcon) {
                                    hasCustom = true;
                                    break;
                                }
                            }
                        }
                        if (hasCustom) {
                            sel.setAttribute('data-custom-arrow', '1');
                        } else {
                            sel.removeAttribute('data-custom-arrow');
                        }
                    });
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function () { markCustomSelectArrows(document); });
                } else {
                    markCustomSelectArrows(document);
                }
                if (typeof MutationObserver !== 'undefined') {
                    new MutationObserver(function () {
                        markCustomSelectArrows(document);
                    }).observe(document.documentElement, { childList: true, subtree: true });
                }
            })();
        </script>
        @auth
        <script>
            (function () {
                if (window.location.protocol === 'file:' || window.__erpSessionMonitorStarted) return;
                window.__erpSessionMonitorStarted = true;
                var checkUrl = @json(route('auth.session-status', [], false));
                var lastCheck = 0;

                function verifyActiveSession() {
                    var now = Date.now();
                    if (now - lastCheck < 4000) return;
                    lastCheck = now;

                    fetch(checkUrl, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    }).then(function (res) {
                        if (res.status === 401) {
                            return res.json().catch(function () { return {}; }).then(function (data) {
                                if (data && data.deactivated) {
                                    window.location.href = data.redirect || @json(route('login', ['deactivated' => 1], false));
                                }
                            });
                        }
                    }).catch(function () {});
                }

                setInterval(verifyActiveSession, 12000);
                document.addEventListener('visibilitychange', function () {
                    if (document.visibilityState === 'visible') verifyActiveSession();
                });
                window.addEventListener('focus', verifyActiveSession);
            })();
        </script>
        @endauth
    </body>
</html>
