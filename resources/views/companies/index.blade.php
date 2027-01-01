<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        [x-cloak] { display: none !important; }

        .cmp-shell,
        .cmp-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-style: normal !important;
            box-sizing: border-box;
        }
        .cmp-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }

        .cmp-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 20px 44px;
            color: #0B2863;
            overflow-x: clip;
        }
        .cmp-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Breadcrumb */
        .cmp-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
        }
        .cmp-breadcrumb a { color: #0052B4; text-decoration: none; }
        .cmp-breadcrumb a:hover { text-decoration: underline; }

        /* Alerts */
        .cmp-alert-success {
            background: #ECFDF5;
            border: 1.5px solid #86EFAC;
            color: #14532D;
            border-radius: 11px;
            padding: 11px 16px;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .cmp-alert-error {
            background: #FEF2F2;
            border: 1.5px solid #FCA5A5;
            color: #991B1B;
            border-radius: 11px;
            padding: 11px 16px;
            font-weight: 700;
            font-size: 13px;
        }

        /* 1. Master Header Banner (Locked PDF Standard) + Floating Total Companies KPI Card */
        .cmp-hero-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 290px;
            gap: 14px;
            align-items: stretch;
        }
        @media (max-width: 980px) {
            .cmp-hero-row { grid-template-columns: 1fr; }
        }

        .cmp-banner {
            width: 100%;
            min-height: 98px;
            padding: 16px 22px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.16);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .cmp-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 68%;
            pointer-events: none;
            z-index: 1;
        }
        .cmp-banner-secretariat {
            display: none;
            position: absolute;
            right: 18px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) { .cmp-banner-secretariat { display: block; } }

        .cmp-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
        }
        .cmp-banner-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #FFFFFF;
            border: 1.5px solid #DBEAFE;
            color: #0052B4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 23px;
            box-shadow: 0 3px 9px rgba(0, 35, 85, 0.18);
        }
        .cmp-banner-divider {
            width: 2px;
            height: 46px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .cmp-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 28px;
        }
        .cmp-subtitle {
            margin: 3px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }

        /* Lock PDF Wave KPI Card (Total Companies + Progress Ring) */
        .cmp-wave-kpi {
            position: relative;
            overflow: hidden;
            background: #FFFFFF;
            border: 1.5px solid #93C5FD;
            border-radius: 14px;
            padding: 13px 16px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(15, 41, 74, 0.08);
        }
        .cmp-wave-ico {
            position: relative;
            z-index: 2;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: #1D4ED8;
            border-top: 1.5px solid rgba(255, 255, 255, 0.4);
            border-bottom: 4px solid #07255e;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(29, 78, 216, 0.35);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .cmp-wave-kpi:hover .cmp-wave-ico {
            transform: scale(1.08) rotate(-4deg);
        }
        .cmp-wave-body {
            position: relative;
            z-index: 2;
            min-width: 0;
            flex: 1 1 auto;
            text-align: center;
        }
        .cmp-wave-lbl {
            font-size: 13px;
            font-weight: 700;
            color: #0B2863;
            line-height: 17px;
        }
        .cmp-wave-val {
            font-size: 24px;
            font-weight: 800;
            color: #0B2863;
            line-height: 28px;
            margin-top: 2px;
            font-variant-numeric: tabular-nums;
        }
        .cmp-wave-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
            margin-top: 2px;
        }
        .cmp-wave-svg {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 28px;
            pointer-events: none;
            z-index: 1;
        }
        .cmp-ring-wrap {
            position: relative;
            z-index: 2;
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmp-ring-text {
            position: absolute;
            font-size: 11.5px;
            font-weight: 800;
            color: #0B2863;
        }

        /* 2. Locked Curved-Tab Section Card */
        .cmp-lock-card {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            display: flex;
            flex-direction: column;
        }
        .cmp-lock-strip {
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
        .cmp-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .cmp-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            padding: 7px 14px;
            min-width: 240px;
            white-space: nowrap;
        }
        .cmp-tab-ico {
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
        .cmp-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .cmp-strip-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 6px 0;
        }

        /* Filter & Search Sub-Bar */
        .cmp-filter-subbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 16px;
            background: #F8FBFF;
            border-bottom: 1.5px solid #D5E5F7;
        }
        .cmp-search-wrap {
            position: relative;
            flex: 1 1 280px;
            max-width: 420px;
        }
        .cmp-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #64748B;
            pointer-events: none;
        }
        .cmp-search-input {
            width: 100%;
            height: 37px;
            padding: 0 12px 0 36px !important;
            background: #FFFFFF !important;
            border: 1.5px solid #9DC0EC !important;
            border-radius: 9px !important;
            font-size: 13px;
            font-weight: 600;
            color: #0B2863;
            outline: none;
        }
        .cmp-search-input:focus {
            border-color: #1565C0 !important;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .cmp-select {
            height: 37px;
            padding: 0 32px 0 12px !important;
            background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' viewBox='0 0 24 24' stroke='%230B2863' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 10px center !important;
            border: 1.5px solid #9DC0EC !important;
            border-radius: 9px !important;
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
            cursor: pointer;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }

        /* Buttons */
        .cmp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 36px;
            padding: 0 13px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1.5px solid transparent;
            transition: all 0.14s ease;
            white-space: nowrap;
        }
        .cmp-btn-outline {
            background: #FFFFFF;
            border-color: #9DC0EC;
            color: #0B2863;
        }
        .cmp-btn-outline:hover { background: #EFF6FF; border-color: #1565C0; }
        .cmp-btn-primary {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border-color: #0052B4;
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(0, 82, 180, 0.25);
        }
        .cmp-btn-primary:hover { filter: brightness(1.06); }
        .cmp-btn-navy {
            background: #0F294A;
            border-color: #0B2863;
            color: #FFFFFF;
        }
        .cmp-btn-navy:hover { background: #0B2863; }
        .cmp-btn-green {
            background: #16A34A;
            border-color: #15803D;
            color: #FFFFFF;
        }
        .cmp-btn-green:hover { background: #15803D; }

        .cmp-badge-pill {
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            background: #DBEAFE;
            color: #0052B4;
        }

        /* 3-Column Company Cards Grid */
        .cmp-grid-wrap {
            padding: 16px;
            background: #FFFFFF;
        }
        .cmp-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 1120px) { .cmp-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .cmp-cards-grid { grid-template-columns: 1fr; } }

        .cmp-card {
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 14px;
            padding: 16px 16px 13px;
            box-shadow: 0 4px 12px rgba(15, 41, 74, 0.06);
            display: flex;
            flex-direction: column;
            gap: 11px;
            transition: box-shadow 0.14s ease, transform 0.14s ease;
        }
        .cmp-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 41, 74, 0.10);
        }
        .cmp-border-blue   { border-bottom: 4px solid #1D4ED8; }
        .cmp-border-purple { border-bottom: 4px solid #7C3AED; }
        .cmp-border-teal   { border-bottom: 4px solid #0D9488; }
        .cmp-border-navy   { border-bottom: 4px solid #0B2863; }

        .cmp-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }
        .cmp-card-id-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .cmp-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13.5px;
            font-weight: 800;
            color: #FFFFFF;
            flex-shrink: 0;
            letter-spacing: 0.03em;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.18);
        }
        .cmp-card-name {
            font-size: 15.5px;
            font-weight: 800;
            color: #0B2863;
            line-height: 1.25;
            margin: 0;
            word-break: break-word;
        }
        .cmp-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .cmp-pill-default  { background: #DBEAFE; color: #1D4ED8; border: 1px solid #93C5FD; }
        .cmp-pill-active   { background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .cmp-pill-inactive { background: #FEE2E2; color: #B91C1C; border: 1px solid #FCA5A5; }

        .cmp-kv-row { font-size: 12.5px; line-height: 1.48; color: #334155; }
        .cmp-kv-label { font-weight: 500; color: #475569; }
        .cmp-kv-val { font-weight: 700; color: #0B2863; }

        .cmp-section-heading {
            font-size: 12.5px;
            font-weight: 800;
            color: #0B2863;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .cmp-info-box {
            background: #F4F8FF;
            border: 1px solid #D5E5F7;
            border-radius: 10px;
            padding: 9px 12px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .cmp-card-footer {
            margin-top: auto;
            padding-top: 9px;
            border-top: 1.5px solid #E2ECF7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        /* Lock PDF Pastel Circular Action Buttons */
        .cmp-circle-act {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 13.5px;
            cursor: pointer;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .cmp-circle-act:hover { transform: scale(1.08); filter: brightness(0.95); }
        .cmp-circle-edit { background: #FEF9C3; color: #B45309; }
        .cmp-circle-doc  { background: #DBEAFE; color: #1D4ED8; }
        .cmp-circle-del  { background: #FEE2E2; color: #DC2626; }

        /* Modals */
        .cmp-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(11, 40, 99, 0.56);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .cmp-modal-dialog {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 16px;
            box-shadow: 0 24px 50px rgba(11, 40, 99, 0.28);
            width: 100%;
            max-width: 920px;
            max-height: calc(100vh - 32px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .cmp-modal-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            color: #FFFFFF;
        }
        .cmp-modal-head-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .cmp-modal-head-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }
        .cmp-modal-title { font-size: 17px; font-weight: 800; color: #FFFFFF; margin: 0; line-height: 1.25; }
        .cmp-modal-sub { font-size: 12px; color: #E3F2FD; margin: 2px 0 0; }
        .cmp-modal-body {
            padding: 18px 22px;
            flex: 1 1 auto;
            min-height: 0;
            max-height: calc(100vh - 195px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #93b4dc #f1f6fb;
            display: flex;
            flex-direction: column;
            gap: 16px;
            background: #F4F8FF;
        }
        .cmp-modal-body > * { flex-shrink: 0; }

        .cmp-form-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 13px 15px; }
        .cmp-disbursement-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 15px; }
        .cmp-form-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px 15px; }
        @media (max-width: 820px) { .cmp-form-grid-3, .cmp-disbursement-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .cmp-form-grid-3, .cmp-disbursement-grid, .cmp-form-grid-2 { grid-template-columns: 1fr; } }

        .cmp-field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            margin-bottom: 5px;
        }
        .cmp-field-input, .cmp-field-select {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            outline: none;
        }
        .cmp-field-input:focus, .cmp-field-select:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .cmp-bank-box {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(21, 101, 192, 0.08);
        }
        .cmp-bank-head {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            cursor: pointer;
            min-height: 44px;
            padding-right: 16px;
        }
        .cmp-bank-tab-group {
            display: flex;
            align-items: stretch;
            flex: 0 0 auto;
        }
        .cmp-bank-tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 800;
            padding: 6px 16px;
            white-space: nowrap;
        }
        .cmp-bank-tab-ico {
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
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .cmp-bank-cap {
            width: 30px;
            min-height: 44px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .cmp-bank-chevron {
            display: inline-flex;
            align-items: center;
            color: #0866D9;
            font-size: 13px;
        }
        .cmp-circle-frozen {
            background: #F1F5F9 !important;
            color: #94A3B8 !important;
            opacity: 0.65;
            cursor: not-allowed !important;
        }
        .cmp-circle-frozen:hover { transform: none !important; filter: none !important; }
        .cmp-modal-footer {
            background: #FFFFFF;
            border-top: 1.5px solid #D5E5F7;
            padding: 13px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
    </style>

    @php
        $initialFormMode = old('_form_mode', '');
        $isCurrentUserAdmin = Auth::user()?->isAdmin() ?? false;
        $isPrimaryAdminUser = Auth::user()?->isPrimaryAdmin() ?? false;
        $isSecondaryAdminUser = Auth::user()?->isSecondaryAdmin() ?? false;
        $isSecondAdminUser = Auth::user()?->isSecondAdmin() ?? false;
        $isThirdOrHigherAdminUser = Auth::user()?->isThirdOrHigherAdmin() ?? false;
        $ringRadius = 23;
        $ringCircumference = round(2 * pi() * $ringRadius, 2);
        $ringDashOffset = round($ringCircumference * (1 - ($activeTrackingPct / 100)), 2);
        $accentCycle = ['cmp-border-blue', 'cmp-border-purple', 'cmp-border-teal', 'cmp-border-navy'];
        $avatarColors = ['#1D4ED8', '#7C3AED', '#0D9488', '#0B2863', '#2563EB', '#059669'];
    @endphp

    <div class="cmp-shell"
         x-data="companiesSetupState({
            createModalOpen: {{ $initialFormMode === 'create' ? 'true' : 'false' }},
            isAdminUser: {{ $isCurrentUserAdmin ? 'true' : 'false' }},
            isPrimaryAdminUser: {{ $isPrimaryAdminUser ? 'true' : 'false' }},
            isSecondaryAdminUser: {{ $isSecondaryAdminUser ? 'true' : 'false' }},
            isSecondAdminUser: {{ $isSecondAdminUser ? 'true' : 'false' }},
            isThirdOrHigherAdminUser: {{ $isThirdOrHigherAdminUser ? 'true' : 'false' }}
         })">
        <div class="cmp-container">

            <!-- Breadcrumb -->
            <div class="cmp-breadcrumb">
                <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>/</span>
                <span>Master Data Management</span>
                <span>/</span>
                <span style="color:#0B2863;">Bidding Companies</span>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="cmp-alert-success">
                    <span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:18px;cursor:pointer;color:#14532D;">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="cmp-alert-error"><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="cmp-alert-error">
                    <div style="font-weight: 800; margin-bottom: 4px;"><i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i>Please fix the following errors:</div>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. Lock PDF Master Header Banner + Total Companies Wave KPI Card -->
            <div class="cmp-hero-row">
                <div class="cmp-banner">
                    <svg class="cmp-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                        <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                    </svg>

                    <div class="cmp-banner-secretariat" aria-hidden="true">
                        <svg width="200" height="82" viewBox="0 0 240 90" fill="none">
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

                    <div class="cmp-banner-left">
                        <div class="cmp-banner-icon" aria-hidden="true">
                            <x-master-icon type="companies" />
                        </div>
                        <div class="cmp-banner-divider" aria-hidden="true"></div>
                        <div style="min-width: 0;">
                            <h1 class="cmp-title">Companies &amp; Supplier Setup</h1>
                            <p class="cmp-subtitle">Manage Company Profiles, FBR Registrations, Invoice Templates &amp; Bank Disbursement Accounts</p>
                        </div>
                    </div>
                </div>

                <!-- Total Companies Wave KPI Card -->
                <div class="cmp-wave-kpi">
                    <div class="cmp-wave-ico"><i class="fa-solid fa-city"></i></div>
                    <div class="cmp-wave-body">
                        <div class="cmp-wave-lbl">Total Companies</div>
                        <div class="cmp-wave-val">{{ str_pad((string) $totalCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="cmp-wave-sub">+{{ $thisMonthCount }} this month &bull; {{ $activeCount }} Active</div>
                    </div>
                    <div class="cmp-ring-wrap" title="{{ $activeTrackingPct }}% Active">
                        <svg width="58" height="58" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#E2E8F0" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $ringRadius }}" fill="none" stroke="#1D4ED8" stroke-width="5.5"
                                    stroke-dasharray="{{ $ringCircumference }}"
                                    stroke-dashoffset="{{ $ringDashOffset }}"
                                    stroke-linecap="round" />
                        </svg>
                        <span class="cmp-ring-text">{{ $activeTrackingPct }}%</span>
                    </div>
                    <svg class="cmp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="#DBEAFE"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="#BFDBFE" fill-opacity="0.7"/></svg>
                </div>
            </div>

            <!-- 2. Locked Curved-Tab Section: Configured Companies -->
            <div class="cmp-lock-card">
                <div class="cmp-lock-strip">
                    <div class="cmp-tab-group">
                        <div class="cmp-section-tab">
                            <span class="cmp-tab-ico"><i class="fa-solid fa-building-circle-check"></i></span>
                            <span>Configured Companies</span>
                        </div>
                        <svg class="cmp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/>
                        </svg>
                    </div>

                    <div class="cmp-strip-right">
                        <button type="button" id="btn_open_add_company" @click="openCreate()" class="cmp-btn cmp-btn-primary">
                            <i class="fa-solid fa-plus"></i>
                            <span>+ Add New Company</span>
                        </button>

                        <button type="button" id="btn_download_companies_pdf" @click="downloadCompaniesPdf()" class="cmp-btn cmp-btn-navy" :disabled="pdfDownloading" :style="pdfDownloading ? 'opacity: 0.7; cursor: wait;' : ''">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span x-text="pdfDownloading ? 'Preparing PDF...' : 'Download PDF'"></span>
                        </button>

                        <a href="{{ route('companies.export') }}" id="btn_download_companies_report" class="cmp-btn cmp-btn-green">
                            <i class="fa-solid fa-file-excel"></i>
                            <span>Download Excel</span>
                        </a>
                    </div>
                </div>

                <!-- Search & Status Filter Strip -->
                <form method="GET" action="{{ route('companies.index') }}" class="cmp-filter-subbar">
                    <div class="cmp-search-wrap">
                        <i class="fa-solid fa-magnifying-glass cmp-search-icon"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search companies, NTN, AGPR or email..." class="cmp-search-input">
                    </div>

                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <select name="status" onchange="this.form.submit()" class="cmp-select">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Statuses</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active Only</option>
                            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                        </select>

                        <button type="submit" class="cmp-btn cmp-btn-primary">
                            <i class="fa-solid fa-filter"></i>
                            <span>Filter</span>
                        </button>

                        @if($search !== '' || $status !== 'all')
                            <a href="{{ route('companies.index') }}" class="cmp-btn cmp-btn-outline" style="color:#DC2626;border-color:#FCA5A5;">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </form>

                <!-- 3. Configured Company Cards Grid (3-Column Grid Matching Reference) -->
                <div class="cmp-grid-wrap">
                    @if($companies->isEmpty())
                        <div style="background: #F8FBFF; border: 1.5px dashed #9DC0EC; border-radius: 14px; padding: 52px 24px; text-align: center;">
                            <div style="font-size: 36px; color: #1D4ED8; margin-bottom: 10px;"><i class="fa-solid fa-building"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #0B2863;">No Bidding Companies Found</div>
                            <p style="font-size: 13px; color: #64748b; margin: 6px 0 16px;">Click "+ Add New Company" above to register a bidding company profile.</p>
                            <button type="button" @click="openCreate()" class="cmp-btn cmp-btn-primary"><i class="fa-solid fa-plus"></i><span>+ Add New Company</span></button>
                        </div>
                    @else
                        <div class="cmp-cards-grid">
                            @foreach($companies as $idx => $comp)
                                @php
                                    $words = preg_split('/[\s\-\/]+/', trim((string) $comp->company_name), -1, PREG_SPLIT_NO_EMPTY);
                                    $initials = '';
                                    foreach (array_slice($words, 0, 2) as $w) {
                                        $initials .= strtoupper(mb_substr($w, 0, 1));
                                    }
                                    if ($initials === '') $initials = 'CO';
                                    $borderCls = $accentCycle[$idx % count($accentCycle)];
                                    $avatarBg = $avatarColors[$idx % count($avatarColors)];
                                    $isInactive = strtolower((string) ($comp->status ?? 'active')) === 'inactive';
                                @endphp
                                <div class="cmp-card {{ $borderCls }}">
                                    <!-- Card Top Header -->
                                    <div class="cmp-card-top">
                                        <div class="cmp-card-id-wrap">
                                            <div class="cmp-avatar" style="background-color: {{ $avatarBg }};">{{ $initials }}</div>
                                            <h3 class="cmp-card-name">{{ $comp->company_name }}</h3>
                                        </div>

                                        @if($comp->is_default)
                                            <span class="cmp-status-pill cmp-pill-default">
                                                <i class="fa-solid fa-star" style="font-size: 10px;"></i>
                                                Primary Default
                                            </span>
                                        @elseif($isInactive)
                                            <span class="cmp-status-pill cmp-pill-inactive">
                                                <i class="fa-solid fa-circle-xmark" style="font-size: 10px;"></i>
                                                Inactive
                                            </span>
                                        @else
                                            <span class="cmp-status-pill cmp-pill-active">
                                                <i class="fa-solid fa-circle-check" style="font-size: 10px;"></i>
                                                Active
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Direct Contact Info -->
                                    <div style="display: flex; flex-direction: column; gap: 2px;">
                                        <div class="cmp-kv-row">
                                            <span class="cmp-kv-label">Contact No:</span>
                                            <span class="cmp-kv-val">{{ $comp->contact_number ?: '-' }}</span>
                                        </div>
                                        <div class="cmp-kv-row">
                                            <span class="cmp-kv-label">Email:</span>
                                            <span class="cmp-kv-val">{{ $comp->email ?: '-' }}</span>
                                        </div>
                                    </div>

                                    <!-- Section 1: FBR Registrations and Vendor Details -->
                                    <div>
                                        <div class="cmp-section-heading">
                                            <i class="fa-solid fa-id-card" style="color:#0052B4;"></i>
                                            <span>FBR Registrations and Vendor Details:</span>
                                        </div>
                                        <div class="cmp-info-box">
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">NTN:</span> <span class="cmp-kv-val">{{ $comp->ntn ?: '-' }}</span></div>
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">GST:</span> <span class="cmp-kv-val">{{ $comp->gst ?: '-' }}</span></div>
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">SST:</span> <span class="cmp-kv-val">{{ $comp->sst ?: '-' }}</span></div>
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">Vendor AGPR:</span> <span class="cmp-kv-val">{{ $comp->vendor_no ?: '-' }}</span></div>
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">Vendor AG Sindh:</span> <span class="cmp-kv-val">{{ $comp->vendor_ag_sindh ?: '-' }}</span></div>
                                        </div>
                                    </div>

                                    <!-- Section 2: Office / Business Address -->
                                    <div>
                                        <div class="cmp-section-heading">
                                            <i class="fa-solid fa-location-dot" style="color:#0D9488;"></i>
                                            <span>Office / Business Address:</span>
                                        </div>
                                        <div class="cmp-info-box">
                                            <div class="cmp-kv-row"><span class="cmp-kv-val" style="font-weight: 600;">{{ $comp->address ?: '-' }}</span></div>
                                        </div>
                                    </div>

                                    <!-- Section 3: Bank Account Details -->
                                    <div>
                                        <div class="cmp-section-heading">
                                            <i class="fa-solid fa-building-columns" style="color:#1D4ED8;"></i>
                                            <span>Bank Account Details:</span>
                                        </div>
                                        <div class="cmp-info-box">
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">Account Title:</span> <span class="cmp-kv-val">{{ $comp->account_title ?: '-' }}</span></div>
                                            <div class="cmp-kv-row">
                                                <span class="cmp-kv-label">Bank &amp; Branch:</span>
                                                <span class="cmp-kv-val">
                                                    @if($comp->bank_name || $comp->bank_branch_code)
                                                        {{ $comp->bank_name ?: '' }}{{ $comp->bank_branch_code ? ($comp->bank_name ? ' (Br. ' . $comp->bank_branch_code . ')' : 'Br. ' . $comp->bank_branch_code) : '' }}
                                                    @else
                                                        -
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">Account No:</span> <span class="cmp-kv-val">{{ $comp->account_no ?: '-' }}</span></div>
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">IBAN:</span> <span class="cmp-kv-val">{{ $comp->iban ?: '-' }}</span></div>
                                            <div class="cmp-kv-row"><span class="cmp-kv-label">CNIC:</span> <span class="cmp-kv-val">{{ $comp->cnic ?: '-' }}</span></div>
                                            @if($comp->ddo_code)
                                                <div class="cmp-kv-row"><span class="cmp-kv-label">DDO Code:</span> <span class="cmp-kv-val">{{ $comp->ddo_code }}</span></div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Card Bottom Footer Actions -->
                                    <div class="cmp-card-footer">
                                        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                            @if(!$comp->is_default)
                                                <form method="POST" action="{{ route('companies.set-default', $comp) }}" style="display: inline; margin: 0;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            style="height: 29px; padding: 0 11px; border-radius: 7px; border: 1px solid #93C5FD; background: #EFF6FF; color: #0052B4; font-size: 11.5px; font-weight: 700; cursor: pointer;">
                                                        <i class="fa-solid fa-star" style="margin-right:4px;"></i>Set Default
                                                    </button>
                                                </form>
                                            @else
                                                <span style="font-size: 11.5px; font-weight: 800; color: #0052B4;">
                                                    <i class="fa-solid fa-check-double" style="margin-right:4px;"></i>Default Billing Profile
                                                </span>
                                            @endif
                                        </div>

                                        @php
                                            $isOfficialComp = $comp->isOfficialFixedCompany();
                                            $lockedForUser = $isOfficialComp && !$isCurrentUserAdmin;
                                            $editLockedForUser = $isThirdOrHigherAdminUser || $lockedForUser;
                                            $delLockedForUser = $isSecondaryAdminUser || $lockedForUser;
                                        @endphp
                                        <div style="display: flex; align-items: center; gap: 6px;">
                                            <a href="{{ route('companies.pdf-preview', $comp) }}"
                                               target="_blank"
                                               class="cmp-circle-act cmp-circle-doc"
                                               title="View PDF Print Preview">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <button type="button"
                                                    @if($editLockedForUser) disabled aria-disabled="true" @else @click="requestProtectedEdit({{ json_encode($comp) }})" @endif
                                                    class="cmp-circle-act cmp-circle-edit {{ $editLockedForUser ? 'cmp-circle-frozen' : '' }}"
                                                    title="{{ $isThirdOrHigherAdminUser ? 'Locked: Company Editing Is Disabled for 3rd+ Admin' : ($editLockedForUser ? 'Frozen: Admin Password Required to Edit Official Company' : ($isSecondAdminUser ? 'Edit Company Details (Your 2nd Admin Password Required)' : ($isOfficialComp ? 'Edit Company Details (Main System Admin Password Required)' : 'Edit Company Details'))) }}">
                                                <i class="fa-solid {{ $editLockedForUser ? 'fa-lock' : 'fa-pen-to-square' }}"></i>
                                            </button>

                                            <form id="del-comp-{{ $comp->id }}"
                                                  method="POST"
                                                  action="{{ route('companies.destroy', $comp) }}"
                                                  style="display: inline; margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        @if($delLockedForUser) disabled aria-disabled="true" @else @click="requestProtectedDelete('del-comp-{{ $comp->id }}', '{{ addslashes($comp->company_name) }}', {{ $isOfficialComp ? 'true' : 'false' }})" @endif
                                                        class="cmp-circle-act cmp-circle-del {{ $delLockedForUser ? 'cmp-circle-frozen' : '' }}"
                                                        title="{{ $isSecondaryAdminUser ? 'Frozen: Delete Not Allowed (Primary Admin Only)' : ($delLockedForUser ? 'Frozen: Only Admin Can Delete Official Company' : ($isOfficialComp ? 'Delete Official Company (Admin Password Required)' : 'Delete Company')) }}">
                                                    <i class="fa-solid {{ $delLockedForUser ? 'fa-lock' : 'fa-trash-can' }}"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div style="margin-top: 16px;">
                            <x-erp-pagination :paginator="$companies" label="companies" />
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ======================================================================
             ADD NEW COMPANY POPUP MODAL
             ====================================================================== -->
        <div x-show="createModalOpen"
             x-cloak
             class="cmp-modal-backdrop"
             style="display: none;">
            <div class="cmp-modal-dialog">
                <div class="cmp-modal-head">
                    <div class="cmp-modal-head-left">
                        <div class="cmp-modal-head-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <div>
                            <h3 class="cmp-modal-title">Add New Company</h3>
                            <p class="cmp-modal-sub">Configure Billing, Tax Registrations, Invoice Preferences &amp; Disbursement Account Details</p>
                        </div>
                    </div>
                    <button type="button" @click="createModalOpen = false"
                            style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.35); background: rgba(255,255,255,0.16); color: #FFFFFF; cursor: pointer; font-size: 18px; line-height: 1; flex-shrink: 0;">
                        &times;
                    </button>
                </div>

                <form method="POST" action="{{ route('companies.store') }}" style="display: flex; flex-direction: column; overflow: hidden; flex: 1 1 auto; min-height: 0;">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">

                    <div class="cmp-modal-body">
                        <!-- Company Identification & Registration -->
                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="infoOpen = !infoOpen">
                                <div class="cmp-bank-tab-group">
                                    <div class="cmp-bank-tab">
                                        <span class="cmp-bank-tab-ico"><i class="fa-solid fa-id-card"></i></span>
                                        <span>Company Identification &amp; Registration</span>
                                    </div>
                                    <svg class="cmp-bank-cap" viewBox="0 0 30 44" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,44 C13,44 17,0 30,0 Z" fill="#0866D9"/>
                                    </svg>
                                </div>
                                <span class="cmp-bank-chevron">
                                    <i class="fa-solid fa-chevron-down" :style="infoOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;"></i>
                                </span>
                            </div>

                            <div x-show="infoOpen" style="padding: 16px 18px;">
                                <div class="cmp-form-grid-3">
                                    <div>
                                        <label for="add_company_name" class="cmp-field-label">Company Name <span style="color: #DC2626;">*</span></label>
                                        <input type="text" id="add_company_name" name="company_name" value="{{ old('company_name') }}" required
                                               placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_vendor_no" class="cmp-field-label">Vendor No (AGPR)</label>
                                        <input type="text" id="add_vendor_no" name="vendor_no" value="{{ old('vendor_no') }}"
                                               placeholder="Vendor No AGPR" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_vendor_ag_sindh" class="cmp-field-label">Vendor No (AG Sindh)</label>
                                        <input type="text" id="add_vendor_ag_sindh" name="vendor_ag_sindh" value="{{ old('vendor_ag_sindh') }}"
                                               placeholder="Vendor No (AG Sindh)" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="add_ntn" class="cmp-field-label">NTN Number</label>
                                        <input type="text" id="add_ntn" name="ntn" value="{{ old('ntn') }}"
                                               placeholder="e.g. 4102388-1" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_gst" class="cmp-field-label">GST Number</label>
                                        <input type="text" id="add_gst" name="gst" value="{{ old('gst') }}"
                                               placeholder="e.g. STRN / GST Number" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_sst" class="cmp-field-label">SST Number (Sindh Tax)</label>
                                        <input type="text" id="add_sst" name="sst" value="{{ old('sst') }}"
                                               placeholder="e.g. S4102725-1" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="add_contact_number" class="cmp-field-label">Contact Phone</label>
                                        <input type="text" id="add_contact_number" name="contact_number" value="{{ old('contact_number') }}"
                                               placeholder="+92 300 0000000" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_email" class="cmp-field-label">Email (Optional)</label>
                                        <input type="email" id="add_email" name="email" value="{{ old('email') }}"
                                               placeholder="company@example.com" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_address" class="cmp-field-label">Office / Business Address</label>
                                        <input type="text" id="add_address" name="address" value="{{ old('address') }}"
                                               placeholder="Office address, city" class="cmp-field-input">
                                    </div>
                                </div>

                                <!-- Template Design Selectors -->
                                <div class="cmp-form-grid-2" style="margin-top: 15px; padding-top: 15px; border-top: 1.5px dashed #D5E5F7;">
                                    <div>
                                        <label for="add_invoice_template" class="cmp-field-label">Sales Tax Invoice Pattern</label>
                                        <select id="add_invoice_template" name="invoice_template" class="cmp-field-select">
                                            @foreach($templateOptions as $tKey => $tOpt)
                                                <option value="{{ $tKey }}" {{ old('invoice_template', 'navy_wave') === $tKey ? 'selected' : '' }}>
                                                    {{ $tOpt['name'] }} ({{ $tOpt['badge'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="add_body_style" class="cmp-field-label">Quotation Body Table Style</label>
                                        <select id="add_body_style" name="body_style" class="cmp-field-select">
                                            @foreach($bodyStyleOptions as $bKey => $bOpt)
                                                <option value="{{ $bKey }}" {{ old('body_style', 'corporate_navy') === $bKey ? 'selected' : '' }}>
                                                    {{ $bOpt['name'] }} ({{ $bOpt['badge'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account & Disbursement Details (Optional) -->
                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="bankOpen = !bankOpen">
                                <div class="cmp-bank-tab-group">
                                    <div class="cmp-bank-tab">
                                        <span class="cmp-bank-tab-ico"><i class="fa-solid fa-building-columns"></i></span>
                                        <span>Account &amp; Disbursement Details (Optional)</span>
                                    </div>
                                    <svg class="cmp-bank-cap" viewBox="0 0 30 44" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,44 C13,44 17,0 30,0 Z" fill="#0866D9"/>
                                    </svg>
                                </div>
                                <span class="cmp-bank-chevron">
                                    <i class="fa-solid fa-chevron-down" :style="bankOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;"></i>
                                </span>
                            </div>

                            <div x-show="bankOpen" style="padding: 16px 18px;">
                                <div class="cmp-disbursement-grid">
                                    <div>
                                        <label for="add_account_title" class="cmp-field-label">Account Title (Optional)</label>
                                        <input type="text" id="add_account_title" name="account_title" value="{{ old('account_title') }}"
                                               placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_bank_name" class="cmp-field-label">Bank Name (Optional)</label>
                                        <input type="text" id="add_bank_name" name="bank_name" value="{{ old('bank_name') }}"
                                               placeholder="e.g. National Bank of Pakistan" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_bank_branch_code" class="cmp-field-label">Bank Branch Code (Optional)</label>
                                        <input type="text" id="add_bank_branch_code" name="bank_branch_code" value="{{ old('bank_branch_code') }}"
                                               placeholder="e.g. 0164" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="add_account_no" class="cmp-field-label">Account No. (Optional)</label>
                                        <input type="text" id="add_account_no" name="account_no" value="{{ old('account_no') }}"
                                               placeholder="e.g. 100234567891" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_iban" class="cmp-field-label">IBAN (Optional)</label>
                                        <input type="text" id="add_iban" name="iban" value="{{ old('iban') }}"
                                               placeholder="e.g. PK01NBBP0100234567892" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="add_cnic" class="cmp-field-label">CNIC Number (Optional)</label>
                                        <input type="text" id="add_cnic" name="cnic" value="{{ old('cnic') }}"
                                               placeholder="e.g. 42101-1234567-1" class="cmp-field-input">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmp-modal-footer">
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: #0B2863; cursor: pointer;">
                            <input type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: #1565C0;">
                            <span>Set as Primary Default Company for New Bills</span>
                        </label>

                        <div style="display: flex; align-items: center; gap: 10px;">
                            <button type="button" @click="createModalOpen = false" class="cmp-btn cmp-btn-outline">
                                <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                            </button>
                            <button type="submit" class="cmp-btn cmp-btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Save Company Profile</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ======================================================================
             EDIT COMPANY MODAL
             ====================================================================== -->
        <div x-show="editModalOpen"
             x-cloak
             class="cmp-modal-backdrop"
             style="display: none;">
            <div class="cmp-modal-dialog">
                <div class="cmp-modal-head">
                    <div class="cmp-modal-head-left">
                        <div class="cmp-modal-head-icon">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </div>
                        <div>
                            <h3 class="cmp-modal-title">Edit Company Details</h3>
                            <p class="cmp-modal-sub">Update Billing, Tax Registrations, Invoice Preferences &amp; Disbursement Account Details</p>
                        </div>
                    </div>
                    <button type="button" @click="editModalOpen = false"
                            style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.35); background: rgba(255,255,255,0.16); color: #FFFFFF; cursor: pointer; font-size: 18px; line-height: 1; flex-shrink: 0;">
                        &times;
                    </button>
                </div>

                <form :action="'{{ url('/companies') }}/' + editCompany.id" method="POST" style="display: flex; flex-direction: column; overflow: hidden; flex: 1 1 auto; min-height: 0;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="ddo_code" :value="editCompany.ddo_code">
                    <input type="hidden" name="admin_password" :value="editAdminPassword">
                    <input type="hidden" name="invoice_template" :value="editCompany.invoice_template">
                    <input type="hidden" name="body_style" :value="editCompany.body_style">

                    <div class="cmp-modal-body">
                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="editInfoOpen = !editInfoOpen">
                                <div class="cmp-bank-tab-group">
                                    <div class="cmp-bank-tab">
                                        <span class="cmp-bank-tab-ico"><i class="fa-solid fa-id-card"></i></span>
                                        <span>Company Identification &amp; Registration</span>
                                    </div>
                                    <svg class="cmp-bank-cap" viewBox="0 0 30 44" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,44 C13,44 17,0 30,0 Z" fill="#0866D9"/>
                                    </svg>
                                </div>
                                <span class="cmp-bank-chevron">
                                    <i class="fa-solid fa-chevron-down" :style="editInfoOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;"></i>
                                </span>
                            </div>

                            <div x-show="editInfoOpen" style="padding: 16px 18px;">
                                <div class="cmp-form-grid-3">
                                    <div>
                                        <label for="edit_company_name" class="cmp-field-label">Company Name <span style="color: #DC2626;">*</span></label>
                                        <input type="text" id="edit_company_name" name="company_name" x-model="editCompany.company_name" required placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_vendor_no" class="cmp-field-label">Vendor No (AGPR)</label>
                                        <input type="text" id="edit_vendor_no" name="vendor_no" x-model="editCompany.vendor_no" placeholder="Vendor No AGPR" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_vendor_ag_sindh" class="cmp-field-label">Vendor No (AG Sindh)</label>
                                        <input type="text" id="edit_vendor_ag_sindh" name="vendor_ag_sindh" x-model="editCompany.vendor_ag_sindh" placeholder="Vendor No (AG Sindh)" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="edit_ntn" class="cmp-field-label">NTN Number</label>
                                        <input type="text" id="edit_ntn" name="ntn" x-model="editCompany.ntn" placeholder="e.g. 4102388-1" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_gst" class="cmp-field-label">GST Number</label>
                                        <input type="text" id="edit_gst" name="gst" x-model="editCompany.gst" placeholder="e.g. STRN / GST Number" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_sst" class="cmp-field-label">SST Number (Sindh Tax)</label>
                                        <input type="text" id="edit_sst" name="sst" x-model="editCompany.sst" placeholder="e.g. S4102725-1" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="edit_contact_number" class="cmp-field-label">Contact Phone</label>
                                        <input type="text" id="edit_contact_number" name="contact_number" x-model="editCompany.contact_number" placeholder="+92 300 0000000" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_email" class="cmp-field-label">Email (Optional)</label>
                                        <input type="email" id="edit_email" name="email" x-model="editCompany.email" placeholder="company@example.com" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_address" class="cmp-field-label">Office / Business Address</label>
                                        <input type="text" id="edit_address" name="address" x-model="editCompany.address" placeholder="Office address, city" class="cmp-field-input">
                                    </div>
                                </div>

                                <div class="cmp-form-grid-3" style="margin-top: 15px; padding-top: 15px; border-top: 1.5px dashed #D5E5F7;">
                                    <div>
                                        <label for="edit_status" class="cmp-field-label">Company Status</label>
                                        <select id="edit_status" name="status" x-model="editCompany.status" class="cmp-field-select">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="cmp-bank-box">
                            <div class="cmp-bank-head" @click="editBankOpen = !editBankOpen">
                                <div class="cmp-bank-tab-group">
                                    <div class="cmp-bank-tab">
                                        <span class="cmp-bank-tab-ico"><i class="fa-solid fa-building-columns"></i></span>
                                        <span>Account &amp; Disbursement Details (Optional)</span>
                                    </div>
                                    <svg class="cmp-bank-cap" viewBox="0 0 30 44" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="M0,0 L0,44 C13,44 17,0 30,0 Z" fill="#0866D9"/>
                                    </svg>
                                </div>
                                <span class="cmp-bank-chevron">
                                    <i class="fa-solid fa-chevron-down" :style="editBankOpen ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.15s;"></i>
                                </span>
                            </div>

                            <div x-show="editBankOpen" style="padding: 16px 18px;">
                                <div class="cmp-disbursement-grid">
                                    <div>
                                        <label for="edit_account_title" class="cmp-field-label">Account Title (Optional)</label>
                                        <input type="text" id="edit_account_title" name="account_title" x-model="editCompany.account_title" placeholder="e.g. Al Madina Enterprises" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_bank_name" class="cmp-field-label">Bank Name (Optional)</label>
                                        <input type="text" id="edit_bank_name" name="bank_name" x-model="editCompany.bank_name" placeholder="e.g. National Bank of Pakistan" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_bank_branch_code" class="cmp-field-label">Bank Branch Code (Optional)</label>
                                        <input type="text" id="edit_bank_branch_code" name="bank_branch_code" x-model="editCompany.bank_branch_code" placeholder="e.g. 0164" class="cmp-field-input">
                                    </div>

                                    <div>
                                        <label for="edit_account_no" class="cmp-field-label">Account No. (Optional)</label>
                                        <input type="text" id="edit_account_no" name="account_no" x-model="editCompany.account_no" placeholder="e.g. 100234567891" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_iban" class="cmp-field-label">IBAN (Optional)</label>
                                        <input type="text" id="edit_iban" name="iban" x-model="editCompany.iban" placeholder="e.g. PK01NBBP0100234567892" class="cmp-field-input">
                                    </div>
                                    <div>
                                        <label for="edit_cnic" class="cmp-field-label">CNIC Number (Optional)</label>
                                        <input type="text" id="edit_cnic" name="cnic" x-model="editCompany.cnic" placeholder="e.g. 42101-1234567-1" class="cmp-field-input">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmp-modal-footer">
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: #0B2863; cursor: pointer;">
                            <input type="checkbox" name="is_default" value="1" x-model="editCompany.is_default" style="width: 16px; height: 16px; accent-color: #1565C0;">
                            <span>Set as Primary Default Company for New Bills</span>
                        </label>

                        <div style="display: flex; align-items: center; gap: 10px;">
                            <button type="button" @click="editModalOpen = false" class="cmp-btn cmp-btn-outline">
                                <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                            </button>
                            <button type="submit" class="cmp-btn cmp-btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Update Company Profile</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ======================================================================
             ADMIN PASSWORD CONFIRMATION MODAL (OFFICIAL FIXED COMPANIES)
             ====================================================================== -->
        <div x-show="pwdModalOpen"
             x-cloak
             class="cmp-modal-backdrop"
             style="display: none;">
            <div @click.outside="pwdModalOpen = false" class="cmp-modal-dialog" style="max-width: 460px;">
                <div class="cmp-modal-head">
                    <div class="cmp-modal-head-left">
                        <div class="cmp-modal-head-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h3 class="cmp-modal-title" x-text="pwdModalTitle">Admin Password Required</h3>
                            <p class="cmp-modal-sub">Protected Official Company Verification</p>
                        </div>
                    </div>
                    <button type="button" @click="pwdModalOpen = false"
                            style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.35); background: rgba(255,255,255,0.16); color: #FFFFFF; cursor: pointer; font-size: 18px; line-height: 1; flex-shrink: 0;">
                        &times;
                    </button>
                </div>

                <form @submit.prevent="submitAdminPasswordCheck()" style="padding: 18px 22px; background: #F8FBFF;">
                    <p style="margin: 0 0 12px; font-size: 13px; font-weight: 600; color: #1E293B; line-height: 1.5;" x-text="pwdModalSub"></p>
                    <div>
                        <label for="official_admin_password" class="cmp-field-label">Administrator Password <span style="color:#DC2626;">*</span></label>
                        <input type="password"
                               id="official_admin_password"
                               x-model="pwdInput"
                               placeholder="Enter your Admin login password..."
                               class="cmp-field-input"
                               required
                               autofocus>
                    </div>
                    <p x-show="pwdError" x-text="pwdError" style="margin: 8px 0 0; font-size: 12px; font-weight: 700; color: #DC2626;"></p>

                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                        <button type="button" @click="pwdModalOpen = false" class="cmp-btn cmp-btn-outline">
                            <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                        </button>
                        <button type="submit"
                                :disabled="pwdChecking"
                                class="cmp-btn"
                                :class="pwdModalMode === 'delete' ? 'cmp-btn-navy' : 'cmp-btn-primary'"
                                :style="pwdModalMode === 'delete' ? 'background:#DC2626;border-color:#B91C1C;' : ''">
                            <i class="fa-solid fa-unlock-keyhole"></i>
                            <span x-text="pwdChecking ? 'Verifying...' : (pwdModalMode === 'delete' ? 'Verify &amp; Delete' : 'Verify &amp; Open Edit')"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script>
            function companiesSetupState(cfg) {
                return {
                    createModalOpen: !!cfg.createModalOpen,
                    editModalOpen: false,
                    infoOpen: true,
                    bankOpen: true,
                    editInfoOpen: true,
                    editBankOpen: true,
                    pdfDownloading: false,
                    isAdminUser: !!cfg.isAdminUser,
                    isPrimaryAdminUser: !!cfg.isPrimaryAdminUser,
                    isSecondaryAdminUser: !!cfg.isSecondaryAdminUser,
                    isSecondAdminUser: !!cfg.isSecondAdminUser,
                    isThirdOrHigherAdminUser: !!cfg.isThirdOrHigherAdminUser,
                    editAdminPassword: '',
                    pwdModalOpen: false,
                    pwdModalMode: '',
                    pwdModalTitle: '',
                    pwdModalSub: '',
                    pwdTargetCompany: null,
                    pwdFormId: '',
                    pwdInput: '',
                    pwdError: '',
                    pwdChecking: false,
                    editCompany: {
                        id: null,
                        company_name: '',
                        vendor_no: '',
                        vendor_ag_sindh: '',
                        ntn: '',
                        gst: '',
                        sst: '',
                        contact_number: '',
                        email: '',
                        address: '',
                        invoice_template: 'navy_wave',
                        body_style: 'corporate_navy',
                        account_title: '',
                        bank_name: '',
                        bank_branch_code: '',
                        account_no: '',
                        iban: '',
                        cnic: '',
                        ddo_code: '',
                        status: 'active',
                        is_default: false
                    },
                    openCreate() {
                        this.infoOpen = true;
                        this.bankOpen = true;
                        this.createModalOpen = true;
                    },
                    openEdit(comp) {
                        if (comp.is_official_fixed && !this.isAdminUser) {
                            return;
                        }
                        this.editCompany = Object.assign({
                            vendor_ag_sindh: '',
                            account_title: '',
                            bank_name: '',
                            bank_branch_code: '',
                            account_no: '',
                            iban: '',
                            cnic: '',
                            ddo_code: '',
                            status: 'active',
                            is_official_fixed: false
                        }, comp);
                        if (!this.editCompany.invoice_template) this.editCompany.invoice_template = 'navy_wave';
                        if (!this.editCompany.body_style) this.editCompany.body_style = 'corporate_navy';
                        this.editInfoOpen = true;
                        this.editBankOpen = true;
                        this.editModalOpen = true;
                    },
                    requestProtectedEdit(comp) {
                        if (this.isThirdOrHigherAdminUser) {
                            return;
                        }
                        if (!comp.is_official_fixed && !this.isSecondaryAdminUser) {
                            this.editAdminPassword = '';
                            this.openEdit(comp);
                            return;
                        }
                        if (!this.isAdminUser) {
                            return;
                        }
                        this.pwdModalMode = 'edit';
                        this.pwdTargetCompany = comp;
                        this.pwdFormId = '';
                        this.pwdModalTitle = this.isSecondAdminUser ? '2nd Admin Password Required' : 'System Admin Password Required';
                        this.pwdModalSub = this.isSecondAdminUser
                            ? 'Enter your 2nd Admin login password to edit company "' + comp.company_name + '".'
                            : 'Enter Primary System Administrator password to edit company "' + comp.company_name + '".';
                        this.pwdInput = '';
                        this.pwdError = '';
                        this.pwdModalOpen = true;
                    },
                    requestProtectedDelete(formId, name, isOfficial) {
                        if (this.isSecondaryAdminUser) {
                            return;
                        }
                        if (isOfficial) {
                            if (!this.isAdminUser) {
                                return;
                            }
                            this.pwdModalMode = 'delete';
                            this.pwdTargetCompany = null;
                            this.pwdFormId = formId;
                            this.pwdModalTitle = 'System Admin Password Required to Delete';
                            this.pwdModalSub = 'Official fixed company "' + name + '" is protected. Enter Primary System Administrator password to permanently delete it.';
                            this.pwdInput = '';
                            this.pwdError = '';
                            this.pwdModalOpen = true;
                            return;
                        }
                        this.confirmDeleteCompany(formId, name);
                    },
                    async submitAdminPasswordCheck() {
                        if (this.pwdChecking) return;
                        if (!this.pwdInput || this.pwdInput.trim() === '') {
                            this.pwdError = 'Please enter your Admin password.';
                            return;
                        }
                        this.pwdChecking = true;
                        this.pwdError = '';
                        try {
                            const res = await fetch('{{ route('companies.verify-admin-password') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ password: this.pwdInput, mode: this.pwdModalMode })
                            });
                            const data = await res.json();
                            if (!res.ok || !data.valid) {
                                this.pwdError = data.message || 'Incorrect Admin password.';
                                return;
                            }
                            const verifiedPass = this.pwdInput;
                            this.pwdModalOpen = false;
                            if (this.pwdModalMode === 'edit' && this.pwdTargetCompany) {
                                this.editAdminPassword = verifiedPass;
                                this.openEdit(this.pwdTargetCompany);
                            } else if (this.pwdModalMode === 'delete' && this.pwdFormId) {
                                const form = document.getElementById(this.pwdFormId);
                                if (form) {
                                    let passEl = form.querySelector('input[name=admin_password]');
                                    if (!passEl) {
                                        passEl = document.createElement('input');
                                        passEl.type = 'hidden';
                                        passEl.name = 'admin_password';
                                        form.appendChild(passEl);
                                    }
                                    passEl.value = verifiedPass;
                                    form.submit();
                                }
                            }
                        } catch (err) {
                            this.pwdError = 'Could not verify Admin password. Please try again.';
                        } finally {
                            this.pwdChecking = false;
                        }
                    },
                    confirmDeleteCompany(formId, name) {
                        window.openConfirmDeleteModal('Are you sure you want to delete company "' + name + '"?', function () {
                            document.getElementById(formId)?.submit();
                        });
                    },
                    async downloadCompaniesPdf() {
                        const grid = document.querySelector('.cmp-cards-grid');
                        if (!grid || !grid.querySelector('.cmp-card')) {
                            window.erpPopup.warning('No company cards are available to download.');
                            return;
                        }
                        if (this.pdfDownloading) return;
                        if (!window.html2canvas || !window.jspdf || !window.jspdf.jsPDF) {
                            window.erpPopup.info('The PDF library is still loading. Please try again in a moment.');
                            return;
                        }

                        this.pdfDownloading = true;
                        const holder = document.createElement('div');

                        try {
                            if (document.fonts && document.fonts.ready) {
                                await document.fonts.ready;
                            }

                            const cardWidth = 392;
                            const gap = 18;
                            const padding = 12;
                            const rowWidth = (cardWidth * 3) + (gap * 2);

                            holder.style.position = 'fixed';
                            holder.style.left = '-12000px';
                            holder.style.top = '0';
                            holder.style.width = (rowWidth + (padding * 2)) + 'px';
                            holder.style.background = '#ecf2f8';
                            holder.style.padding = padding + 'px';
                            holder.style.display = 'flex';
                            holder.style.flexDirection = 'column';
                            holder.style.gap = gap + 'px';
                            holder.style.zIndex = '-1';

                            const cards = Array.from(grid.querySelectorAll('.cmp-card')).map(card => card.cloneNode(true));
                            const rows = [];

                            for (let i = 0; i < cards.length; i += 3) {
                                const row = document.createElement('div');
                                row.style.display = 'flex';
                                row.style.alignItems = 'stretch';
                                row.style.gap = gap + 'px';
                                row.style.width = rowWidth + 'px';

                                cards.slice(i, i + 3).forEach(card => {
                                    card.style.width = cardWidth + 'px';
                                    card.style.maxWidth = cardWidth + 'px';
                                    card.style.boxSizing = 'border-box';
                                    row.appendChild(card);
                                });

                                holder.appendChild(row);
                                rows.push(row);
                            }

                            document.body.appendChild(holder);

                            const rowCanvases = [];
                            for (const row of rows) {
                                rowCanvases.push(await window.html2canvas(row, {
                                    scale: 2,
                                    backgroundColor: '#ecf2f8',
                                    useCORS: true
                                }));
                            }

                            const pdf = new window.jspdf.jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                            const pageWidth = pdf.internal.pageSize.getWidth();
                            const pageHeight = pdf.internal.pageSize.getHeight();
                            const margin = 8;
                            const contentWidth = pageWidth - (margin * 2);
                            const contentHeight = pageHeight - (margin * 2);
                            let cursorY = margin;

                            rowCanvases.forEach((canvas, index) => {
                                let drawWidth = contentWidth;
                                let drawHeight = (canvas.height * contentWidth) / canvas.width;

                                if (drawHeight > contentHeight) {
                                    drawHeight = contentHeight;
                                    drawWidth = (canvas.width * drawHeight) / canvas.height;
                                }

                                if (index > 0 && cursorY + drawHeight > pageHeight - margin) {
                                    pdf.addPage();
                                    cursorY = margin;
                                }

                                const imgData = canvas.toDataURL('image/jpeg', 0.95);
                                const offsetX = margin + ((contentWidth - drawWidth) / 2);
                                pdf.addImage(imgData, 'JPEG', offsetX, cursorY, drawWidth, drawHeight);
                                cursorY += drawHeight + 6;
                            });

                            const stamp = new Date().toISOString().slice(0, 10);
                            pdf.save('configured-companies-' + stamp + '.pdf');
                        } catch (error) {
                            console.error(error);
                            window.erpPopup.warning('Unable to generate the PDF right now. Please try again.');
                        } finally {
                            if (holder.parentNode) {
                                holder.parentNode.removeChild(holder);
                            }
                            this.pdfDownloading = false;
                        }
                    }
                };
            }
        </script>
    </div>
</x-app-layout>
