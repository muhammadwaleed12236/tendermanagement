<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .bi-shell,
        .bi-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            box-sizing: border-box;
        }
        .bi-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }
        .bi-shell {
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 42px;
            color: #0b2863;
            overflow-x: clip;
        }
        .bi-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .bi-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.15);
            position: relative;
            overflow: visible;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            z-index: 20;
        }
        .bi-banner-bg {
            position: absolute;
            inset: 0;
            border-radius: 12px;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }
        .bi-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .bi-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) { .bi-banner-secretariat { display: block; } }
        .bi-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 360px;
        }
        .bi-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .bi-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .bi-title {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 27px;
            letter-spacing: -0.01em;
        }
        .bi-subtitle {
            margin: 3px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .bi-banner-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            position: relative;
            z-index: 3;
            flex-shrink: 0;
        }
        .bi-banner-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 50px;
            padding: 0 15px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #D3E1F1;
            color: #0052B4;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
            cursor: pointer;
            transition: background 0.14s ease, transform 0.12s ease;
        }
        .bi-banner-btn:hover { background: #EFF6FF; transform: translateY(-1px); text-decoration: none !important; }
        .bi-banner-pill {
            position: relative;
            width: 158px;
            min-width: 158px;
            max-width: 158px;
            flex: 0 0 158px;
            height: 50px;
            padding: 0;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #D3E1F1;
            color: #000000;
            box-shadow: 0 2px 8px rgba(0, 35, 85, 0.16);
            overflow: visible;
        }
        .bi-banner-pill-lbl {
            position: absolute;
            top: 7px;
            left: 14px;
            right: 28px;
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: #475569;
            text-align: left;
            line-height: 1.1;
            margin: 0;
            pointer-events: none;
            z-index: 2;
            white-space: nowrap;
        }
        .bi-banner-pill-sel {
            width: 100% !important;
            height: 48px !important;
            padding: 22px 30px 6px 14px !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 9px !important;
            background-color: transparent !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2.4' stroke='%230052B4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 12px center !important;
            background-size: 13px 13px !important;
            color: #000000 !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            text-align: left !important;
            box-shadow: none !important;
            cursor: pointer;
            outline: none !important;
        }
        .bi-banner-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 100%;
            background: #FFFFFF;
            border: 1.5px solid #93C5FD;
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.22);
            padding: 4px;
            z-index: 80;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .bi-banner-opt {
            position: relative;
            width: 100%;
            border: none;
            background: transparent;
            color: #0F172A;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            padding: 8px 26px 8px 12px;
            border-radius: 7px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.12s ease, color 0.12s ease;
        }
        .bi-banner-opt i {
            position: absolute;
            right: 10px;
        }
        .bi-banner-opt:hover { background: #EFF6FF; color: #0052B4; }
        .bi-banner-opt.is-selected { background: #0066CC; color: #FFFFFF; }

        /* 2. TOOLBAR BAR (Breadcrumb + Year/Quarter Selectors) */
        .bi-toolbar-card {
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 14px;
            padding: 12px 16px;
            box-shadow: 0 3px 10px rgba(21, 101, 192, 0.08);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .bi-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: #64748B;
        }
        .bi-breadcrumb a {
            color: #0052B4;
            text-decoration: none;
            font-weight: 700;
        }
        .bi-breadcrumb a:hover { text-decoration: underline; }
        .bi-selectors {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .bi-sel-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .bi-sel-label {
            font-size: 12px;
            font-weight: 700;
            color: #0B2863;
            white-space: nowrap;
        }

        /* Custom Downward Dropdown (Locked PDF Rule) */
        .bi-cselect { position: relative; display: inline-block; }
        .bi-cselect-btn {
            height: 38px;
            min-width: 132px;
            padding: 0 12px;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            background: #FFFFFF;
            color: #0B2863;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(21, 101, 192, 0.06);
        }
        .bi-cselect.open .bi-cselect-btn,
        .bi-cselect-btn:focus {
            outline: none;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .bi-cselect-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            min-width: 100%;
            width: max-content;
            max-height: 240px;
            overflow-y: auto;
            background: #FFFFFF;
            border: 1.5px solid #7CA9E6;
            border-radius: 9px;
            box-shadow: 0 10px 24px rgba(15, 41, 74, 0.18);
            padding: 4px 0;
            z-index: 90;
        }
        .bi-cselect.open .bi-cselect-menu { display: block; }
        .bi-cselect-opt {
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
        .bi-cselect-opt:hover { background: #EFF6FF; color: #0B2863; }
        .bi-cselect-opt.is-selected { background: #0A58CA; color: #FFFFFF; }

        /* 3. LOCKED CURVED-TAB SECTION CARDS */
        .bi-section-card {
            border: 2px solid #1565C0;
            border-radius: 14px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
        }
        .bi-section-strip {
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
        .bi-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .bi-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            padding: 7px 14px;
            min-width: 320px;
            white-space: nowrap;
        }
        .bi-tab-ico {
            width: 34px;
            height: 34px;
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
        .bi-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .bi-strip-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 6px 0;
        }

        .bi-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 34px;
            padding: 0 13px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            color: #0052B4;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(21, 101, 192, 0.08);
            transition: background 0.14s ease, border-color 0.14s ease;
        }
        .bi-upload-btn:hover { background: #EFF6FF; border-color: #1565C0; }
        .bi-clear-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 34px;
            padding: 0 11px;
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            border-radius: 8px;
            color: #B91C1C;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .bi-clear-btn:hover { background: #FEE2E2; }

        .bi-card-body {
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .bi-textarea {
            width: 100%;
            min-height: 220px;
            padding: 14px 16px;
            background: #F8FBFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 10px;
            font-size: 12.5px;
            line-height: 1.55;
            color: #0F172A;
            outline: none;
            resize: vertical;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .bi-textarea:focus {
            background: #FFFFFF;
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }

        .bi-badge-success {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: #DCFCE7;
            border: 1.5px solid #86EFAC;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            color: #15803D;
        }
        .bi-badge-error {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: #FEF2F2;
            border: 1.5px solid #FCA5A5;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            color: #B91C1C;
        }

        /* 4. LOCKED TABLE DESIGN (Master PDF Standard, Center-Aligned) */
        .bi-table-outer {
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            padding: 6px;
            background: #FFFFFF;
            overflow-x: auto;
        }
        .bi-table {
            width: 100%;
            min-width: 1120px;
            border-collapse: separate;
            border-spacing: 3px;
            font-size: 12.5px;
        }
        .bi-table th {
            background: #D6E7FA;
            color: #0B2863;
            font-weight: 700;
            font-size: 11.5px;
            text-align: center;
            padding: 9px 8px;
            border-radius: 7px;
            border: 1px solid #BBD6F2;
            vertical-align: middle;
        }
        .bi-table td {
            background: #FFFFFF;
            color: #111111;
            font-weight: 500;
            text-align: center;
            padding: 8px 8px;
            border: 1px solid #E3F2FD;
            border-radius: 6px;
            vertical-align: middle;
        }
        .bi-table tbody tr:hover td { background: #F5F9FF; }
        .bi-table tbody tr.is-invalid td {
            background: #FFF1F2 !important;
            border-color: #FECDD3 !important;
        }

        /* Circular Lock PDF Action Buttons */
        .bi-circle-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: transform 0.12s ease, filter 0.12s ease;
        }
        .bi-circle-btn:hover { transform: scale(1.07); filter: brightness(0.95); }
        .bi-circle-edit { background: #FEF9C3; color: #B45309; }
        .bi-circle-save { background: #DCFCE7; color: #15803D; }
        .bi-circle-del  { background: #FEE2E2; color: #DC2626; }

        /* Preview Pagination Pill (Lock PDF Style) */
        .bi-pag-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 14px;
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            background: #FFFFFF;
            box-shadow: 0 3px 10px rgba(21, 101, 192, 0.08);
            font-size: 12.5px;
            font-weight: 700;
            color: #0B2863;
        }
        .bi-pag-btn {
            height: 30px;
            min-width: 30px;
            padding: 0 10px;
            border: 1.5px solid #9DC0EC;
            border-radius: 8px;
            background: #FFFFFF;
            color: #0B2863;
            font-weight: 700;
            cursor: pointer;
        }
        .bi-pag-btn:hover:not(:disabled) { background: #EFF6FF; border-color: #1565C0; }
        .bi-pag-btn:disabled { opacity: 0.45; cursor: not-allowed; }

        /* Footer Totals & Submit Bar */
        .bi-footer {
            background: #F5F8FE;
            border-top: 2px solid #B6D4F6;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .bi-totals-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
        }
        .bi-total-pill {
            padding: 7px 13px;
            background: #E8F1FD;
            border: 1px solid #B6D4F6;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0B2863;
        }
        .bi-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            background: #FFFFFF;
            border: 1.5px solid #9DC0EC;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0B2863;
            text-decoration: none;
            cursor: pointer;
        }
        .bi-btn-cancel:hover { background: #EFF6FF; }
        .bi-btn-import {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 20px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border: 1px solid #0052B4;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(0, 82, 180, 0.25);
            cursor: pointer;
            transition: opacity 0.14s ease, transform 0.12s ease;
        }
        .bi-btn-import:hover:not(:disabled) { transform: translateY(-1px); opacity: 0.95; }
        .bi-btn-import:disabled { opacity: 0.5; cursor: not-allowed; }
    </style>

    @php
        $backUrl = $backUrl ?? route('department-budgets.index');
    @endphp

    <div class="bi-shell"
         x-data="bulkBudgetImporter({{ Js::from($departments->map(fn($d) => ['id' => $d->id, 'code' => strtoupper(trim($d->code)), 'name' => $d->name])) }})">
        <div class="bi-container">

            {{-- TOP BREADCRUMB STRIP --}}
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; font-size: 13px; font-weight: 700; color: #0B2863;">
                <a href="{{ $backUrl }}" style="display: inline-flex; align-items: center; gap: 7px; color: #0B2863; text-decoration: none; padding: 4px 10px; border-radius: 8px; background: rgba(255,255,255,0.8); border: 1px solid #B6D4F6;">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Department Budget Allocations</span>
                </a>
                <span style="color: #94A3B8;">/</span>
                <span style="color: #0052B4;">Import Budget Allocation</span>
            </div>

            {{-- 1. MASTER HEADER BANNER (Locked PDF Standard matching Page 02 Reference) --}}
            <div class="bi-banner">
                <div class="bi-banner-bg" aria-hidden="true">
                    <svg class="bi-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none">
                        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                        <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                    </svg>

                    <div class="bi-banner-secretariat">
                        <svg width="210" height="86" viewBox="0 0 240 90" fill="none">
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
                </div>

                <div class="bi-banner-left" style="flex: 1 1 300px;">
                    <div class="bi-banner-icon" aria-hidden="true">
                        <x-master-icon type="budget_import" />
                    </div>
                    <div class="bi-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="bi-title">Import Budget Allocation &ndash; Excel Import</h1>
                        <p class="bi-subtitle">Upload Excel (.xlsx / .csv) Or Paste Rows To Import Budget Heads, Original Budget, Expenditure And Released Budget.</p>
                    </div>
                </div>

                <div class="bi-banner-actions">
                    <label class="bi-banner-btn" style="margin: 0;">
                        <i class="fa-solid fa-cloud-arrow-up" style="color: #0052B4;"></i>
                        <span x-text="uploadingFile ? 'Parsing Excel...' : 'Import Excel File (.xlsx / .csv)'">Import Excel File (.xlsx / .csv)</span>
                        <input type="file" accept=".xlsx,.csv,.txt,.tsv" @change="uploadExcelFile($event)" style="display: none;">
                    </label>

                    <button type="button" @click="$refs.pasteTextarea?.focus()" class="bi-banner-btn">
                        <i class="fa-solid fa-paste" style="color: #0052B4;"></i>
                        <span>Paste Excel Data</span>
                    </button>

                    <div class="bi-banner-pill" @click.outside="if (openMenu === 'bannerYear') openMenu = ''">
                        <span class="bi-banner-pill-lbl">Financial Year</span>
                        <button type="button"
                                @click="openMenu = (openMenu === 'bannerYear' ? '' : 'bannerYear')"
                                class="bi-banner-pill-sel"
                                aria-haspopup="listbox"
                                :aria-expanded="openMenu === 'bannerYear'">
                            <span x-text="financialYear">2026-2027</span>
                        </button>
                        <div x-show="openMenu === 'bannerYear'" x-cloak class="bi-banner-menu" role="listbox">
                            <template x-for="yrOpt in ['2025-2026', '2026-2027', '2027-2028']" :key="yrOpt">
                                <button type="button"
                                        @click="financialYear = yrOpt; openMenu = ''; onHeaderFilterChange()"
                                        class="bi-banner-opt"
                                        :class="{ 'is-selected': financialYear === yrOpt }">
                                    <span x-text="yrOpt"></span>
                                    <i x-show="financialYear === yrOpt" class="fa-solid fa-check" style="font-size:11px;"></i>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="bi-banner-pill" @click.outside="if (openMenu === 'bannerQuarter') openMenu = ''">
                        <span class="bi-banner-pill-lbl">Quarter</span>
                        <button type="button"
                                @click="openMenu = (openMenu === 'bannerQuarter' ? '' : 'bannerQuarter')"
                                class="bi-banner-pill-sel"
                                aria-haspopup="listbox"
                                :aria-expanded="openMenu === 'bannerQuarter'">
                            <span x-text="quarter">1st Qtr</span>
                        </button>
                        <div x-show="openMenu === 'bannerQuarter'" x-cloak class="bi-banner-menu" role="listbox">
                            <template x-for="qOpt in ['1st Qtr', '2nd Qtr', '3rd Qtr', '4th Qtr']" :key="qOpt">
                                <button type="button"
                                        @click="quarter = qOpt; openMenu = ''; onHeaderFilterChange()"
                                        class="bi-banner-opt"
                                        :class="{ 'is-selected': quarter === qOpt }">
                                    <span x-text="qOpt"></span>
                                    <i x-show="quarter === qOpt" class="fa-solid fa-check" style="font-size:11px;"></i>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('error'))
                <div class="bi-badge-error" style="width: 100%; justify-content: space-between;">
                    <span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="border:none;background:none;font-size:17px;cursor:pointer;color:#991B1B;">&times;</button>
                </div>
            @endif
            @if($errors->any())
                <div class="bi-badge-error" style="width: 100%; flex-direction: column; align-items: flex-start; gap: 4px;">
                    @foreach($errors->all() as $err)
                        <div><i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            {{-- 2. DEPARTMENT NAME, COST CENTER, BUDGET TYPE & SELECTED BADGE STRIP --}}
            <div class="bi-toolbar-card" style="display: grid; grid-template-columns: 1.25fr 0.85fr 0.9fr 1.35fr; gap: 12px; align-items: center;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 38px; height: 38px; border-radius: 10px; background: #EFF6FF; color: #0052B4; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                        <i class="fa-solid fa-sitemap"></i>
                    </span>
                    <div style="flex: 1; min-width: 0;">
                        <label style="display: block; font-size: 11px; font-weight: 800; color: #0B2863; margin-bottom: 3px;">Department Name <span style="color:#E11D48;">*</span></label>
                        <select x-model="selectedDeptCode" @change="onDepartmentSelectionChange()" class="bi-cselect-btn" style="width: 100%; height: 36px; font-weight: 600;">
                            <option value="">All Departments (Auto from Excel)</option>
                            @foreach($departments as $deptOpt)
                                <option value="{{ strtoupper(trim($deptOpt->code)) }}">{{ $deptOpt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 38px; height: 38px; border-radius: 10px; background: #EFF6FF; color: #0052B4; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                        <i class="fa-solid fa-coins"></i>
                    </span>
                    <div style="flex: 1; min-width: 0;">
                        <label style="display: block; font-size: 11px; font-weight: 800; color: #0B2863; margin-bottom: 3px;">Cost Center <span style="color:#E11D48;">*</span></label>
                        <select x-model="selectedDeptCode" @change="onDepartmentSelectionChange()" class="bi-cselect-btn" style="width: 100%; height: 36px; font-weight: 600;">
                            <option value="">Auto-Detect from Excel</option>
                            @foreach($departments as $deptOpt)
                                <option value="{{ strtoupper(trim($deptOpt->code)) }}">{{ strtoupper(trim($deptOpt->code)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 38px; height: 38px; border-radius: 10px; background: #EFF6FF; color: #0052B4; border: 1px solid #BFDBFE; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                        <i class="fa-solid fa-calendar-check"></i>
                    </span>
                    <div style="flex: 1; min-width: 0;">
                        <label style="display: block; font-size: 11px; font-weight: 800; color: #0B2863; margin-bottom: 3px;">Budget Type</label>
                        <select x-model="budgetType" class="bi-cselect-btn" style="width: 100%; height: 36px; font-weight: 600;">
                            <option value="Regular Budget">Regular Budget</option>
                            <option value="Supplementary Budget">Supplementary Budget</option>
                            <option value="Revised Budget">Revised Budget</option>
                        </select>
                    </div>
                </div>

                <div style="padding: 8px 12px; border-radius: 10px; background: #F0FDF4; border: 1.5px solid #86EFAC; display: flex; align-items: center; gap: 9px; font-size: 11.5px;">
                    <span style="color: #16A34A; font-size: 16px; flex-shrink: 0;"><i class="fa-solid fa-circle-check"></i></span>
                    <div style="min-width: 0; color: #14532D; line-height: 1.35;">
                        <div style="font-weight: 800;">
                            Selected: <span x-text="selectedDeptCode ? (deptMap[selectedDeptCode] || selectedDeptCode) : 'Multi-Department (Excel Auto)'"></span>
                        </div>
                        <div style="font-weight: 600;">
                            Cost Center: <strong x-text="selectedDeptCode || 'AUTO'"></strong> | Year: <strong x-text="financialYear"></strong> | Quarter: <strong x-text="quarter"></strong>
                            <span x-show="selectedDeptCode" style="display:inline-flex;align-items:center;gap:3px;margin-left:4px;padding:1px 6px;border-radius:999px;background:#DCFCE7;border:1px solid #86EFAC;color:#15803D;font-size:10px;font-weight:800;">
                                <i class="fa-solid fa-lock"></i> Frozen
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. CURVED TAB SECTION 1: 1. IMPORTED EXCEL DATA (TAB-SEPARATED) --}}
            <div class="bi-section-card">
                <div class="bi-section-strip">
                    <div class="bi-tab-group">
                        <div class="bi-section-tab">
                            <span class="bi-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-paste"></i>
                            </span>
                            <span>1. Imported Excel Data (Tab-Separated)</span>
                        </div>
                        <svg class="bi-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="bi-strip-right">
                        <span x-show="uploadedFileName !== ''" style="font-size: 12.5px; font-weight: 700; color: #15803D;" x-text="'Loaded: ' + uploadedFileName"></span>
                        <button type="button" x-show="rawText.length > 0 || rows.length > 0" @click="clearData()" class="bi-clear-btn">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Clear Data</span>
                        </button>
                    </div>
                </div>

                <div class="bi-card-body">
                    <textarea x-ref="pasteTextarea"
                              x-model="rawText"
                              @input="parseExcelData()"
                              :placeholder="selectedDeptCode
                                  ? 'Locked to ' + selectedDeptCode + ': Paste strictly 8 tab-separated columns (Year, Quarter, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance) — do NOT include Cost Center or Department columns...'
                                  : 'All Departments: Paste strictly 10 tab-separated columns (Year, Quarter, Cost Center, Department Name, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance)...'"
                              class="bi-textarea"></textarea>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;" x-show="rows.length > 0 || structureError !== ''">
                        <div x-show="validRows.length > 0" class="bi-badge-success">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>
                                <span x-text="validRows.length"></span> Budget Heads Detected &amp; Parsed
                                <template x-if="ignoredTotalRows > 0">
                                    <span>(Total Row Ignored)</span>
                                </template>
                            </span>
                        </div>

                        <div x-show="invalidCount > 0" class="bi-badge-error">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span><span x-text="invalidCount"></span> row(s) have validation errors and require fixing before import.</span>
                        </div>

                        <div x-show="structureError !== ''" class="bi-badge-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span x-text="structureError"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. CURVED TAB SECTION 2: LIVE PARSED PREVIEW & MAPPING --}}
            <div class="bi-section-card">
                <div class="bi-section-strip">
                    <div class="bi-tab-group">
                        <div class="bi-section-tab">
                            <span class="bi-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-table-list"></i>
                            </span>
                            <span>2. Data Preview &amp; Mapping</span>
                        </div>
                        <svg class="bi-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="bi-strip-right" style="font-size:12.5px; font-weight:700; color:#0B2863;">
                        <span x-show="selectedDeptCode" class="bi-badge-success" style="padding: 4px 10px; font-size: 11.5px;">
                            <i class="fa-solid fa-lock"></i>
                            <span>Locked to <strong x-text="selectedDeptCode"></strong> &mdash; <span x-text="deptMap[selectedDeptCode] || selectedDeptCode"></span></span>
                        </span>
                        <span x-show="rows.length > 0">
                            Showing <span x-text="pagedRows.length"></span> of <span x-text="rows.length"></span> rows
                        </span>
                    </div>
                </div>

                <div class="bi-card-body">
                    <div class="bi-table-outer">
                        <table class="bi-table" :style="selectedDeptCode ? 'min-width: 920px;' : ''">
                            <thead>
                                <tr>
                                    <th style="white-space:nowrap;">Year</th>
                                    <th style="white-space:nowrap;">Quarter</th>
                                    <th x-show="!selectedDeptCode" style="white-space:nowrap;">Cost Center</th>
                                    <th x-show="!selectedDeptCode">Department Name</th>
                                    <th style="white-space:nowrap;">Account Head</th>
                                    <th>Head Description</th>
                                    <th>Original Budget<br>(PKR)</th>
                                    <th>Expenditure<br>(PKR)</th>
                                    <th>Released Budget<br>(PKR)</th>
                                    <th>Released Budget<br>Balance</th>
                                    <th style="white-space:nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="rows.length === 0">
                                    <tr>
                                        <td :colspan="selectedDeptCode ? 9 : 11" style="padding: 36px 16px; text-align: center; color: #64748B; font-weight: 600;">
                                            <i class="fa-solid fa-file-import" style="font-size: 24px; color: #94A3B8; display: block; margin-bottom: 8px;"></i>
                                            Paste tab-separated rows from Excel above or upload an Excel file to preview parsed budget heads here.
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="row in pagedRows" :key="row._id">
                                    <tr :class="row.error ? 'is-invalid' : ''">
                                        <td style="white-space: nowrap; font-weight: 600;">
                                            <template x-if="!row.editing"><span x-text="row.year"></span></template>
                                            <template x-if="row.editing"><input type="text" x-model="row.year" @input="validateRow(row)" style="width: 76px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-align:center;"></template>
                                        </td>
                                        <td style="white-space: nowrap; font-weight: 600;">
                                            <template x-if="!row.editing"><span x-text="row.quarter"></span></template>
                                            <template x-if="row.editing"><input type="text" x-model="row.quarter" @input="validateRow(row)" style="width: 76px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-align:center;"></template>
                                        </td>
                                        <td x-show="!selectedDeptCode" style="white-space: nowrap; font-weight: 700; color: #0B2863;">
                                            <template x-if="!row.editing">
                                                <span style="display:inline-flex; padding:3px 9px; border-radius:7px; background:#E8F1FF; color:#1D4ED8; border:1px solid #BFDBFE;" x-text="row.cost_center"></span>
                                            </template>
                                            <template x-if="row.editing"><input type="text" x-model="row.cost_center" @input="validateRow(row)" style="width: 78px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-transform: uppercase; text-align:center;"></template>
                                        </td>
                                        <td x-show="!selectedDeptCode" style="font-weight: 600; color: #0F172A;">
                                            <template x-if="!row.editing"><span x-text="row.department_name"></span></template>
                                            <template x-if="row.editing"><input type="text" x-model="row.department_name" style="width: 140px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px;"></template>
                                        </td>
                                        <td style="font-weight: 700; white-space: nowrap; color:#0B2863;">
                                            <template x-if="!row.editing"><span x-text="row.account_head"></span></template>
                                            <template x-if="row.editing"><input type="text" x-model="row.account_head" @input="validateRow(row)" style="width: 92px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-transform: uppercase; text-align:center;"></template>
                                        </td>
                                        <td>
                                            <template x-if="!row.editing">
                                                <div>
                                                    <div style="font-weight: 600; color:#0F172A;" x-text="row.head_description"></div>
                                                    <div x-show="row.error" style="font-size: 11.5px; font-weight: 700; color: #DC2626; margin-top: 2px;" x-text="row.error"></div>
                                                </div>
                                            </template>
                                            <template x-if="row.editing"><input type="text" x-model="row.head_description" @input="validateRow(row)" style="width: 170px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px;"></template>
                                        </td>
                                        <td style="font-weight: 700; white-space: nowrap;">
                                            <template x-if="!row.editing"><span x-text="formatNum(row.original_budget)"></span></template>
                                            <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.original_budget" @input="validateRow(row)" style="width: 92px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-align: right;"></template>
                                        </td>
                                        <td style="font-weight: 600; white-space: nowrap;">
                                            <template x-if="!row.editing"><span x-text="formatNum(row.expenditure)"></span></template>
                                            <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.expenditure" @input="recalcBalance(row)" style="width: 82px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-align: right;"></template>
                                        </td>
                                        <td style="font-weight: 700; white-space: nowrap; color:#0B2863;">
                                            <template x-if="!row.editing"><span x-text="formatNum(row.released_budget)"></span></template>
                                            <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.released_budget" @input="recalcBalance(row)" style="width: 92px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-align: right;"></template>
                                        </td>
                                        <td style="font-weight: 700; white-space: nowrap; color: #15803D;">
                                            <template x-if="!row.editing"><span x-text="formatNum(row.released_budget_balance)"></span></template>
                                            <template x-if="row.editing"><input type="number" step="0.01" x-model.number="row.released_budget_balance" @input="row.has_explicit_balance = true; validateRow(row)" style="width: 92px; padding: 4px 6px; border: 1.5px solid #9DC0EC; border-radius: 6px; font-size: 12px; text-align: right;"></template>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                                <button type="button" @click="row.editing = !row.editing"
                                                        class="bi-circle-btn"
                                                        :class="row.editing ? 'bi-circle-save' : 'bi-circle-edit'"
                                                        :title="row.editing ? 'Done Editing' : 'Edit Row'">
                                                    <i class="fa-solid" :class="row.editing ? 'fa-check' : 'fa-pen-to-square'"></i>
                                                </button>
                                                <button type="button" @click="removeRow(row._id)"
                                                        class="bi-circle-btn bi-circle-del"
                                                        title="Remove Row">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="bi-pag-bar" x-show="rows.length > pageSize">
                        <div>
                            <span x-show="rows.length > (currentPage * pageSize)">
                                Show <span x-text="rows.length - (currentPage * pageSize)"></span> more rows...
                            </span>
                            <span x-show="rows.length <= (currentPage * pageSize)">
                                End of parsed list (<span x-text="rows.length"></span> rows)
                            </span>
                        </div>
                        <div style="display: inline-flex; align-items: center; gap: 8px;">
                            <button type="button" @click="if(currentPage > 1) currentPage--" :disabled="currentPage <= 1" class="bi-pag-btn">
                                <i class="fa-solid fa-chevron-left" style="font-size:11px;"></i>
                            </button>
                            <span>Page <span x-text="currentPage"></span> / <span x-text="totalPages"></span></span>
                            <button type="button" @click="if(currentPage < totalPages) currentPage++" :disabled="currentPage >= totalPages" class="bi-pag-btn">
                                <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Bottom Summary & Import Action Bar --}}
                <form method="POST" action="{{ route('department-budgets.bulk-import.store') }}" @submit="prepareSubmit($event)" class="bi-footer">
                    @csrf
                    <input type="hidden" name="financial_year" :value="financialYear">
                    <input type="hidden" name="quarter" :value="quarter">
                    <input type="hidden" name="import_mode" :value="importMode">
                    <input type="hidden" name="return_to" value="{{ $backUrl }}">
                    <input type="hidden" name="rows_json" x-ref="rowsJsonInput">

                    <div class="bi-totals-row">
                        <span style="font-size: 13.5px; font-weight: 800; color: #0B2863; margin-right: 4px;">
                            Total <span x-text="validRows.length"></span> Heads
                        </span>
                        <span class="bi-total-pill">
                            Original Budget: <span style="font-weight: 800;" x-text="'PKR ' + formatNum(totalOriginal)"></span>
                        </span>
                        <span class="bi-total-pill">
                            Total Released: <span style="font-weight: 800;" x-text="'PKR ' + formatNum(totalReleased)"></span>
                        </span>
                        <span class="bi-total-pill" style="background:#DCFCE7; border-color:#86EFAC; color:#15803D;">
                            Released Budget Balance: <span style="font-weight: 800;" x-text="'PKR ' + formatNum(totalBalance)"></span>
                        </span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px;">
                        <a href="{{ $backUrl }}" class="bi-btn-cancel">
                            <i class="fa-solid fa-xmark"></i>
                            <span>Cancel</span>
                        </a>
                        <button type="submit" :disabled="validRows.length === 0 || invalidCount > 0" class="bi-btn-import">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Import &amp; Save <span x-text="validRows.length"></span> Budget Heads</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function bulkBudgetImporter(departmentsList) {
            return {
                departments: departmentsList,
                openMenu: '',
                selectedDeptCode: '',
                budgetType: 'Regular Budget',
                financialYear: '2026-2027',
                quarter: '1st Qtr',
                importMode: 'cumulative_ytd',
                rawText: '',
                uploadedFileName: '',
                uploadingFile: false,
                rows: [],
                ignoredTotalRows: 0,
                structureError: '',
                currentPage: 1,
                pageSize: 6,
                nextId: 1,

                get deptMap() {
                    const map = {};
                    this.departments.forEach(d => { map[d.code] = d.name; });
                    return map;
                },
                get deptIdMap() {
                    const map = {};
                    this.departments.forEach(d => { map[d.code] = d.id; });
                    return map;
                },
                onDepartmentSelectionChange() {
                    if (this.rawText.trim() !== '') {
                        this.parseExcelData();
                        return;
                    }
                    this.rows.forEach(r => {
                        if (this.selectedDeptCode) {
                            r.cost_center = this.selectedDeptCode;
                            r.department_name = this.deptMap[this.selectedDeptCode] || '';
                        }
                        this.validateRow(r);
                    });
                    this.flagDuplicateHeads();
                },
                onHeaderFilterChange() {
                    if (this.rawText.trim() !== '') {
                        this.parseExcelData();
                        return;
                    }
                    this.rows.forEach(r => {
                        if (!r.year) r.year = this.financialYear;
                        if (!r.quarter) r.quarter = this.quarter;
                        this.validateRow(r);
                    });
                },
                get validRows() { return this.rows.filter(r => !r.error); },
                get invalidCount() { return this.rows.filter(r => !!r.error).length; },
                get totalPages() { return Math.max(1, Math.ceil(this.rows.length / this.pageSize)); },
                get pagedRows() {
                    const start = (this.currentPage - 1) * this.pageSize;
                    return this.rows.slice(start, start + this.pageSize);
                },
                get totalOriginal() { return this.validRows.reduce((sum, r) => sum + (Number(r.original_budget) || 0), 0); },
                get totalReleased() { return this.validRows.reduce((sum, r) => sum + (Number(r.released_budget) || 0), 0); },
                get totalBalance() { return this.validRows.reduce((sum, r) => sum + (Number(r.released_budget_balance) || 0), 0); },

                clearData() {
                    this.rawText = '';
                    this.uploadedFileName = '';
                    this.rows = [];
                    this.ignoredTotalRows = 0;
                    this.structureError = '';
                    this.currentPage = 1;
                },

                async uploadExcelFile(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploadingFile = true;
                    this.structureError = '';
                    this.uploadedFileName = file.name;

                    const formData = new FormData();
                    formData.append('excel_file', file);
                    formData.append('financial_year', this.financialYear);
                    formData.append('quarter', this.quarter);
                    formData.append('schema_context', this.selectedDeptCode ? 'bulk_locked_dept' : 'bulk_all_depts');
                    if (this.selectedDeptCode && this.deptIdMap[this.selectedDeptCode]) {
                        formData.append('department_id', this.deptIdMap[this.selectedDeptCode]);
                    }

                    try {
                        const res = await fetch('{{ route("department-budgets.parse-excel") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.structureError = data.message || 'Unable to parse Excel file.';
                            this.rows = [];
                            return;
                        }

                        this.rawText = '';
                        this.rows = [];
                        this.ignoredTotalRows = Number(data.ignored_totals || 0);
                        this.currentPage = 1;

                        (data.rows || []).forEach(r => {
                            const lockedCc = this.selectedDeptCode ? this.selectedDeptCode : (r.cost_center || '').toUpperCase();
                            const lockedDeptName = this.selectedDeptCode ? (this.deptMap[this.selectedDeptCode] || '') : (r.department_name || '');
                            const row = {
                                _id: this.nextId++,
                                year: r.year || this.financialYear,
                                quarter: r.quarter || this.quarter,
                                cost_center: lockedCc,
                                department_name: lockedDeptName,
                                account_head: (r.account_head || '').toUpperCase(),
                                head_description: r.head_description || '',
                                original_budget: Number(r.original_budget) || 0,
                                expenditure: Number(r.expenditure) || 0,
                                released_budget: Number(r.released_budget) || 0,
                                released_budget_balance: Number(r.released_budget_balance) || 0,
                                has_explicit_balance: Boolean(r.has_explicit_balance),
                                _rawInvalidNum: Boolean(r._raw_invalid_num),
                                _rawColCount: Number(r._raw_col_count || 10),
                                editing: false,
                                error: '',
                            };
                            this.validateRow(row);
                            this.rows.push(row);
                        });
                        this.flagDuplicateHeads();
                    } catch (err) {
                        this.structureError = 'Error reading Excel file: ' + err.message;
                    } finally {
                        this.uploadingFile = false;
                        event.target.value = '';
                    }
                },

                parseNumber(val) {
                    if (val === undefined || val === null) return 0;
                    const cleaned = String(val).replace(/,/g, '').replace(/PKR/gi, '').trim();
                    if (cleaned === '' || cleaned === '-') return 0;
                    const num = Number(cleaned);
                    return Number.isFinite(num) ? num : NaN;
                },

                formatNum(val) {
                    const num = Number(val) || 0;
                    return num.toLocaleString('en-US', { maximumFractionDigits: 2 });
                },

                parseExcelData() {
                    this.rows = [];
                    this.ignoredTotalRows = 0;
                    this.structureError = '';
                    this.currentPage = 1;

                    const text = this.rawText.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
                    const lines = text.split('\n').filter(line => line.trim() !== '');
                    if (lines.length === 0) return;

                    const isLockedDept = Boolean(this.selectedDeptCode);
                    const expectedCols = isLockedDept ? 8 : 10;
                    const expectedSchemaDesc = isLockedDept
                        ? 'Year, Quarter, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance'
                        : 'Year, Quarter, Cost Center, Department Name, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance';

                    for (let idx = 0; idx < lines.length; idx++) {
                        const line = lines[idx];
                        const cols = line.split('\t').map(c => c.trim());

                        if (idx === 0 && (
                            /^(year|fy|s\.?no\.?|sr\.?)$/i.test(cols[0] || '') ||
                            /cost\s*cent|account\s*head|head\s*desc|original\s*budget|released/i.test(cols.join(' '))
                        )) {
                            const hdrJoined = cols.join(' ').toLowerCase();
                            if (isLockedDept && /cost\s*cent|department/.test(hdrJoined)) {
                                this.structureError = `Column mismatch: ${this.selectedDeptCode} is locked above, so Cost Center / Department columns are not allowed. Expected strictly ${expectedCols} columns (${expectedSchemaDesc}).`;
                                this.rows = [];
                                return;
                            }
                            if (cols.length !== expectedCols) {
                                this.structureError = `Header column mismatch: Expected strictly ${expectedCols} columns (${expectedSchemaDesc}), found ${cols.length} column(s).`;
                                this.rows = [];
                                return;
                            }
                            continue;
                        }

                        const joinedFirstCols = cols.slice(0, 6).join(' ').toLowerCase();
                        if (/\b(total|grand total|sub total)\b/.test(joinedFirstCols) && !/[a-zA-Z]\d{3,}/.test(cols.join(' '))) {
                            this.ignoredTotalRows++;
                            continue;
                        }

                        if (cols.length !== expectedCols) {
                            this.structureError = `Column mismatch on line ${idx + 1}: Active table requires strictly ${expectedCols} columns (${expectedSchemaDesc}), found ${cols.length} column(s). Import blocked to prevent shifted data.`;
                            this.rows = [];
                            return;
                        }

                        let yearVal = '';
                        let quarterVal = '';
                        let ccVal = '';
                        let deptNameVal = '';
                        let headCodeVal = '';
                        let headDescVal = '';
                        let origCol = 6;
                        let expCol = 7;
                        let relCol = 8;
                        let balCol = 9;

                        if (isLockedDept) {
                            // Strictly 8 columns matching locked-department table:
                            // Year | Quarter | Account Head | Head Description | Original Budget | Expenditure | Released Budget | Released Budget Balance
                            yearVal = String(cols[0] || '').replace(/^\s*FY\s+/i, '').trim();
                            quarterVal = cols[1] || '';
                            ccVal = this.selectedDeptCode;
                            deptNameVal = this.deptMap[this.selectedDeptCode] || '';
                            headCodeVal = (cols[2] || '').toUpperCase();
                            headDescVal = cols[3] || '';
                            origCol = 4; expCol = 5; relCol = 6; balCol = 7;
                        } else {
                            // Strictly 10 columns matching All-Departments table
                            yearVal = String(cols[0] || '').replace(/^\s*FY\s+/i, '').trim();
                            quarterVal = cols[1] || '';
                            ccVal = (cols[2] || '').toUpperCase();
                            deptNameVal = cols[3] || '';
                            headCodeVal = (cols[4] || '').toUpperCase();
                            headDescVal = cols[5] || '';
                        }

                        const orig = this.parseNumber(cols[origCol]);
                        const exp = this.parseNumber(cols[expCol] === '' ? '0' : cols[expCol]);
                        const rel = this.parseNumber(cols[relCol]);
                        const hasExplicitBal = cols[balCol] !== undefined && String(cols[balCol]).trim() !== '';
                        const bal = hasExplicitBal ? this.parseNumber(cols[balCol]) : (Number.isFinite(rel) && Number.isFinite(exp) ? Math.max(0, rel - exp) : NaN);

                        if (
                            !yearVal || !/\d{4}/.test(yearVal) ||
                            !quarterVal || !/^(q?[1-4]|(1st|2nd|3rd|4th)\s*(qtr|quarter)?)$/i.test(quarterVal) ||
                            !headCodeVal || !headDescVal ||
                            /^[\d,\.\s\-]+$/.test(headDescVal) ||
                            Number.isNaN(orig) || Number.isNaN(exp) || Number.isNaN(rel) || (hasExplicitBal && Number.isNaN(bal))
                        ) {
                            this.structureError = `Column format mismatch on line ${idx + 1}: Data values do not match expected columns (${expectedSchemaDesc}). Check column order and ensure no extra/missing columns exist.`;
                            this.rows = [];
                            return;
                        }

                        const row = {
                            _id: this.nextId++,
                            year: yearVal,
                            quarter: quarterVal,
                            cost_center: ccVal,
                            department_name: deptNameVal,
                            account_head: headCodeVal,
                            head_description: headDescVal,
                            original_budget: Number.isFinite(orig) ? orig : 0,
                            expenditure: Number.isFinite(exp) ? exp : 0,
                            released_budget: Number.isFinite(rel) ? rel : 0,
                            released_budget_balance: Number.isFinite(bal) ? bal : 0,
                            has_explicit_balance: hasExplicitBal,
                            _rawInvalidNum: false,
                            _rawColCount: expectedCols,
                            editing: false,
                            error: '',
                        };

                        this.validateRow(row);
                        this.rows.push(row);
                    }
                    this.flagDuplicateHeads();
                },

                flagDuplicateHeads() {
                    const seen = new Set();
                    this.rows.forEach(r => {
                        if (r.error && r.error.startsWith('Duplicate Account Head')) {
                            r.error = '';
                            this.validateRow(r);
                        }
                        if (!r.error) {
                            const y = String(r.year || '').replace(/^\s*FY\s+/i, '').trim().toUpperCase();
                            const h = String(r.account_head || '').replace(/[\s\-_]+/g, '').toUpperCase();
                            const key = `${r.cost_center}|${y}|${h}`;
                            if (seen.has(key)) {
                                r.error = `Duplicate Account Head "${r.account_head}" in uploaded rows.`;
                            } else {
                                seen.add(key);
                            }
                        }
                    });
                },

                recalcBalance(row) {
                    if (!row.has_explicit_balance) {
                        row.released_budget_balance = Math.max(0, (Number(row.released_budget) || 0) - (Number(row.expenditure) || 0));
                    }
                    this.validateRow(row);
                },

                validateRow(row) {
                    row.cost_center = (row.cost_center || '').toUpperCase().trim();
                    row.account_head = (row.account_head || '').toUpperCase().trim();

                    if (row._rawColCount !== 8 && row._rawColCount !== 10) {
                        row.error = 'Column count mismatch.';
                        return;
                    }
                    if (!row.year || !row.quarter) {
                        row.error = 'Year and Quarter are required.';
                        return;
                    }
                    if (!row.cost_center || !this.deptMap[row.cost_center]) {
                        row.error = `Cost Center "${row.cost_center || '?'}" not found in Departments.`;
                        return;
                    }
                    if (!row.department_name) {
                        row.department_name = this.deptMap[row.cost_center];
                    }
                    if (!row.account_head || !row.head_description) {
                        row.error = 'Account Head and Head Description are required.';
                        return;
                    }
                    if (row._rawInvalidNum || row.original_budget < 0 || row.expenditure < 0 || row.released_budget < 0 || row.released_budget_balance < 0) {
                        row.error = 'Invalid or negative budget amount.';
                        return;
                    }
                    row.error = '';
                },

                removeRow(id) {
                    this.rows = this.rows.filter(r => r._id !== id);
                    if (this.currentPage > this.totalPages) {
                        this.currentPage = this.totalPages;
                    }
                },

                prepareSubmit(e) {
                    if (this.validRows.length === 0 || this.invalidCount > 0) {
                        e.preventDefault();
                        return;
                    }
                    const payload = this.validRows.map(r => ({
                        year: r.year,
                        quarter: r.quarter,
                        cost_center: r.cost_center,
                        department_name: r.department_name,
                        account_head: r.account_head,
                        head_description: r.head_description,
                        original_budget: r.original_budget,
                        expenditure: r.expenditure,
                        released_budget: r.released_budget,
                        released_budget_balance: r.released_budget_balance,
                        has_explicit_balance: Boolean(r.has_explicit_balance),
                    }));
                    this.$refs.rowsJsonInput.value = JSON.stringify(payload);
                }
            };
        }
    </script>
</x-app-layout>
