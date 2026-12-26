<x-app-layout>
    @php
        $lhdTplFonts = \App\Services\ErpThemeService::companyTemplateFontFamilies();
        $lhdCustomFonts = \App\Services\ErpThemeService::getCustomUploadedFonts();
        $lhdCanUploadFont = Auth::user()?->hasPermission('settings.font_system') ?? false;
    @endphp
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@400;600;700&family=Carlito:wght@400;700&family=Figtree:wght@400;600;700&family=Inter:wght@400;500;600;700;800&family=Lora:wght@400;600;700&family=Noto+Sans:wght@400;600;700&family=Open+Sans:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&family=Poppins:wght@400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .lhd-shell {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 14px 16px 36px;
            color: #0B2863;
            overflow-x: clip;
        }
        .lhd-container {
            max-width: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .lhd-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
        }
        .lhd-breadcrumb a { color: #0052B4; text-decoration: none; }
        .lhd-breadcrumb a:hover { text-decoration: underline; }

        /* Lock PDF Master Header Banner */
        .lhd-banner {
            width: 100%;
            min-height: 90px;
            padding: 15px 22px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16);
            position: relative;
            overflow: visible;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .lhd-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            border-radius: 0 14px 14px 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }
        .lhd-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 340px;
        }
        .lhd-banner-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            color: #0052B4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 21px;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.18);
        }
        .lhd-banner-divider {
            width: 2px;
            height: 40px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 14px;
            flex-shrink: 0;
        }
        .lhd-title { font-size: 19px; font-weight: 700; color: #FFFFFF; margin: 0; line-height: 24px; }
        .lhd-subtitle { font-size: 12.5px; color: #E3F2FD; margin: 2px 0 0 0; }
        .lhd-toolbar-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; position: relative; z-index: 3; }
        .lhd-switcher {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 37px;
            padding: 0 12px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
        }
        .lhd-switcher-label { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #475569; white-space: nowrap; }
        .lhd-switcher-trigger {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border: none;
            background: transparent;
            font-size: 12.5px;
            font-weight: 800;
            color: #0B2863;
            padding: 4px 2px;
            min-width: 145px;
            max-width: 210px;
            cursor: pointer;
            outline: none;
        }
        .lhd-switcher-menu {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            width: 270px;
            max-width: calc(100vw - 48px);
            max-height: 310px;
            overflow-y: auto;
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 12px;
            box-shadow: 0 14px 32px rgba(11, 40, 99, 0.25);
            z-index: 90;
            padding: 5px;
        }
        .lhd-switcher-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 11px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0F172A;
            text-decoration: none;
            transition: background 0.12s ease;
        }
        .lhd-switcher-item:hover { background: #EFF6FF; color: #0866D9; }
        .lhd-switcher-item.is-current { background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; }
        .lhd-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 37px;
            padding: 0 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .lhd-btn-white { background: #FFFFFF; border: 1.5px solid #BFDBFE; color: #0052B4; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12); }
        .lhd-btn-white:hover { background: #EFF6FF; }
        .lhd-btn-primary {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border: 1.5px solid #FFFFFF;
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(0, 82, 180, 0.28);
        }
        .lhd-btn-primary:hover { filter: brightness(1.06); }

        /* 3-Panel Designer Workspace (Left Panel | Wide Center A4 Preview | Right Panel) */
        .lhd-workspace {
            display: grid;
            grid-template-columns: 300px minmax(480px, 1fr) 310px;
            gap: 14px;
            align-items: start;
        }
        @media (max-width: 1560px) {
            .lhd-workspace {
                grid-template-columns: 286px minmax(400px, 1fr) 292px;
                gap: 12px;
            }
        }
        @media (max-width: 1280px) {
            .lhd-workspace {
                grid-template-columns: 264px minmax(320px, 1fr) 270px;
                gap: 10px;
            }
        }
        @media (max-width: 1020px) {
            .lhd-workspace {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .lhd-side-col {
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-width: 0;
        }
        @media (min-width: 1021px) {
            .lhd-side-col {
                position: sticky;
                top: 78px;
                max-height: calc(100vh - 94px);
                overflow-y: auto;
                overscroll-behavior: contain;
                padding-right: 4px;
                padding-bottom: 6px;
                scrollbar-width: thin;
                scrollbar-color: #93C5FD #EAF2FD;
            }
            .lhd-side-col::-webkit-scrollbar {
                width: 6px;
            }
            .lhd-side-col::-webkit-scrollbar-track {
                background: #EAF2FD;
                border-radius: 9999px;
            }
            .lhd-side-col::-webkit-scrollbar-thumb {
                background: #93C5FD;
                border-radius: 9999px;
            }
            .lhd-center-card {
                position: sticky;
                top: 78px;
                height: calc(100vh - 94px);
                max-height: calc(100vh - 94px);
            }
        }
        .lhd-panel-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(21, 101, 192, 0.10);
            min-width: 0;
            flex-shrink: 0;
        }
        .lhd-lock-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 8px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 44px;
            padding-right: 12px;
        }
        .lhd-lock-tab-group { display: flex; align-items: stretch; flex: 0 1 auto; min-width: 0; }
        .lhd-lock-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 800;
            padding: 5px 11px;
            white-space: nowrap;
        }
        .lhd-lock-ico {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 11px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.18);
        }
        .lhd-curved-cap { width: 28px; min-height: 44px; flex-shrink: 0; display: block; margin-left: -1px; }
        .lhd-strip-right { display: flex; align-items: center; gap: 5px; padding: 5px 10px; flex-wrap: wrap; }
        .lhd-card-body { padding: 14px 15px; }
        .lhd-panel-head {
            display: none;
        }
        .lhd-badge {
            font-size: 10.5px;
            font-weight: 800;
            padding: 2px 9px;
            border-radius: 9999px;
            background: #DBEAFE;
            border: 1px solid #93C5FD;
            color: #0052B4;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .lhd-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.4;
            color: #0e2443;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }
        .lhd-input, .lhd-textarea, .lhd-select {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.79rem;
            color: #0f172a;
            padding: 8px 10px;
            outline: none;
        }
        .lhd-input:focus, .lhd-textarea:focus, .lhd-select:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }

        /* Center Live Preview Stage */
        .lhd-center-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(21, 101, 192, 0.11);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .lhd-center-bar {
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 8px;
            min-height: 46px;
            flex-shrink: 0;
        }
        .lhd-tab-group {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            padding: 3px;
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 8px;
        }
        .lhd-tab-btn {
            padding: 4px 8px;
            border-radius: 6px;
            border: none;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .lhd-tab-btn.is-active {
            background: #1f62d6;
            color: #ffffff;
        }
        .lhd-tab-btn:not(.is-active) {
            background: transparent;
            color: #475569;
        }
        .lhd-tab-btn:not(.is-active):hover {
            background: #f1f6fb;
            color: #0e2443;
        }
        .lhd-preview-stage-wrap {
            background: #E2ECF7;
            padding: 16px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex: 1 1 0;
            min-height: 0;
            overflow-y: auto;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #0866D9 #D5E5F8;
        }
        @media (max-width: 1020px) {
            .lhd-preview-stage-wrap {
                flex: 0 0 auto;
                min-height: 420px;
            }
        }
        .lhd-preview-stage-wrap::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .lhd-preview-stage-wrap::-webkit-scrollbar-track {
            background: #D5E5F8;
        }
        .lhd-preview-stage-wrap::-webkit-scrollbar-thumb {
            background: #0866D9;
            border-radius: 9999px;
        }
        .lhd-preview-viewport {
            width: 794px;
            max-width: 100%;
            aspect-ratio: 794 / 1123;
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 14px 34px rgba(14, 36, 67, 0.16);
            flex-shrink: 0;
        }
        .lhd-a4-canvas {
            width: 794px;
            min-height: 1123px;
            position: absolute;
            top: 0;
            left: 0;
            transform-origin: top left;
            background: #ffffff;
            box-sizing: border-box;
        }
        .lhd-a4-canvas .orig-doc-wrap,
        .lhd-a4-canvas .lh-print-frame {
            width: 794px;
            min-height: 1123px;
        }
        .lhd-stationary-mode thead.lh-official-header,
        .lhd-stationary-mode tfoot.lh-official-footer {
            display: none !important;
        }

        /* Official Company Fixed Template CSS */
        @include('bills.partials.company_original_templates_css')

        /* 7 Inner Body Patterns CSS for Custom Designer Preview Mode */
        .items-table { width: 100%; margin-bottom: 18px; font-size: 11.5px; }
        .total-box { margin-left: auto; width: 280px; font-size: 11.5px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 10px; }

        .body-corporate_navy .items-table { border-collapse: separate; border-spacing: 0; border: 1.5px solid #1e3a8a; border-radius: 8px; overflow: hidden; }
        .body-corporate_navy .items-table th { background: #1e3a8a; color: #ffffff; font-weight: bold; padding: 8px 10px; border-right: 1px solid #2563eb; border-bottom: 2px solid #172554; letter-spacing: 0.5px; }
        .body-corporate_navy .items-table th:last-child { border-right: none; }
        .body-corporate_navy .items-table td { padding: 7px 10px; border-bottom: 1px solid #e2e8f0; border-right: 1px solid #f1f5f9; color: #1e293b; }
        .body-corporate_navy .items-table td:last-child { border-right: none; }
        .body-corporate_navy .items-table tr:nth-child(even) td { background: #f8fafc; }
        .body-corporate_navy .items-table tr:last-child td { border-bottom: none; }
        .body-corporate_navy .total-box { border: 1.5px solid #1e3a8a; border-radius: 8px; overflow: hidden; }
        .body-corporate_navy .total-row { border-bottom: 1px solid #e2e8f0; background: #ffffff; }
        .body-corporate_navy .grand-total { background: #1e3a8a; color: #ffffff; font-weight: 900; border-bottom: none; padding: 7px 10px; }
        .body-corporate_navy .grand-total span:last-child { color: #38bdf8 !important; }

        .body-classic_mono .items-table { border-collapse: collapse; border: 1px solid #000000; }
        .body-classic_mono .items-table th { background: #ffffff; color: #000000; font-weight: 900; padding: 8px 10px; border: 1px solid #000000; border-bottom: 2.5px solid #000000; text-transform: uppercase; font-size: 11px; }
        .body-classic_mono .items-table td { padding: 7px 10px; border: 1px solid #334155; color: #000000; }
        .body-classic_mono .total-box { border: 1px solid #000000; background: #ffffff; padding: 4px; }
        .body-classic_mono .total-row { border-bottom: 1px dotted #94a3b8; color: #000000; }
        .body-classic_mono .grand-total { border-top: 2px solid #000000; border-bottom: 3.5px double #000000; font-weight: 900; padding: 6px 10px; background: #f8fafc; margin-top: 2px; }

        .body-modern_slate .items-table { border-collapse: separate; border-spacing: 0; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; }
        .body-modern_slate .items-table th { background: #f1f5f9; color: #334155; font-weight: 800; padding: 9px 10px; border-bottom: 2px solid #cbd5e1; text-transform: uppercase; font-size: 10.5px; }
        .body-modern_slate .items-table td { padding: 8px 10px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        .body-modern_slate .total-box { border: 1px solid #cbd5e1; border-radius: 10px; background: #f8fafc; padding: 4px; }
        .body-modern_slate .total-row { border-bottom: 1px solid #e2e8f0; }
        .body-modern_slate .grand-total { background: #ffffff; color: #0284c7; font-weight: 900; border-bottom: none; border-radius: 6px; padding: 7px 10px; margin-top: 4px; border: 1px solid #bae6fd; }

        .body-warm_crimson .items-table { border-collapse: collapse; border: 1.5px solid #991b1b; }
        .body-warm_crimson .items-table th { background: #991b1b; color: #ffffff; font-weight: 800; padding: 8px 10px; border-right: 1px solid #b91c1c; border-bottom: 2px solid #7f1d1d; }
        .body-warm_crimson .items-table td { padding: 7px 10px; border-bottom: 1px solid #fee2e2; border-right: 1px solid #fff1f2; color: #1e293b; }
        .body-warm_crimson .items-table tr:nth-child(even) td { background: #fff1f2; }
        .body-warm_crimson .total-box { border: 1.5px solid #991b1b; border-radius: 6px; overflow: hidden; }
        .body-warm_crimson .total-row { border-bottom: 1px solid #fecaca; background: #ffffff; }
        .body-warm_crimson .grand-total { background: #991b1b; color: #ffffff; font-weight: 900; padding: 7px 10px; border-bottom: none; }
        .body-warm_crimson .grand-total span:last-child { color: #fef08a !important; }

        .body-forest_green .items-table { border-collapse: collapse; border-top: 2.5px solid #065f46; border-bottom: 2.5px solid #065f46; }
        .body-forest_green .items-table th { background: #ecfdf5; color: #065f46; font-weight: 900; padding: 8px 10px; border-bottom: 1.5px solid #065f46; text-transform: uppercase; font-size: 11px; }
        .body-forest_green .items-table td { padding: 7px 10px; border-bottom: 1px solid #d1fae5; color: #1e293b; }
        .body-forest_green .total-box { border: 1.5px solid #065f46; border-radius: 6px; background: #f0fdf4; overflow: hidden; }
        .body-forest_green .total-row { border-bottom: 1px solid #a7f3d0; }
        .body-forest_green .grand-total { background: #065f46; color: #ffffff; font-weight: 900; border-bottom: none; padding: 7px 10px; }

        .body-ledger_grid .items-table { border-collapse: collapse; border: 2px solid #334155; }
        .body-ledger_grid .items-table th { background: #e2e8f0; color: #0f172a; font-weight: 800; padding: 7px 10px; border: 1px solid #475569; text-transform: uppercase; font-size: 10.5px; }
        .body-ledger_grid .items-table td { padding: 7px 10px; border: 1px solid #64748b; color: #0f172a; }
        .body-ledger_grid .total-box { border: 2px solid #334155; background: #ffffff; }
        .body-ledger_grid .total-row { border-bottom: 1px solid #64748b; }
        .body-ledger_grid .grand-total { background: #f1f5f9; color: #0f172a; font-weight: 900; border-top: 2px solid #334155; border-bottom: none; padding: 7px 10px; }

        .body-minimal_dotted .items-table { border-collapse: collapse; border-top: 2px solid #0f172a; border-bottom: 2px solid #0f172a; }
        .body-minimal_dotted .items-table th { background: transparent; color: #0f172a; font-weight: 800; padding: 8px 6px; border-bottom: 1.5px dotted #64748b; text-transform: uppercase; font-size: 10.5px; }
        .body-minimal_dotted .items-table td { padding: 8px 6px; border-bottom: 1px dotted #cbd5e1; color: #1e293b; }
        .body-minimal_dotted .items-table tr:last-child td { border-bottom: none; }
        .body-minimal_dotted .total-box { border: none; padding: 0; }
        .body-minimal_dotted .total-row { border-bottom: 1px dotted #cbd5e1; padding: 5px 0; }
        .body-minimal_dotted .grand-total { border-top: 2px solid #0f172a; border-bottom: 1px solid #0f172a; font-weight: 800; padding: 6px 0; margin-top: 4px; color: #0f172a; }
    </style>

    <div class="lhd-shell" x-data="letterheadDesigner()" x-init="initScale()">
        <div class="lhd-container">

            <!-- Breadcrumb -->
            <div class="lhd-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <a href="{{ route('companies.letterheads') }}">Official Letterheads</a>
                <span>/</span>
                <span style="color: #0B2863;">{{ $company->company_name }}</span>
            </div>

            <!-- Lock PDF Master Header Banner -->
            <div class="lhd-banner">
                <svg class="lhd-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="lhd-banner-left">
                    <div class="lhd-banner-icon" aria-hidden="true">
                        <x-master-icon type="letterheads" />
                    </div>
                    <div class="lhd-banner-divider" aria-hidden="true"></div>
                    <div style="min-width: 0;">
                        <h1 class="lhd-title">Letterhead &amp; Inner Body Designer: {{ $company->company_name }}</h1>
                        <p class="lhd-subtitle">Upload your official company letterhead, adjust body margins, and customize inner quotation body texts.</p>
                    </div>
                </div>

                <div class="lhd-toolbar-actions">
                    <div class="lhd-switcher" @click.outside="companyMenuOpen = false">
                        <span class="lhd-switcher-label">Switch Company:</span>
                        <button type="button"
                                @click="companyMenuOpen = !companyMenuOpen"
                                class="lhd-switcher-trigger"
                                aria-expanded="false">
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $company->company_name }}</span>
                            <i class="fa-solid fa-chevron-down" style="font-size: 11px; color: #0866D9; transition: transform 0.15s;" :style="companyMenuOpen ? 'transform: rotate(180deg);' : ''"></i>
                        </button>
                        <div x-show="companyMenuOpen" x-cloak class="lhd-switcher-menu" style="display: none;">
                            @foreach($allCompanies as $c)
                                <a href="{{ route('companies.letterhead', $c) }}"
                                   class="lhd-switcher-item {{ $c->id === $company->id ? 'is-current' : '' }}">
                                    <span>{{ $c->company_name }}</span>
                                    @if($c->id === $company->id)
                                        <i class="fa-solid fa-check" style="font-size: 11px;"></i>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('companies.letterheads') }}" class="lhd-btn lhd-btn-white">
                        <i class="fa-solid fa-list"></i>
                        <span>All Letterheads</span>
                    </a>

                    @if($bill)
                        <a href="{{ route('bills.quotation', [$bill, 1]) }}?company_id={{ $company->id }}"
                           target="_blank"
                           class="lhd-btn lhd-btn-primary">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>Test in Quotation View</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 10px; padding: 12px 16px; font-weight: 700; font-size: 0.86rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-check" style="font-size:16px;" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; padding: 12px 16px; font-weight: 600; font-size: 0.84rem;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Single Unified Form Spanning Left Controls | Center Large Live A4 Preview | Right Table & Summary Controls -->
            <form action="{{ route('companies.letterhead.update', $company) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="lhd-workspace">

                    <!-- =================================================================
                         LEFT PANEL — EDITING OPTIONS
                         ================================================================= -->
                    <div class="lhd-side-col">

                        <!-- 1. Letterhead Mode -->
                        <div class="lhd-panel-card">
                            <div class="lhd-lock-strip">
                                <div class="lhd-lock-tab-group">
                                    <div class="lhd-lock-tab">
                                        <span class="lhd-lock-ico"><i class="fa-solid fa-file-lines"></i></span>
                                        <span>1. Letterhead Mode</span>
                                    </div>
                                    <svg class="lhd-curved-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,44 C12,44 16,0 28,0 Z" fill="#0866D9"/></svg>
                                </div>
                                <div class="lhd-strip-right"><span class="lhd-badge">A4 Format</span></div>
                            </div>
                            <div class="lhd-card-body">

                            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px;">
                                <label class="cursor-pointer rounded-lg p-2.5 text-center transition flex flex-col items-center justify-between"
                                       style="border: 2px solid;"
                                       :style="form.letterhead_type === 'header_footer' ? 'border-color: #1f62d6; background: #eff6ff; color: #0e2443;' : 'border-color: #e2e8f0; background: #ffffff; color: #475569;'"
                                       @click="activePreviewSource = 'custom'">
                                    <input type="radio" name="letterhead_type" value="header_footer" x-model="form.letterhead_type" class="sr-only">
                                    <i class="fa-solid fa-bars" style="color: #1f62d6; margin-bottom: 4px; font-size:16px;" aria-hidden="true"></i>
                                    <div style="font-size: 0.7rem; font-weight: 800; line-height: 1.2;">Header &amp; Footer</div>
                                    <div style="font-size: 0.62rem; color: #64748b; margin-top: 2px;">2 Banners</div>
                                </label>

                                <label class="cursor-pointer rounded-lg p-2.5 text-center transition flex flex-col items-center justify-between"
                                       style="border: 2px solid;"
                                       :style="form.letterhead_type === 'full_page' ? 'border-color: #1f62d6; background: #eff6ff; color: #0e2443;' : 'border-color: #e2e8f0; background: #ffffff; color: #475569;'"
                                       @click="activePreviewSource = 'custom'">
                                    <input type="radio" name="letterhead_type" value="full_page" x-model="form.letterhead_type" class="sr-only">
                                    <i class="fa-solid fa-image" style="color: #1f62d6; margin-bottom: 4px; font-size:16px;" aria-hidden="true"></i>
                                    <div style="font-size: 0.7rem; font-weight: 800; line-height: 1.2;">Full A4 Sheet</div>
                                    <div style="font-size: 0.62rem; color: #64748b; margin-top: 2px;">1 Full Image</div>
                                </label>

                                <label class="cursor-pointer rounded-lg p-2.5 text-center transition flex flex-col items-center justify-between"
                                       style="border: 2px solid;"
                                       :style="form.letterhead_type === 'system_default' ? 'border-color: #1f62d6; background: #eff6ff; color: #0e2443;' : 'border-color: #e2e8f0; background: #ffffff; color: #475569;'">
                                    <input type="radio" name="letterhead_type" value="system_default" x-model="form.letterhead_type" class="sr-only">
                                    <i class="fa-solid fa-code" style="color: #1f62d6; margin-bottom: 4px; font-size:16px;" aria-hidden="true"></i>
                                    <div style="font-size: 0.7rem; font-weight: 800; line-height: 1.2;">Built-in Layout</div>
                                    <div style="font-size: 0.62rem; color: #64748b; margin-top: 2px;">Official / HTML</div>
                                </label>
                            </div>
                            </div>
                        </div>

                        <!-- 2. Letterhead File Uploads -->
                        <div class="lhd-panel-card">
                            <div class="lhd-lock-strip">
                                <div class="lhd-lock-tab-group">
                                    <div class="lhd-lock-tab">
                                        <span class="lhd-lock-ico"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                        <span>2. Letterhead File Uploads</span>
                                    </div>
                                    <svg class="lhd-curved-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,44 C12,44 16,0 28,0 Z" fill="#0866D9"/></svg>
                                </div>
                            </div>
                            <div class="lhd-card-body">

                            <div x-show="form.letterhead_type === 'header_footer' || headerPreview || footerPreview" style="display: flex; flex-direction: column; gap: 14px;">
                                <div>
                                    <label class="lhd-label">Top Header Banner (PNG, JPG, SVG)</label>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <template x-if="headerPreview">
                                            <div style="width: 72px; height: 46px; border-radius: 6px; border: 1px solid #cbd5e1; overflow: hidden; background: #f8fafd; flex-shrink: 0;">
                                                <img :src="headerPreview" style="width: 100%; height: 100%; object-fit: contain;">
                                            </div>
                                        </template>
                                        <input type="file" name="header_image_file" accept="image/*" @change="onFileChange($event, 'header')"
                                               class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                    </div>
                                    @if($company->header_image)
                                        <div style="margin-top: 6px; display: flex; align-items: center; justify-content: space-between; font-size: 0.72rem; background: #f1f6fb; padding: 5px 8px; border-radius: 6px; border: 1px solid #d5e0ec;">
                                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ basename($company->header_image) }}</span>
                                            <button type="submit" formaction="{{ route('companies.letterhead.remove-image', $company) }}" name="image_type" value="header" style="color: #dc2626; font-weight: 700; border: none; background: transparent; cursor: pointer; margin-left: 6px;">Remove</button>
                                        </div>
                                    @endif
                                </div>

                                <div style="padding-top: 12px; border-top: 1px solid #e2e8f0;">
                                    <label class="lhd-label">Bottom Footer Banner (PNG, JPG, SVG)</label>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <template x-if="footerPreview">
                                            <div style="width: 72px; height: 46px; border-radius: 6px; border: 1px solid #cbd5e1; overflow: hidden; background: #f8fafd; flex-shrink: 0;">
                                                <img :src="footerPreview" style="width: 100%; height: 100%; object-fit: contain;">
                                            </div>
                                        </template>
                                        <input type="file" name="footer_image_file" accept="image/*" @change="onFileChange($event, 'footer')"
                                               class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                    </div>
                                    @if($company->footer_image)
                                        <div style="margin-top: 6px; display: flex; align-items: center; justify-content: space-between; font-size: 0.72rem; background: #f1f6fb; padding: 5px 8px; border-radius: 6px; border: 1px solid #d5e0ec;">
                                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ basename($company->footer_image) }}</span>
                                            <button type="submit" formaction="{{ route('companies.letterhead.remove-image', $company) }}" name="image_type" value="footer" style="color: #dc2626; font-weight: 700; border: none; background: transparent; cursor: pointer; margin-left: 6px;">Remove</button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div x-show="form.letterhead_type === 'full_page'" style="display: flex; flex-direction: column; gap: 10px;">
                                <label class="lhd-label">Full Page A4 Letterhead Scan</label>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <template x-if="fullPreview">
                                        <div style="width: 54px; height: 76px; border-radius: 6px; border: 1px solid #cbd5e1; overflow: hidden; background: #f8fafd; flex-shrink: 0;">
                                            <img :src="fullPreview" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    </template>
                                    <input type="file" name="full_letterhead_image_file" accept="image/*" @change="onFileChange($event, 'full_page')"
                                           class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                </div>
                                @if($company->full_letterhead_image)
                                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.72rem; background: #f1f6fb; padding: 5px 8px; border-radius: 6px; border: 1px solid #d5e0ec;">
                                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ basename($company->full_letterhead_image) }}</span>
                                        <button type="submit" formaction="{{ route('companies.letterhead.remove-image', $company) }}" name="image_type" value="full_page" style="color: #dc2626; font-weight: 700; border: none; background: transparent; cursor: pointer; margin-left: 6px;">Remove</button>
                                    </div>
                                @endif
                            </div>

                            <div x-show="form.letterhead_type === 'system_default'" style="padding: 10px 12px; border-radius: 8px; background: #f1f6fb; border: 1px solid #d5e0ec; font-size: 0.76rem; color: #475569; line-height: 1.45;">
                                Uses {{ $company->company_name }}'s official template plate or clean typographic header with NTN, STRN &amp; Vendor #.
                            </div>
                            </div>
                        </div>

                        <!-- 3. Dimensions & Margins -->
                        <div class="lhd-panel-card">
                            <div class="lhd-lock-strip">
                                <div class="lhd-lock-tab-group">
                                    <div class="lhd-lock-tab">
                                        <span class="lhd-lock-ico"><i class="fa-solid fa-ruler-combined"></i></span>
                                        <span>3. Dimensions &amp; Margins</span>
                                    </div>
                                    <svg class="lhd-curved-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,44 C12,44 16,0 28,0 Z" fill="#0866D9"/></svg>
                                </div>
                            </div>
                            <div class="lhd-card-body">

                            <div style="display: flex; flex-direction: column; gap: 11px;">
                                <div x-show="form.letterhead_type === 'header_footer'">
                                    <label class="lhd-label" style="display: flex; justify-content: space-between; gap: 8px; align-items: center;">
                                        <span>Header Height</span>
                                        <span style="color: #1f62d6; font-family: monospace; white-space: nowrap; flex-shrink: 0;" x-text="form.header_height + 'px'"></span>
                                    </label>
                                    <input type="range" min="40" max="300" step="5" x-model.number="form.header_height" @input="activePreviewSource = 'custom'" name="header_height" style="width: 100%; accent-color: #1f62d6;">
                                </div>

                                <div x-show="form.letterhead_type === 'header_footer'">
                                    <label class="lhd-label" style="display: flex; justify-content: space-between; gap: 8px; align-items: center;">
                                        <span>Footer Height</span>
                                        <span style="color: #1f62d6; font-family: monospace; white-space: nowrap; flex-shrink: 0;" x-text="form.footer_height + 'px'"></span>
                                    </label>
                                    <input type="range" min="20" max="250" step="5" x-model.number="form.footer_height" @input="activePreviewSource = 'custom'" name="footer_height" style="width: 100%; accent-color: #1f62d6;">
                                </div>

                                <div>
                                    <label class="lhd-label" style="display: flex; justify-content: space-between; gap: 8px; align-items: center;">
                                        <span>Top Margin</span>
                                        <span style="color: #1f62d6; font-family: monospace; white-space: nowrap; flex-shrink: 0;" x-text="form.body_top_margin + 'px'"></span>
                                    </label>
                                    <input type="range" min="30" max="400" step="5" x-model.number="form.body_top_margin" @input="activePreviewSource = 'custom'" name="body_top_margin" style="width: 100%; accent-color: #1f62d6;">
                                </div>

                                <div>
                                    <label class="lhd-label" style="display: flex; justify-content: space-between; gap: 8px; align-items: center;">
                                        <span>Bottom Margin</span>
                                        <span style="color: #1f62d6; font-family: monospace; white-space: nowrap; flex-shrink: 0;" x-text="form.body_bottom_margin + 'px'"></span>
                                    </label>
                                    <input type="range" min="20" max="300" step="5" x-model.number="form.body_bottom_margin" @input="activePreviewSource = 'custom'" name="body_bottom_margin" style="width: 100%; accent-color: #1f62d6;">
                                </div>

                                <div>
                                    <label class="lhd-label" style="display: flex; justify-content: space-between; gap: 8px; align-items: center;">
                                        <span>Left &amp; Right Side Margin</span>
                                        <span style="color: #1f62d6; font-family: monospace; white-space: nowrap; flex-shrink: 0;" x-text="form.body_side_margin + 'px'"></span>
                                    </label>
                                    <input type="range" min="15" max="100" step="5" x-model.number="form.body_side_margin" @input="activePreviewSource = 'custom'" name="body_side_margin" style="width: 100%; accent-color: #1f62d6;">
                                </div>
                            </div>
                            </div>
                        </div>

                        <!-- 5. Inner Body Customization -->
                        <div class="lhd-panel-card">
                            <div class="lhd-lock-strip">
                                <div class="lhd-lock-tab-group">
                                    <div class="lhd-lock-tab">
                                        <span class="lhd-lock-ico"><i class="fa-solid fa-align-left"></i></span>
                                        <span>5. Inner Body Customization</span>
                                    </div>
                                    <svg class="lhd-curved-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,44 C12,44 16,0 28,0 Z" fill="#0866D9"/></svg>
                                </div>
                            </div>
                            <div class="lhd-card-body">

                            <div style="display: flex; flex-direction: column; gap: 11px;">
                                <div>
                                    <label class="lhd-label">Default Subject Line</label>
                                    <input type="text" name="default_subject" x-model="form.default_subject"
                                           placeholder="e.g. Supply of Procurement / Store Items"
                                           class="lhd-input">
                                </div>

                                <div>
                                    <label class="lhd-label">Default Terms &amp; Conditions</label>
                                    <textarea name="default_terms" rows="3" x-model="form.default_terms"
                                              placeholder="1. Prices are inclusive of applicable Taxes.&#10;2. Delivery period: 7-10 days."
                                              class="lhd-textarea" style="font-family: monospace;"></textarea>
                                </div>

                                <div>
                                    <label class="lhd-label">Signatory / Stamp Title</label>
                                    <input type="text" name="signatory_title" x-model="form.signatory_title"
                                           placeholder="e.g. Authorized Signatory & Stamp"
                                           class="lhd-input">
                                </div>

                                <div style="padding-top: 8px; border-top: 1px solid #e2e8f0; display: flex; align-items: flex-start; gap: 8px;">
                                    <input type="checkbox" name="show_on_print" id="show_on_print" value="1" x-model="form.show_on_print"
                                           style="margin-top: 2px; accent-color: #1f62d6;">
                                    <label for="show_on_print" style="font-size: 0.74rem; color: #334155; font-weight: 600; cursor: pointer; line-height: 1.4;">
                                        <strong>Print Letterhead Images on Paper</strong> (uncheck for pre-printed stationary body-only printing).
                                    </label>
                                </div>
                            </div>
                            </div>
                        </div>

                    </div>

                    <!-- =================================================================
                         CENTER PANEL — LARGE LIVE REAL-TIME A4 PREVIEW
                         ================================================================= -->
                    <div class="lhd-center-card">
                        <div class="lhd-center-bar">
                            <div class="lhd-lock-tab-group">
                                <div class="lhd-lock-tab">
                                    <span class="lhd-lock-ico"><i class="fa-solid fa-eye"></i></span>
                                    <span>Live Real-Time A4 Preview</span>
                                </div>
                                <svg class="lhd-curved-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,44 C12,44 16,0 28,0 Z" fill="#0866D9"/></svg>
                            </div>

                            <div class="lhd-strip-right">
                                <span class="lhd-badge" style="font-family: monospace;">1:1.414 Standard A4</span>
                                <div class="lhd-tab-group">
                                    <button type="button" @click="previewZoomMode = 'fit'; rescaleNow()"
                                            :class="previewZoomMode === 'fit' ? 'is-active' : ''"
                                            class="lhd-tab-btn">
                                        Fit Width
                                    </button>
                                    <button type="button" @click="previewZoomMode = 'actual'; rescaleNow()"
                                            :class="previewZoomMode === 'actual' ? 'is-active' : ''"
                                            class="lhd-tab-btn">
                                        100% Scroll
                                    </button>
                                </div>
                                @if(!empty($resolution['is_original_company_template']))
                                    <div class="lhd-tab-group">
                                        <button type="button" @click="activePreviewSource = 'official'"
                                                :class="activePreviewSource === 'official' ? 'is-active' : ''"
                                                class="lhd-tab-btn">
                                            Official Company Template
                                        </button>
                                        <button type="button" @click="activePreviewSource = 'custom'"
                                                :class="activePreviewSource === 'custom' ? 'is-active' : ''"
                                                class="lhd-tab-btn">
                                            Custom Body Preview
                                        </button>
                                    </div>
                                @endif

                                <div class="lhd-tab-group">
                                    <button type="button" @click="previewPaperMode = 'digital'"
                                            :class="previewPaperMode === 'digital' ? 'is-active' : ''"
                                            class="lhd-tab-btn">
                                        Digital / Plain Paper
                                    </button>
                                    <button type="button" @click="previewPaperMode = 'stationary'"
                                            :class="previewPaperMode === 'stationary' ? 'is-active' : ''"
                                            class="lhd-tab-btn">
                                        Stationary (Body Only)
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="lhd-preview-stage-wrap">
                            <div class="lhd-preview-viewport">
                                <div class="lhd-a4-canvas"
                                     id="lhd_a4_canvas"
                                     :class="previewPaperMode === 'stationary' ? 'lhd-stationary-mode' : ''">

                                    <!-- 1. Official Company-Specific Fixed Template (Matches Bills & Quotation Output) -->
                                    @if(!empty($resolution['is_original_company_template']))
                                        <div x-show="activePreviewSource === 'official'" style="width: 794px; min-height: 1123px;">
                                            @include('bills.partials.company_original_templates', [
                                                'company' => $company,
                                                'bill' => $sampleSetup['bill'],
                                                'resolution' => $resolution,
                                                'documentType' => 'quotation',
                                                'items' => $sampleSetup['items'],
                                                'grossTotal' => $sampleSetup['grossTotal'],
                                                'gstRate' => $sampleSetup['gstRate'],
                                                'taxDeduction' => $sampleSetup['taxDeduction'],
                                                'vendorName' => $company->company_name,
                                                'vendorAddress' => $company->address ?: 'Karachi, Pakistan',
                                                'vendorPhone' => $company->contact_number ?: '-',
                                                'vendorNtn' => $company->ntn ?: '-',
                                                'vendorStrn' => $company->gst ?: '-',
                                                'vendorSst' => $company->sst ?: '',
                                                'vendorNo' => $company->vendor_no ?: '-',
                                                'customerName' => $sampleSetup['customerName'],
                                                'customerAddress' => $sampleSetup['customerAddress'],
                                                'customerDept' => $sampleSetup['customerDept'],
                                                'vendorNum' => 1,
                                                'blankPreview' => false,
                                            ])
                                        </div>
                                    @endif

                                    <!-- 2. Interactive Designer Preview (Custom Uploads, Margins, Columns, Body Patterns, Typography) -->
                                    <div x-show="activePreviewSource === 'custom'"
                                         :class="'body-' + form.body_style"
                                         :style="{
                                             width: '794px',
                                             minHeight: '1123px',
                                             position: 'relative',
                                             backgroundColor: '#ffffff',
                                             fontFamily: previewFontFamily,
                                             backgroundImage: (form.letterhead_type === 'full_page' && fullPreview && previewPaperMode !== 'stationary') ? 'url(' + fullPreview + ')' : 'none',
                                             backgroundSize: '100% 100%',
                                             backgroundRepeat: 'no-repeat'
                                         }">

                                        <!-- Uploaded Header Banner -->
                                        <div x-show="headerPreview && form.letterhead_type !== 'full_page' && previewPaperMode !== 'stationary'"
                                             class="absolute top-0 left-0 w-full overflow-hidden"
                                             :style="{ height: form.header_height + 'px' }">
                                            <img :src="headerPreview" style="width: 100%; height: 100%; object-fit: contain; display: block;">
                                        </div>

                                        <!-- System Built-in Header -->
                                        <div x-show="form.letterhead_type === 'system_default' && !headerPreview && previewPaperMode !== 'stationary'"
                                             class="absolute top-0 left-0 w-full px-10 pt-8 pb-4"
                                             style="border-bottom: 3px double #0e2443;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                                <div>
                                                    <div style="font-size: 22px; font-weight: 900; color: #0e2443; text-transform: uppercase;">
                                                        {{ $company->company_name }}
                                                    </div>
                                                    <div style="font-size: 11px; color: #475569; line-height: 1.5; margin-top: 3px;">
                                                        <div>{{ $company->address ?: 'Karachi, Pakistan' }}</div>
                                                        <div>Phone: {{ $company->contact_number ?: '-' }} | NTN: {{ $company->ntn ?: '-' }} | STRN: {{ $company->gst ?: '-' }}</div>
                                                    </div>
                                                </div>
                                                <div style="text-align: right;">
                                                    <div style="font-size: 18px; font-weight: 900; color: #1f62d6; letter-spacing: 1px;">QUOTATION</div>
                                                    <div style="font-size: 11px; font-family: monospace; color: #64748b;">Ref: QTN-{{ $bill ? $bill->bill_number : '2026-0045' }}-01</div>
                                                    <div style="font-size: 11px; color: #64748b;">Date: {{ now()->format('d/m/Y') }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Inner Dynamic Body Content -->
                                        <div :style="{
                                                 paddingTop: form.body_top_margin + 'px',
                                                 paddingBottom: form.body_bottom_margin + 'px',
                                                 paddingLeft: form.body_side_margin + 'px',
                                                 paddingRight: form.body_side_margin + 'px',
                                                 fontSize: previewFontSize + 'px'
                                             }"
                                             class="relative z-10 text-slate-800 leading-normal">

                                            <div class="flex justify-between items-start gap-4 mb-5 pb-3 border-b border-slate-200">
                                                <div>
                                                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Addressed To:</div>
                                                    <div class="font-extrabold text-[13px] text-slate-900">{{ $sampleSetup['customerName'] }}</div>
                                                    <div class="text-slate-500 text-[11px]">{{ $sampleSetup['customerAddress'] }}</div>
                                                </div>
                                                <div class="text-right text-[11px] text-slate-600 space-y-0.5">
                                                    <div><strong>Quotation Ref:</strong> <span class="font-mono">QTN-{{ $bill ? $bill->bill_number : '2026-0045' }}-01</span></div>
                                                    <div><strong>Date:</strong> <span>{{ now()->format('d/m/Y') }}</span></div>
                                                    <div><strong>Validity:</strong> <span>30 Days</span></div>
                                                </div>
                                            </div>

                                            <div class="font-bold text-[13px] text-slate-900 underline mb-4"
                                                 x-text="'Subject: ' + (form.default_subject || 'Quotation for the Supply of Procurement / Store Items')">
                                            </div>

                                            <table class="items-table">
                                                <thead>
                                                    <tr>
                                                        <th x-show="form.show_sr_column" style="width: 7%; text-align: center;">S#</th>
                                                        <th :style="{ width: (form.show_unit_column ? (form.show_sr_column ? '48%' : '55%') : (form.show_sr_column ? '58%' : '65%')) }" style="text-align: left;">Particulars / Description of Items</th>
                                                        <th x-show="form.show_unit_column" style="width: 10%; text-align: center;">Unit</th>
                                                        <th style="width: 10%; text-align: center;">Qty</th>
                                                        <th style="width: 12%; text-align: right;">Unit Rate</th>
                                                        <th style="width: 13%; text-align: right;">Total (PKR)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template x-for="(it, idx) in previewItems" :key="idx">
                                                        <tr>
                                                            <td x-show="form.show_sr_column" style="text-align: center;" x-text="idx + 1"></td>
                                                            <td><strong x-text="it.name"></strong></td>
                                                            <td x-show="form.show_unit_column" style="text-align: center;" x-text="it.unit"></td>
                                                            <td style="text-align: center; font-family: monospace;" x-text="it.qty"></td>
                                                            <td style="text-align: right; font-family: monospace;" x-text="Number(it.rate).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                            <td style="text-align: right; font-family: monospace; font-weight: bold;" x-text="Number(it.total).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                                <tfoot x-show="activeTotalLayout === 'in_table_footer'">
                                                    <tr>
                                                        <td :colspan="computedColSpan" style="text-align: right; font-weight: bold; padding: 7px 10px;">SUB TOTAL:</td>
                                                        <td style="text-align: right; font-family: monospace; font-weight: bold; padding: 7px 10px;" x-text="'PKR ' + Number(grossTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></td>
                                                    </tr>
                                                    <tr>
                                                        <td :colspan="computedColSpan" style="text-align: right; padding: 6px 10px;" x-text="'GST (' + gstRate + '%):'"></td>
                                                        <td style="text-align: right; font-family: monospace; padding: 6px 10px;" x-text="'PKR ' + Number(gstAmount).toLocaleString('en-US', {minimumFractionDigits: 2})"></td>
                                                    </tr>
                                                    <tr class="grand-total-row">
                                                        <td :colspan="computedColSpan" style="text-align: right; font-weight: 900; font-size: 13.5px; padding: 8px 10px;">GRAND TOTAL:</td>
                                                        <td style="text-align: right; font-family: monospace; font-weight: 900; font-size: 13.5px; padding: 8px 10px;" x-text="'PKR ' + Number(grandTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></td>
                                                    </tr>
                                                </tfoot>
                                            </table>

                                            <!-- Summary Layout 2: Right Card Box -->
                                            <div x-show="activeTotalLayout === 'card_box'" class="flex justify-end mb-6">
                                                <div class="total-box">
                                                    <div class="total-row">
                                                        <span>Sub Total:</span>
                                                        <span class="font-mono font-bold" x-text="'PKR ' + Number(grossTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                                                    </div>
                                                    <div class="total-row">
                                                        <span x-text="'GST (' + gstRate + '%):'"></span>
                                                        <span class="font-mono" x-text="'PKR ' + Number(gstAmount).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                                                    </div>
                                                    <div class="total-row grand-total">
                                                        <span>Grand Total:</span>
                                                        <span class="font-mono" x-text="'PKR ' + Number(grandTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Summary Layout 3: Split Banner -->
                                            <div x-show="activeTotalLayout === 'split_banner'" class="grid grid-cols-12 gap-4 mb-6 items-stretch">
                                                <div class="col-span-7 bg-slate-50/80 p-3 rounded-xl border border-slate-200 text-[11px] flex flex-col justify-between">
                                                    <div>
                                                        <div class="text-[9.5px] font-bold text-slate-400 uppercase tracking-wider">Amount Chargeable in Words:</div>
                                                        <div class="font-bold text-slate-800 text-[11.5px] mt-0.5">{{ \App\Services\CompanyTemplateResolver::amountToWords($previewGrandTotal) }}</div>
                                                    </div>
                                                    <div class="text-[10px] text-slate-500 mt-2 pt-2 border-t border-slate-200 flex items-center justify-between">
                                                        <span>Payment Terms: 30 Days</span>
                                                        <span class="font-mono">All Taxes Inclusive</span>
                                                    </div>
                                                </div>
                                                <div class="col-span-5">
                                                    <div class="total-box" style="width: 100%;">
                                                        <div class="total-row">
                                                            <span>Sub Total:</span>
                                                            <span class="font-mono font-bold" x-text="'PKR ' + Number(grossTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                                                        </div>
                                                        <div class="total-row">
                                                            <span x-text="'GST (' + gstRate + '%):'"></span>
                                                            <span class="font-mono" x-text="'PKR ' + Number(gstAmount).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                                                        </div>
                                                        <div class="total-row grand-total">
                                                            <span>Grand Total:</span>
                                                            <span class="font-mono" x-text="'PKR ' + Number(grandTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Summary Layout 4: Wide Highlight Strip -->
                                            <div x-show="activeTotalLayout === 'wide_bar'" class="mb-6 rounded-xl overflow-hidden border border-slate-300 shadow-2xs">
                                                <div class="grid grid-cols-3 text-center text-xs divide-x divide-slate-200 bg-slate-50">
                                                    <div class="p-2.5">
                                                        <div class="text-[10px] text-slate-500 uppercase font-bold">Sub Total</div>
                                                        <div class="font-mono font-extrabold text-slate-800 mt-0.5" x-text="'PKR ' + Number(grossTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></div>
                                                    </div>
                                                    <div class="p-2.5">
                                                        <div class="text-[10px] text-slate-500 uppercase font-bold" x-text="'Sales Tax GST (' + gstRate + '%)'"></div>
                                                        <div class="font-mono font-bold text-slate-700 mt-0.5" x-text="'PKR ' + Number(gstAmount).toLocaleString('en-US', {minimumFractionDigits: 2})"></div>
                                                    </div>
                                                    <div class="p-2.5 bg-slate-900 text-white flex flex-col justify-center">
                                                        <div class="text-[10px] text-slate-300 uppercase font-bold">Grand Total</div>
                                                        <div class="font-mono font-black text-amber-300 text-sm mt-0.5" x-text="'PKR ' + Number(grandTotal).toLocaleString('en-US', {minimumFractionDigits: 2})"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Terms & Signatures -->
                                            <div class="border-t border-dashed border-slate-300 pt-3 mb-10 text-[10.5px] text-slate-600 space-y-1">
                                                <div class="font-bold text-slate-800">Terms &amp; Conditions:</div>
                                                <div class="whitespace-pre-line font-mono" x-text="form.default_terms || '1. Prices are inclusive of all applicable Government Taxes.\n2. Delivery period: Within 7-10 days of purchase order.\n3. Quotation validity: 30 days.'"></div>
                                            </div>

                                            <div class="flex justify-between items-end pt-8">
                                                <div class="text-center w-48 border-t border-slate-800 pt-2 text-[11px] font-bold text-slate-700">
                                                    Prepared By (Sales Dept)
                                                </div>
                                                <div class="text-center w-56 border-t border-slate-800 pt-2 text-[11px] font-bold text-slate-900">
                                                    <div>For {{ $company->company_name }}</div>
                                                    <div class="text-[10px] text-slate-500 font-normal" x-text="form.signatory_title || 'Authorized Signatory & Stamp'"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Uploaded Footer Banner -->
                                        <div x-show="footerPreview && form.letterhead_type !== 'full_page' && previewPaperMode !== 'stationary'"
                                             class="absolute bottom-0 left-0 w-full overflow-hidden"
                                             :style="{ height: form.footer_height + 'px' }">
                                            <img :src="footerPreview" style="width: 100%; height: 100%; object-fit: contain; display: block;">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- =================================================================
                         RIGHT PANEL — TABLE AND SUMMARY CUSTOMIZATION
                         ================================================================= -->
                    <div class="lhd-side-col">

                        <!-- 4. Body Table & Summary Pattern -->
                        <div class="lhd-panel-card">
                            <div class="lhd-lock-strip">
                                <div class="lhd-lock-tab-group">
                                    <div class="lhd-lock-tab">
                                        <span class="lhd-lock-ico"><i class="fa-solid fa-table-list"></i></span>
                                        <span>4. Body Table &amp; Summary</span>
                                    </div>
                                    <svg class="lhd-curved-cap" viewBox="0 0 28 44" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,44 C12,44 16,0 28,0 Z" fill="#0866D9"/></svg>
                                </div>
                                <div class="lhd-strip-right"><span class="lhd-badge">7 Styles</span></div>
                            </div>
                            <div class="lhd-card-body">

                            <div style="display: flex; flex-direction: column; gap: 7px;">
                                @if(isset($bodyStyleOptions))
                                    @foreach($bodyStyleOptions as $key => $opt)
                                        <label class="cursor-pointer rounded-lg p-2.5 transition block"
                                               style="border: 1.5px solid;"
                                               :style="form.body_style === '{{ $key }}' ? 'border-color: #1f62d6; background: #eff6ff;' : 'border-color: #e2e8f0; background: #ffffff;'"
                                               @click="activePreviewSource = 'custom'">
                                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px;">
                                                <div style="display: flex; align-items: center; gap: 7px; min-width: 0;">
                                                    <input type="radio" name="body_style" value="{{ $key }}" x-model="form.body_style" style="accent-color: #1f62d6;">
                                                    <span style="width: 10px; height: 10px; border-radius: 9999px; background-color: {{ $opt['color'] }}; flex-shrink: 0;"></span>
                                                    <span style="font-size: 0.74rem; font-weight: 800; color: #0e2443; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $opt['name'] }}</span>
                                                </div>
                                                <span style="font-size: 0.62rem; font-weight: 800; padding: 2px 6px; border-radius: 5px; background: #f1f6fb; color: #0e2443; flex-shrink: 0;">{{ $opt['badge'] }}</span>
                                            </div>
                                            <div style="font-size: 0.67rem; color: #5b6b82; margin: 3px 0 0 21px; line-height: 1.35;">{{ $opt['desc'] }}</div>
                                        </label>
                                    @endforeach
                                @endif
                            </div>

                            <!-- Table Columns Control -->
                            <div style="margin-top: 14px; padding: 11px 12px; border-radius: 9px; background: #f8fafd; border: 1px solid #d5e0ec;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                    <span style="font-size: 0.75rem; font-weight: 800; color: #0e2443;">Table Columns Control</span>
                                    <span class="lhd-badge">Customizable</span>
                                </div>
                                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px;">
                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 0.74rem; font-weight: 700; color: #334155; cursor: pointer;">
                                        <input type="checkbox" name="show_unit_column" value="1" x-model="form.show_unit_column" @change="activePreviewSource = 'custom'" style="accent-color: #1f62d6;">
                                        <span>Show Unit Col</span>
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 0.74rem; font-weight: 700; color: #334155; cursor: pointer;">
                                        <input type="checkbox" name="show_sr_column" value="1" x-model="form.show_sr_column" @change="activePreviewSource = 'custom'" style="accent-color: #1f62d6;">
                                        <span>Show S# Col</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Totals Summary Box Layout -->
                            <div style="margin-top: 12px; padding: 11px 12px; border-radius: 9px; background: #f8fafd; border: 1px solid #d5e0ec;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                    <span style="font-size: 0.75rem; font-weight: 800; color: #0e2443;">Totals Summary Box Layout</span>
                                    <span class="lhd-badge">5 Variations</span>
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    @if(isset($totalLayoutOptions))
                                        @foreach($totalLayoutOptions as $tKey => $tOpt)
                                            @continue($tKey === 'split_banner')
                                            <label class="cursor-pointer rounded-md p-2 transition block"
                                                   style="border: 1.5px solid;"
                                                   :style="form.total_layout === '{{ $tKey }}' ? 'border-color: #1f62d6; background: #ffffff; color: #0e2443;' : 'border-color: #e2e8f0; background: #ffffff; color: #475569;'"
                                                   @click="activePreviewSource = 'custom'">
                                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px;">
                                                    <div style="display: flex; align-items: center; gap: 6px;">
                                                        <input type="radio" name="total_layout" value="{{ $tKey }}" x-model="form.total_layout" style="accent-color: #1f62d6;">
                                                        <span style="font-size: 0.73rem; font-weight: 700;">{{ $tOpt['name'] }}</span>
                                                    </div>
                                                    <span style="font-size: 0.62rem; font-family: monospace; color: #64748b;">{{ $tOpt['badge'] }}</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <!-- Preview Typography Controls -->
                            <div style="margin-top: 12px; padding: 11px 12px; border-radius: 9px; background: #f8fafd; border: 1px solid #d5e0ec;">
                                <div style="display: flex; flex-direction: column; gap: 10px;">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 5px;">
                                            <label class="lhd-label" style="margin: 0;">Preview Font</label>
                                            @if($lhdCanUploadFont)
                                                <button type="button" @click="uploadFontModalOpen = true"
                                                        style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 6px; border: 1px solid #93C5FD; background: #EFF6FF; color: #0052B4; font-size: 11px; font-weight: 800; cursor: pointer; white-space: nowrap;">
                                                    <i class="fa-solid fa-plus"></i><span>Add Custom Font</span>
                                                </button>
                                            @endif
                                        </div>
                                        <select x-model="previewFontFamily" @change="activePreviewSource = 'custom'" class="lhd-select" style="padding: 6px 8px;">
                                            <optgroup label="Theme Fonts">
                                                <option value="'Calibri Light', 'Carlito', 'Segoe UI', Arial, sans-serif">Calibri Light (Headings)</option>
                                                <option value="Calibri, 'Carlito', 'Segoe UI', Arial, sans-serif">Calibri (Body)</option>
                                                <option value="'Inter', system-ui, sans-serif">Inter (Modern Default)</option>
                                            </optgroup>
                                            <optgroup label="Company Letterhead &amp; Invoice Fonts">
                                                @foreach($lhdTplFonts as $fontKey => $fontMeta)
                                                    @continue(in_array($fontKey, ['Calibri Light', 'Calibri', 'Inter'], true))
                                                    <option value="{{ $fontMeta['css'] }}">{{ $fontMeta['label'] }}</option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="Uploaded Custom Fonts" x-show="uploadedCustomFonts.length > 0">
                                                <template x-for="cf in uploadedCustomFonts" :key="cf.slug">
                                                    <option :value="'\'' + cf.name + '\', Arial, sans-serif'" x-text="cf.name + ' (Uploaded)'"></option>
                                                </template>
                                            </optgroup>
                                        </select>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <label class="lhd-label" style="margin: 0;">Font Size</label>
                                        <div style="display: inline-flex; gap: 4px;">
                                            <template x-for="sz in [11, 12, 13]">
                                                <button type="button" @click="previewFontSize = sz; activePreviewSource = 'custom'"
                                                        :style="previewFontSize === sz ? 'background: #1f62d6; color: #ffffff; border-color: #1f62d6;' : 'background: #ffffff; color: #0e2443; border-color: #cbd5e1;'"
                                                        style="padding: 5px 10px; border-radius: 6px; border: 1px solid; font-size: 0.72rem; font-weight: 700; cursor: pointer;"
                                                        x-text="sz + 'px'"></button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>

                        <!-- Save Settings Card (Clean non-overlapping footer of Right Panel) -->
                        <div class="lhd-panel-card">
                            <div style="padding: 12px 14px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; background: #F8FBFF;">
                                <span style="font-size: 0.74rem; font-weight: 700; color: #0B2863;">Changes save per company.</span>
                                <button type="submit" class="lhd-btn" style="background: #16A34A; border: 1.5px solid #15803D; color: #FFFFFF; width: 100%;">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    <span>Save Letterhead Settings</span>
                                </button>
                            </div>
                        </div>

                    </div>

                </div>
            </form>

            <!-- Custom Font Upload Modal inside Letterhead Designer -->
            <div x-show="uploadFontModalOpen"
                 x-cloak
                 @click.self="uploadFontModalOpen = false"
                 style="display: none; position: fixed; inset: 0; z-index: 60; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 16px;"
                 :style="uploadFontModalOpen ? 'display: flex;' : 'display: none;'">
                <div style="width: 100%; max-width: 420px; background: #FFFFFF; border: 2px solid #1565C0; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 44px rgba(11, 40, 99, 0.28);">
                    <div style="padding: 13px 18px; background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%); color: #FFFFFF; display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 14px; font-weight: 800;"><i class="fa-solid fa-font mr-1.5"></i> Upload Downloaded Font</span>
                        <button type="button" @click="uploadFontModalOpen = false" style="background: rgba(255,255,255,0.2); border: 0; color: #FFFFFF; width: 26px; height: 26px; border-radius: 999px; font-weight: 700; cursor: pointer;">&times;</button>
                    </div>
                    <div style="padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                        <div x-show="uploadFontErr" style="padding: 8px 10px; border-radius: 8px; background: #FEF2F2; border: 1px solid #FCA5A5; color: #B91C1C; font-size: 11.5px; font-weight: 700;" x-text="uploadFontErr"></div>
                        <div>
                            <label class="lhd-label">Font Name (Optional — Auto-detects from File)</label>
                            <input type="text" x-model="newFontName" placeholder="e.g. Montserrat" style="width: 100%; height: 34px; padding: 0 10px; border: 1.5px solid #9DC0EC; border-radius: 8px; font-size: 12px; font-weight: 600;">
                        </div>
                        <div>
                            <label class="lhd-label">Font File (.ttf, .otf, .woff, .woff2) <span style="color:#DC2626;">*</span></label>
                            <input type="file" id="lhdCustomFontInput" accept=".ttf,.otf,.woff,.woff2" style="width: 100%; font-size: 12px; color: #334155;">
                        </div>
                        <div style="display: flex; justify-content: flex-end; gap: 8px; padding-top: 8px; border-top: 1px solid #E2E8F0;">
                            <button type="button" @click="uploadFontModalOpen = false" class="lhd-btn lhd-btn-white" style="height: 34px; font-size: 12px;">Cancel</button>
                            <button type="button" @click="submitCustomFontUpload()" :disabled="uploadFontBusy" class="lhd-btn lhd-btn-primary" style="height: 34px; font-size: 12px;">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span x-text="uploadFontBusy ? 'Uploading...' : 'Upload & Preview'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Alpine.js Live Interactive State Controller -->
    <script>
        function letterheadDesigner() {
            const hasOriginalTemplate = {{ !empty($resolution['is_original_company_template']) ? 'true' : 'false' }};
            return {
                companyMenuOpen: false,
                previewPaperMode: 'digital',
                previewZoomMode: 'fit',
                activePreviewSource: hasOriginalTemplate ? 'official' : 'custom',
                previewFontFamily: 'Arial, Helvetica, sans-serif',
                previewFontSize: 12,
                uploadedCustomFonts: @js($lhdCustomFonts),
                uploadFontModalOpen: false,
                newFontName: '',
                uploadFontErr: '',
                uploadFontBusy: false,
                async submitCustomFontUpload() {
                    const input = document.getElementById('lhdCustomFontInput');
                    const file = input?.files?.[0];
                    if (!file) {
                        this.uploadFontErr = 'Please select a .ttf, .otf, .woff, or .woff2 font file.';
                        return;
                    }
                    this.uploadFontErr = '';
                    this.uploadFontBusy = true;
                    const fd = new FormData();
                    fd.append('font_name', this.newFontName || '');
                    fd.append('font_file', file);
                    try {
                        const res = await fetch('{{ route("settings.font-system.upload") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: fd
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.uploadFontErr = data.message || 'Unable to upload custom font.';
                            return;
                        }
                        if (data.font) {
                            const fUrl = '{{ url('/') }}/' + String(data.font.file_path || '').replace(/^\/+/, '');
                            const st = document.createElement('style');
                            st.textContent = `@font-face { font-family: '${data.font.name}'; src: url('${fUrl}') format('${data.font.format || 'truetype'}'); font-weight: 100 900; font-style: normal; }`;
                            document.head.appendChild(st);
                            this.uploadedCustomFonts = this.uploadedCustomFonts.filter(x => x.name !== data.font.name);
                            this.uploadedCustomFonts.push(data.font);
                            this.previewFontFamily = "'" + data.font.name + "', Arial, sans-serif";
                            this.activePreviewSource = 'custom';
                        }
                        this.newFontName = '';
                        if (input) input.value = '';
                        this.uploadFontModalOpen = false;
                    } catch (e) {
                        this.uploadFontErr = 'Upload error: ' + e.message;
                    } finally {
                        this.uploadFontBusy = false;
                    }
                },
                form: {
                    letterhead_type: '{{ $company->letterhead_type ?: "system_default" }}',
                    body_style: '{{ $company->body_style ?: "corporate_navy" }}',
                    total_layout: '{{ $company->total_layout ?: "auto" }}',
                    show_unit_column: {{ $company->show_unit_column ? 'true' : 'false' }},
                    show_sr_column: {{ $company->show_sr_column ? 'true' : 'false' }},
                    header_height: {{ $company->header_height ?: 140 }},
                    footer_height: {{ $company->footer_height ?: 80 }},
                    body_top_margin: {{ $company->body_top_margin ?: 150 }},
                    body_bottom_margin: {{ $company->body_bottom_margin ?: 90 }},
                    body_side_margin: {{ $company->body_side_margin ?: 45 }},
                    show_on_print: {{ $company->show_on_print ? 'true' : 'false' }},
                    default_subject: @js($company->default_subject ?: ''),
                    default_terms: @js($company->default_terms ?: ''),
                    signatory_title: @js($company->signatory_title ?: '')
                },
                headerPreview: @js($company->header_image_url),
                footerPreview: @js($company->footer_image_url),
                fullPreview: @js($company->full_letterhead_image_url),

                previewItems: @json($previewItems),
                grossTotal: {{ $previewGross }},
                gstRate: {{ $gstRate }},
                gstAmount: {{ $previewGst }},
                grandTotal: {{ $previewGrandTotal }},

                rescaleNow() {
                    const canvas = document.getElementById('lhd_a4_canvas');
                    if (!canvas || !canvas.parentElement) return;
                    const viewport = canvas.parentElement;
                    const stage = viewport.parentElement;
                    if (!stage) return;

                    const stageStyle = window.getComputedStyle(stage);
                    const padX = (parseFloat(stageStyle.paddingLeft) || 0) + (parseFloat(stageStyle.paddingRight) || 0);
                    const availableWidth = Math.max(260, stage.clientWidth - padX);

                    const scale = this.previewZoomMode === 'actual'
                        ? 1
                        : Math.max(0.42, Math.min(1, availableWidth / 794));
                    viewport.style.width = Math.round(794 * scale) + 'px';
                    viewport.style.maxWidth = this.previewZoomMode === 'actual' ? 'none' : '100%';
                    viewport.style.height = Math.round(1123 * scale) + 'px';
                    canvas.style.transform = 'scale(' + scale + ')';
                },

                initScale() {
                    const rescale = () => this.rescaleNow();
                    this.$nextTick(rescale);
                    setTimeout(rescale, 120);
                    window.addEventListener('resize', rescale);
                    if (typeof ResizeObserver !== 'undefined') {
                        const stage = document.querySelector('.lhd-preview-stage-wrap');
                        if (stage) new ResizeObserver(rescale).observe(stage);
                    }
                },

                get activeTotalLayout() {
                    if (this.form.total_layout && this.form.total_layout !== 'auto') {
                        return this.form.total_layout;
                    }
                    if (this.form.body_style === 'classic_mono' || this.form.body_style === 'ledger_grid') {
                        return 'in_table_footer';
                    }
                    if (this.form.body_style === 'modern_slate') {
                        return 'split_banner';
                    }
                    if (this.form.body_style === 'warm_crimson') {
                        return 'wide_bar';
                    }
                    return 'card_box';
                },

                get computedColSpan() {
                    let span = 2;
                    if (this.form.show_sr_column) span++;
                    if (this.form.show_unit_column) span++;
                    span++;
                    return span;
                },

                onFileChange(event, type) {
                    const file = event.target.files[0];
                    if (!file) return;
                    if (type === 'header' || type === 'footer') {
                        this.form.letterhead_type = 'header_footer';
                    } else if (type === 'full_page') {
                        this.form.letterhead_type = 'full_page';
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        if (type === 'header') {
                            this.headerPreview = e.target.result;
                        } else if (type === 'footer') {
                            this.footerPreview = e.target.result;
                        } else if (type === 'full_page') {
                            this.fullPreview = e.target.result;
                        }
                        this.activePreviewSource = 'custom';
                    };
                    reader.readAsDataURL(file);
                }
            };
        }
    </script>
</x-app-layout>
