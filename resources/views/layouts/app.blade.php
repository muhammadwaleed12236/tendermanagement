@php
    $erpModuleId = \App\Services\ErpThemeService::resolveModuleFromRequest(request());
    $erpColors = \App\Services\ErpThemeService::getSettings('color_theme', $erpModuleId);
    $erpFonts = \App\Services\ErpThemeService::getSettings('font_system', $erpModuleId);
    $erpHasColorOverrides = \Illuminate\Support\Facades\Schema::hasTable('erp_system_settings') && \App\Models\ErpSystemSetting::where('category', 'color_theme')
        ->where(function ($q) use ($erpModuleId) {
            $q->where('scope_type', 'global')
              ->orWhere(function ($q2) use ($erpModuleId) {
                  $q2->where('scope_type', 'module')->where('module_id', $erpModuleId);
              });
        })->exists();
    $erpHasFontOverrides = \Illuminate\Support\Facades\Schema::hasTable('erp_system_settings') && \App\Models\ErpSystemSetting::where('category', 'font_system')
        ->where(function ($q) use ($erpModuleId) {
            $q->where('scope_type', 'global')
              ->orWhere(function ($q2) use ($erpModuleId) {
                  $q2->where('scope_type', 'module')->where('module_id', $erpModuleId);
              });
        })->exists();
    $selectedFontFamily = $erpFonts['font_family'] ?? 'Inter';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Al-Madina Enterprises ERP') }} - Tender &amp; Financial Management</title>

        <!-- Inter Default Font + Optional System Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        @if($selectedFontFamily !== 'Inter')
            <link href="https://fonts.googleapis.com/css2?family={{ urlencode($selectedFontFamily) }}:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
                --erp-border-line: {{ $erpColors['border_line'] }};
                --erp-table-header-bg: {{ $erpColors['table_header_bg'] }};
                --erp-table-header-text: {{ $erpColors['table_header_text'] }};
                --erp-table-body-bg: {{ $erpColors['table_body_bg'] }};
                --erp-table-body-text: {{ $erpColors['table_body_text'] }};
                --erp-table-hover: {{ $erpColors['table_row_hover'] }};
                --erp-table-total-bg: {{ $erpColors['table_total_bg'] }};
                --erp-table-total-text: {{ $erpColors['table_total_text'] }};
                --erp-table-border: {{ $erpColors['table_border'] }};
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

            html, body {
                font-family: var(--erp-font-family) !important;
                background-color: var(--erp-page-bg) !important;
                font-style: normal;
            }

            /* Global Top Bar */
            .erp-topbar {
                position: sticky;
                top: 0;
                z-index: 60;
                width: 100%;
                background: linear-gradient(90deg, #07193D 0%, #0B2863 50%, #09357E 100%);
                color: #FFFFFF;
                box-shadow: 0 4px 16px rgba(7, 25, 61, 0.24);
                font-family: var(--erp-font-family);
            }
            .erp-topbar-inner {
                height: 60px;
                padding: 0 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }
            .erp-topbar-strip {
                height: 2.5px;
                width: 100%;
                background: linear-gradient(90deg, #0EA5E9 0%, #0866D9 35%, #38BDF8 65%, #0866D9 100%);
            }
            .erp-topbar-left {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .erp-sidebar-toggle {
                width: 36px;
                height: 36px;
                border-radius: 9px;
                border: 1px solid rgba(147, 197, 253, 0.35);
                background: rgba(255, 255, 255, 0.10);
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                cursor: pointer;
                transition: all 0.2s ease;
                flex-shrink: 0;
            }
            .erp-sidebar-toggle:hover {
                background: rgba(56, 189, 248, 0.25);
                border-color: rgba(186, 230, 253, 0.7);
            }
            .erp-brand-link {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                text-decoration: none;
                min-width: 0;
            }
            .erp-brand-logo-wrap {
                height: 34px;
                padding: 3px 10px;
                border-radius: 999px;
                background: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
                flex-shrink: 0;
            }
            .erp-brand-logo-img {
                height: 24px;
                width: auto;
                object-fit: contain;
                display: block;
            }
            .erp-brand-fallback {
                font-weight: 900;
                font-size: 15px;
                color: #0B2863;
            }
            .erp-brand-title-group {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                min-width: 0;
            }
            .erp-brand-name {
                font-size: 17px;
                font-weight: 800;
                color: #FFFFFF;
                letter-spacing: -0.01em;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .erp-brand-sep {
                color: rgba(186, 230, 253, 0.55);
                font-weight: 600;
            }
            .erp-brand-erp {
                font-size: 15px;
                font-weight: 700;
                color: #BAE6FD;
                white-space: nowrap;
            }

            .erp-topbar-right {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-shrink: 0;
            }
            .erp-clock-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 5px 12px 5px 6px;
                border-radius: 9px;
                background: rgba(255, 255, 255, 0.09);
                border: 1px solid rgba(147, 197, 253, 0.30);
                color: #F8FAFC;
                font-size: 12.5px;
                font-weight: 600;
                white-space: nowrap;
            }
            .erp-clock-ico {
                width: 24px;
                height: 24px;
                border-radius: 6px;
                background: linear-gradient(135deg, #0EA5E9 0%, #0866D9 100%);
                color: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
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
                border-radius: 999px;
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
                border-radius: 14px;
                box-shadow: 0 18px 40px rgba(11, 40, 99, 0.22);
                overflow: hidden;
                z-index: 80;
            }
            .erp-notif-dropdown {
                width: 340px;
                max-width: calc(100vw - 24px);
            }
            .erp-profile-dropdown {
                width: 245px;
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
                min-height: calc(100vh - 62.5px);
                width: 100%;
                position: relative;
            }

            /* Left Sidebar Shell */
            .erp-sidebar {
                width: 254px;
                flex-shrink: 0;
                background: linear-gradient(180deg, #061A42 0%, #092B68 58%, #072152 100%);
                border-right: 1.5px solid #1565C0;
                color: #FFFFFF;
                display: flex;
                flex-direction: column;
                position: sticky;
                top: 62.5px;
                height: calc(100vh - 62.5px);
                transition: width 0.24s cubic-bezier(0.22, 1, 0.36, 1), transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
                z-index: 45;
                font-family: var(--erp-font-family);
            }
            .erp-sidebar.is-collapsed {
                width: 72px;
            }
            .erp-sidebar.is-collapsed .erp-nav-label,
            .erp-sidebar.is-collapsed .erp-nav-chev,
            .erp-sidebar.is-collapsed .erp-nav-pill {
                display: none !important;
            }
            .erp-sidebar.is-collapsed .erp-nav-item {
                justify-content: center;
                padding: 10px 8px;
            }
            .erp-sidebar-scroll {
                flex: 1 1 auto;
                overflow-y: auto;
                overflow-x: hidden;
                padding: 14px 10px 18px;
                display: flex;
                flex-direction: column;
                gap: 6px;
                scrollbar-width: thin;
                scrollbar-color: rgba(147, 197, 253, 0.35) transparent;
            }
            .erp-nav-group {
                display: flex;
                flex-direction: column;
                gap: 3px;
            }
            .erp-nav-item {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 9px 11px;
                border-radius: 10px;
                border: 1px solid rgba(147, 197, 253, 0.16);
                background: rgba(255, 255, 255, 0.06);
                color: #E2EEFF;
                font-size: 13px;
                font-weight: 700;
                text-decoration: none;
                cursor: pointer;
                text-align: left;
                transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), background 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            }
            .erp-nav-item:hover:not(.is-active) {
                transform: translateX(4px);
                background: rgba(56, 189, 248, 0.16);
                border-color: rgba(125, 211, 252, 0.48);
                color: #FFFFFF;
                box-shadow: 0 4px 12px rgba(2, 132, 199, 0.22);
            }
            .erp-nav-item.is-active {
                background: linear-gradient(90deg, #0EA5E9 0%, #0866D9 100%);
                border-color: rgba(255, 255, 255, 0.55);
                color: #FFFFFF;
                box-shadow: 0 5px 16px rgba(14, 165, 233, 0.42);
            }
            .erp-nav-ico {
                width: 26px;
                height: 26px;
                border-radius: 7px;
                background: rgba(255, 255, 255, 0.12);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 13px;
                color: #93C5FD;
                flex-shrink: 0;
            }
            .erp-nav-item.is-active .erp-nav-ico {
                background: rgba(255, 255, 255, 0.22);
                color: #FFFFFF;
            }
            .erp-nav-label {
                flex: 1 1 auto;
                min-width: 0;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .erp-nav-chev {
                font-size: 11px;
                color: #93C5FD;
                transition: transform 0.2s ease;
                flex-shrink: 0;
            }
            .erp-nav-chev.is-open {
                transform: rotate(90deg);
            }
            .erp-nav-pill {
                padding: 1px 6px;
                border-radius: 999px;
                font-size: 9.5px;
                font-weight: 800;
                letter-spacing: 0.03em;
                flex-shrink: 0;
            }
            .erp-nav-pill.is-rose {
                background: #DC2626;
                color: #FFFFFF;
            }
            .erp-nav-pill.is-amber {
                background: #F59E0B;
                color: #FFFFFF;
            }

            /* Subnavigation Items */
            .erp-subnav {
                margin: 2px 0 4px 14px;
                padding-left: 10px;
                border-left: 1.5px solid rgba(125, 211, 252, 0.35);
                display: flex;
                flex-direction: column;
                gap: 3px;
            }
            .erp-sub-item {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 6.5px 9px;
                border-radius: 8px;
                font-size: 12px;
                font-weight: 600;
                color: #CBDDF8;
                text-decoration: none;
                transition: all 0.16s ease;
            }
            .erp-sub-item i {
                width: 14px;
                text-align: center;
                font-size: 11px;
                color: #7DD3FC;
                flex-shrink: 0;
            }
            .erp-sub-item:hover {
                transform: translateX(3px);
                background: rgba(255, 255, 255, 0.11);
                color: #FFFFFF;
            }
            .erp-sub-item.is-sub-active {
                background: rgba(14, 165, 233, 0.32);
                border: 1px solid rgba(125, 211, 252, 0.45);
                color: #FFFFFF;
                font-weight: 700;
            }

            .erp-sidebar-footer {
                padding: 10px;
                border-top: 1px solid rgba(147, 197, 253, 0.2);
                background: rgba(4, 16, 42, 0.45);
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
                background: var(--erp-page-bg);
                min-height: calc(100vh - 62.5px);
            }

            @media (max-width: 1023px) {
                .erp-sidebar {
                    position: fixed;
                    left: 0;
                    top: 62.5px;
                    bottom: 0;
                    height: calc(100vh - 62.5px);
                    width: 264px !important;
                    transform: translateX(-105%);
                    z-index: 55;
                    box-shadow: 12px 0 32px rgba(7, 25, 61, 0.35);
                }
                .erp-sidebar.is-mobile-open {
                    transform: translateX(0);
                }
            }

            @media print {
                .erp-topbar, .erp-sidebar { display: none !important; }
                .erp-workspace-body { display: block !important; }
                .erp-main-content { width: 100% !important; margin: 0 !important; padding: 0 !important; background: #FFFFFF !important; }
            }

            @if($erpHasColorOverrides)
                /* Dynamic Centralized Color Theme Variable Overrides */
                .erp-main-content .dcc-shell,
                .erp-main-content .tr-shell,
                .erp-main-content .adv-shell,
                .erp-main-content .bi-shell,
                .erp-main-content .ds-shell,
                .erp-main-content .dcf-shell {
                    background: var(--erp-page-bg) !important;
                    color: {{ $erpColors['normal_text'] }} !important;
                }
                .erp-main-content .dcc-master-banner,
                .erp-main-content .tr-master-banner,
                .erp-main-content .adv-master-banner,
                .erp-main-content .bi-master-banner,
                .erp-main-content .ds-master-banner,
                .erp-main-content .dcf-master-banner,
                .erp-main-content .exp-master-banner {
                    background: linear-gradient(90deg, {{ $erpColors['top_main_heading'] }} 0%, {{ $erpColors['btn_hover'] }} 100%) !important;
                    color: {{ $erpColors['main_heading_color'] }} !important;
                }
                .erp-main-content [class*="-curved-tab"],
                .erp-main-content [class*="-section-tab"] {
                    background: {{ $erpColors['section_heading_bg'] }} !important;
                    color: {{ $erpColors['section_heading_text'] }} !important;
                }
                .erp-main-content table thead th {
                    background: {{ $erpColors['table_header_bg'] }} !important;
                    color: {{ $erpColors['table_header_text'] }} !important;
                    border-color: {{ $erpColors['table_border'] }} !important;
                }
                .erp-main-content table tbody td {
                    background-color: {{ $erpColors['table_body_bg'] }};
                    color: {{ $erpColors['table_body_text'] }};
                    border-color: {{ $erpColors['table_border'] }} !important;
                }
                .erp-main-content table tbody tr:hover td {
                    background-color: {{ $erpColors['table_row_hover'] }} !important;
                }
                .erp-main-content table tfoot td,
                .erp-main-content .erp-table-total-row td {
                    background-color: {{ $erpColors['table_total_bg'] }} !important;
                    color: {{ $erpColors['table_total_text'] }} !important;
                }
            @endif

            @if($erpHasFontOverrides)
                /* Dynamic Centralized Font System Variable Overrides (Zero Italic) */
                .erp-main-content,
                .erp-main-content *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
                    font-family: var(--erp-font-family) !important;
                    font-style: normal !important;
                }
                .erp-main-content {
                    font-size: var(--erp-font-size) !important;
                    font-weight: var(--erp-body-weight) !important;
                }
                .erp-main-content h1, .erp-main-content .erp-title-heading {
                    font-size: var(--erp-heading-size) !important;
                    font-weight: var(--erp-heading-weight) !important;
                }
                .erp-main-content [class*="-curved-tab"],
                .erp-main-content [class*="-section-tab"] {
                    font-size: var(--erp-section-size) !important;
                    font-weight: var(--erp-section-weight) !important;
                }
                .erp-main-content table thead th {
                    font-size: var(--erp-table-heading-size) !important;
                    font-weight: var(--erp-table-heading-weight) !important;
                }
                .erp-main-content label {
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
    <body class="font-sans antialiased text-slate-800 bg-[#F5F8FE]" x-data="{ sidebarOpen: false, sidebarCollapsed: localStorage.getItem('erp_sidebar_collapsed') === '1' }">
        <div class="min-h-screen flex flex-col w-full bg-[#F5F8FE]">
            <!-- Top Executive Header Bar -->
            @include('layouts.navigation')

            <!-- Workspace Body: Left Sidebar + Page Content -->
            <div class="erp-workspace-body">
                @auth
                    @include('layouts.sidebar')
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

        <!-- Global Unified Confirm Delete Modal (Exact Reference Design) -->
        <div id="globalConfirmDeleteBackdrop"
             style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(15, 23, 42, 0.56); backdrop-filter:blur(2px); align-items:center; justify-content:center; padding:16px;"
             role="dialog" aria-modal="true" aria-labelledby="globalConfirmDeleteTitle">
            <div style="width:100%; max-width:342px; background:#FFFFFF; border:1.5px solid #BFD7F4; border-radius:16px; overflow:hidden; box-shadow:0 18px 40px rgba(15, 23, 42, 0.30), 0 6px 18px rgba(37, 99, 235, 0.14); font-family:'Inter', system-ui, -apple-system, sans-serif;">
                <div style="background:linear-gradient(180deg, #EC1C24 0%, #C40808 100%); padding:11px 16px; display:flex; align-items:center; justify-content:space-between; color:#FFFFFF;">
                    <div style="display:flex; align-items:center; gap:9px;">
                        <svg width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 6.5h17M8.5 6.5V4.5a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v2m2.2 0v12.2a1.8 1.8 0 0 1-1.8 1.8H8.1a1.8 1.8 0 0 1-1.8-1.8V6.5h11.4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 10.2v6.6M14 10.2v6.6"/>
                        </svg>
                        <span id="globalConfirmDeleteTitle" style="font-size:16px; font-weight:700; letter-spacing:-0.01em;">Confirm Delete</span>
                    </div>
                    <button type="button" id="globalConfirmDeleteClose" aria-label="Close"
                            style="background:transparent; border:none; color:#FFFFFF; font-size:21px; line-height:1; cursor:pointer; padding:2px 4px; border-radius:6px; font-weight:600; opacity:0.95;">&times;</button>
                </div>

                <div style="background:#FFFFFF; padding:22px 24px 20px; text-align:center;">
                    <div style="width:68px; height:68px; border-radius:50%; background:linear-gradient(180deg, #FF535D 0%, #EE2430 100%); color:#FFFFFF; display:inline-flex; align-items:center; justify-content:center; margin-bottom:14px; box-shadow:0 6px 16px rgba(238, 36, 48, 0.30);">
                        <svg width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 6.5h17M8.5 6.5V4.5a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v2m2.2 0v12.2a1.8 1.8 0 0 1-1.8 1.8H8.1a1.8 1.8 0 0 1-1.8-1.8V6.5h11.4z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 10.2v6.6M14 10.2v6.6"/>
                        </svg>
                    </div>
                    <p id="globalConfirmDeleteMsg" style="margin:0 auto 19px; max-width:255px; font-size:14px; font-weight:600; color:#0F172A; line-height:1.45;">
                        Are you sure you want to delete this record?
                    </p>

                    <div style="display:flex; align-items:center; justify-content:center; gap:12px;">
                        <button type="button" id="globalConfirmDeleteCancel"
                                style="min-width:124px; height:39px; padding:0 18px; border-radius:10px; border:1.5px solid #9CC0EC; background:linear-gradient(180deg, #FFFFFF 0%, #E5F0FF 100%); color:#0B2863; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 3px 7px rgba(21, 101, 192, 0.14);">
                            Cancel
                        </button>
                        <button type="button" id="globalConfirmDeleteOk"
                                style="min-width:124px; height:39px; padding:0 18px; border-radius:10px; border:1.5px solid #A30505; background:linear-gradient(180deg, #ED2222 0%, #BD0606 100%); color:#FFFFFF; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 4px 10px rgba(189, 6, 6, 0.34);">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const backdrop = document.getElementById('globalConfirmDeleteBackdrop');
                const msgEl = document.getElementById('globalConfirmDeleteMsg');
                const okBtn = document.getElementById('globalConfirmDeleteOk');
                const cancelBtn = document.getElementById('globalConfirmDeleteCancel');
                const closeBtn = document.getElementById('globalConfirmDeleteClose');
                let pendingCallback = null;

                function closeModal() {
                    if (backdrop) backdrop.style.display = 'none';
                    pendingCallback = null;
                }

                window.openConfirmDeleteModal = function (message, onConfirm) {
                    pendingCallback = typeof onConfirm === 'function' ? onConfirm : null;
                    if (msgEl) {
                        msgEl.textContent = (message && String(message).trim()) || 'Are you sure you want to delete this record?';
                    }
                    if (backdrop) {
                        backdrop.style.display = 'flex';
                    }
                };

                window.closeConfirmDeleteModal = closeModal;

                if (okBtn) {
                    okBtn.addEventListener('click', function () {
                        const cb = pendingCallback;
                        closeModal();
                        if (cb) cb();
                    });
                }
                if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
                if (closeBtn) closeBtn.addEventListener('click', closeModal);
                if (backdrop) {
                    backdrop.addEventListener('click', function (e) {
                        if (e.target === backdrop) closeModal();
                    });
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && backdrop && backdrop.style.display === 'flex') {
                        closeModal();
                    }
                });

                function upgradeDeleteConfirmForms() {
                    document.querySelectorAll('form[onsubmit]').forEach(function (form) {
                        if (form.dataset.confirmDeleteBound === '1') return;
                        const attr = form.getAttribute('onsubmit') || '';
                        const match = attr.match(/return\s+confirm\(\s*(['"`])([\s\S]*?)\1\s*\)\s*;?/i);
                        if (!match) return;
                        const rawMsg = match[2] || '';
                        const hasDeleteMethod = !!form.querySelector('input[name="_method"][value="DELETE"], input[name="_method"][value="delete"]');
                        const isDeleteConfirm = hasDeleteMethod || /delete|remove|clear|revoke|permanent/i.test(rawMsg + ' ' + (form.action || ''));
                        if (!isDeleteConfirm) return;

                        form.dataset.confirmDeleteBound = '1';
                        form.dataset.confirmDeleteMsg = 'Are you sure you want to delete this record?';
                        form.removeAttribute('onsubmit');
                        form.addEventListener('submit', function (e) {
                            if (form.dataset.confirmedDelete === '1') {
                                form.dataset.confirmedDelete = '';
                                return;
                            }
                            e.preventDefault();
                            window.openConfirmDeleteModal(form.dataset.confirmDeleteMsg, function () {
                                form.dataset.confirmedDelete = '1';
                                form.submit();
                            });
                        });
                    });

                    document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
                        if (form.dataset.confirmDeleteBound === '1') return;
                        form.dataset.confirmDeleteBound = '1';
                        form.addEventListener('submit', function (e) {
                            if (form.dataset.confirmedDelete === '1') {
                                form.dataset.confirmedDelete = '';
                                return;
                            }
                            e.preventDefault();
                            window.openConfirmDeleteModal(form.getAttribute('data-confirm-delete'), function () {
                                form.dataset.confirmedDelete = '1';
                                form.submit();
                            });
                        });
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', upgradeDeleteConfirmForms);
                } else {
                    upgradeDeleteConfirmForms();
                }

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
    </body>
</html>
