<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bulk Print Studio ({{ count($companyGroups ?? []) }} Companies)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600;700&family=Carlito:wght@400;700&family=Inter:wght@400;500;600;700;800;900&family=Lora:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;600;700&family=Poppins:wght@300;400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />
    <style id="bulk-page-style">
        @page { size: A4 portrait; margin: 6mm 8mm; }
        @page bulkPortrait { size: A4 portrait; margin: 6mm 8mm; }
        @page bulkLandscape { size: A4 landscape; margin: 6mm 8mm; }
    </style>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 55%, #dcebfa 100%);
            color: #0b2863;
            min-height: 100vh;
            padding: 14px;
        }

        /* Lock PDF Top Studio Header — Matches Individual Print Studio */
        .studio-topbar {
            max-width: 1460px;
            margin: 0 auto 14px;
            border-radius: 14px;
            border: 2px solid #ffffff;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 14px rgba(0, 65, 130, 0.18);
            padding: 12px 20px;
            color: #ffffff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .studio-workspace {
            max-width: 1460px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            align-items: start;
        }

        @media screen and (min-width: 1080px) {
            html, body {
                height: 100vh;
                overflow: hidden;
            }
            body {
                display: flex;
                flex-direction: column;
                padding: 12px 14px;
            }
            .studio-topbar {
                width: 100%;
                flex-shrink: 0;
                margin-bottom: 12px;
            }
            .studio-workspace {
                grid-template-columns: 292px minmax(0, 1fr) 270px;
                gap: 16px;
                flex: 1 1 0;
                min-height: 0;
                width: 100%;
                align-items: stretch;
                overflow: hidden;
            }
            .studio-sidebar-col {
                height: 100%;
                overflow-y: auto;
                min-height: 0;
                scrollbar-width: thin;
                scrollbar-color: rgba(21, 101, 192, 0.35) transparent;
            }
            .studio-left-col {
                padding-right: 4px;
            }
            .studio-right-col {
                padding-left: 2px;
                padding-right: 2px;
            }
            .studio-preview-shell {
                height: 100%;
            }
            .studio-preview-scroll {
                flex: 1 1 0;
                min-height: 0;
                overflow-y: auto;
            }
        }

        .space-y-3 { display: flex; flex-direction: column; gap: 14px; }
        .space-y-2\.5 { display: flex; flex-direction: column; gap: 11px; }
        .space-y-1\.5 { display: flex; flex-direction: column; gap: 7px; }
        .mr-1\.5 { margin-right: 6px; }
        .mr-1 { margin-right: 4px; }

        .studio-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            flex-shrink: 0;
        }

        .studio-card-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #ffffff;
            padding: 10px 14px;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .studio-card-body {
            padding: 12px 13px;
            font-size: 12px;
        }

        .studio-select {
            width: 100%;
            min-height: 36px;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1.5px solid #9DC0EC;
            background: #ffffff;
            color: #0F172A;
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.45;
            cursor: pointer;
            outline: none;
        }

        .studio-select:focus {
            border-color: #0866D9;
            box-shadow: 0 0 0 2.5px rgba(8, 102, 217, 0.14);
        }

        .studio-doc-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 9px;
            border: 1.5px solid #CBD5E1;
            background: #ffffff;
            color: #0F172A;
            transition: all 0.15s ease;
        }

        .studio-doc-row:hover {
            border-color: #60A5FA;
            background: #F8FBFF;
        }

        .studio-doc-row.active {
            border-color: #1565C0;
            background: #EFF6FF;
        }

        .studio-doc-chk {
            width: 15px;
            height: 15px;
            accent-color: #0866D9;
            cursor: pointer;
            flex-shrink: 0;
            margin: 0;
        }

        .studio-doc-preview-trigger {
            flex: 1;
            min-width: 0;
            background: transparent;
            border: none;
            padding: 0;
            color: #0F172A;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            text-align: left;
        }

        .studio-doc-btn {
            width: 100%;
            text-align: left;
            padding: 8px 11px;
            border-radius: 9px;
            border: 1.5px solid #CBD5E1;
            background: #ffffff;
            color: #0F172A;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: all 0.15s ease;
        }

        .studio-doc-btn:hover {
            border-color: #60A5FA;
            background: #F8FBFF;
        }

        .studio-doc-btn.active {
            border-color: #1565C0;
            background: #EFF6FF;
            color: #0B2863;
            font-weight: 800;
        }

        .studio-mode-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            background: #F1F5F9;
            padding: 4px;
            border-radius: 9px;
            border: 1px solid #CBD5E1;
        }

        .studio-mode-pill {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            padding: 6px 4px;
            border-radius: 6px;
            cursor: pointer;
        }

        .studio-mode-pill.active {
            background: #0866D9;
            color: #ffffff;
        }

        .studio-spacing-box {
            border-radius: 9px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            padding: 9px 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .studio-spacing-box.is-stamp-locked {
            opacity: 0.62;
        }

        .bp-bill-tab-row {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .bp-bill-pill {
            padding: 5px 9px;
            border-radius: 7px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            color: #334155;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            flex: 1 1 auto;
            text-align: center;
        }

        .bp-bill-pill.active {
            border-color: #0866D9;
            background: #0866D9;
            color: #FFFFFF;
        }

        /* Quotation Panel Helpers — Match Individual Print Studio */
        .q-markup-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
            padding: 8px 10px;
            border-radius: 9px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            overflow: hidden;
        }

        .q-markup-label {
            font-size: 11.5px;
            font-weight: 800;
            color: #0B2863;
            white-space: nowrap;
        }

        .q-markup-box {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            border: 1.5px solid #9DC0EC;
            border-radius: 7px;
            background: #FFFFFF;
            padding: 2px 7px;
            width: 82px;
            flex-shrink: 0;
        }

        .q-markup-box input {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            font-size: 12px;
            font-weight: 800;
            color: #0F172A;
            text-align: right;
            background: transparent;
        }

        .q-markup-box span {
            font-size: 11.5px;
            font-weight: 800;
            color: #1E40AF;
            flex-shrink: 0;
        }

        .q-switch-row {
            margin-top: 9px;
            padding: 9px 11px;
            border-radius: 9px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            color: #0F172A;
            cursor: pointer;
        }

        .q-switch-track {
            position: relative;
            width: 36px;
            height: 20px;
            border-radius: 9999px;
            background: #CBD5E1;
            transition: background 0.16s ease;
            flex-shrink: 0;
        }

        .q-switch-track::after {
            content: '';
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #FFFFFF;
            top: 3px;
            left: 3px;
            transition: transform 0.16s ease;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        #bp_include_quote_toggle:checked + .q-switch-track {
            background: #0866D9;
        }

        #bp_include_quote_toggle:checked + .q-switch-track::after {
            transform: translateX(16px);
        }

        .q-preview-btn {
            width: 100%;
            margin-top: 9px;
            padding: 9px 12px;
            border-radius: 9px;
            border: 1.5px solid #93C5FD;
            background: linear-gradient(180deg, #EFF6FF 0%, #DBEAFE 100%);
            color: #0B2863;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.15s ease;
        }

        .q-preview-btn:hover {
            background: linear-gradient(180deg, #DBEAFE 0%, #BFDBFE 100%);
            border-color: #0866D9;
        }

        .bp-queue-summary-item {
            width: 100%;
            padding: 8px 10px;
            border-radius: 9px;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            text-align: left;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        .bp-queue-summary-item:hover {
            border-color: #60A5FA;
            background: #EFF6FF;
        }

        .bp-queue-summary-item.active {
            border-color: #0866D9;
            background: #EFF6FF;
        }

        /* Center Live Preview Frame */
        .studio-preview-shell {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.10);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        @media screen and (min-width: 1080px) {
            /* Height handled in main desktop rule */
        }

        .studio-preview-meta {
            background: #F5F8FE;
            border-bottom: 1.5px solid #BFDBFE;
            padding: 8px 14px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            color: #0B2863;
            flex-shrink: 0;
        }

        .studio-preview-scroll {
            padding: 16px;
            background: #E2E8F0;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(21, 101, 192, 0.35) rgba(226, 232, 240, 0.6);
        }

        .studio-pages-stack {
            display: flex;
            flex-direction: column;
            gap: 22px;
            align-items: center;
        }

        .bp-sheet-stage {
            width: 100%;
        }

        .bp-sheet-caption {
            max-width: 820px;
            margin: 0 auto 8px;
            padding: 6px 12px;
            border-radius: 9px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 800;
            color: #0B2863;
        }

        .bp-sheet-caption.is-landscape-cap {
            max-width: 1080px;
        }

        .invoice-page-break {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
            min-height: 1080px;
        }

        .invoice-page-break.is-landscape {
            max-width: 1080px;
        }

        .invoice-page-break.body-only-mode {
            min-height: auto;
        }

        .invoice-page-break.is-white-paper {
            max-width: 1080px;
        }

        .invoice-page-break.is-white-paper thead.lh-official-header,
        .invoice-page-break.is-white-paper tfoot.lh-official-footer {
            display: none !important;
        }

        @include('bills.partials.invoice_templates_css')
        @include('bills.partials.company_original_templates_css')

        .invoice-page-break.body-only-mode {
            min-height: auto;
            padding-top: var(--studio-top-m, 170px) !important;
            padding-bottom: var(--studio-bot-m, 98px) !important;
            padding-left: var(--studio-side-m, 45px) !important;
            padding-right: var(--studio-side-m, 45px) !important;
        }

        .invoice-page-break.is-white-paper,
        .invoice-page-break.body-only-mode.is-white-paper {
            padding: 18px 22px !important;
            min-height: auto;
        }

        .invoice-page-break.body-only-mode .lh-plate-img,
        .invoice-page-break.body-only-mode .inv-letterhead-banner,
        .invoice-page-break.body-only-mode .inv-letterhead-footer {
            display: none !important;
        }

        .invoice-page-break .lh-official-header .lh-plate-img {
            width: 100%;
            height: auto;
            max-height: var(--studio-header-h, none);
            object-fit: contain;
        }

        .invoice-page-break .lh-official-footer .lh-plate-img {
            width: 100%;
            height: auto;
            max-height: var(--studio-footer-h, none);
            object-fit: contain;
        }

        .bp-empty-state {
            max-width: 620px;
            margin: 42px auto;
            background: #FFFFFF;
            border: 2px dashed #93C5FD;
            border-radius: 14px;
            padding: 34px 22px;
            text-align: center;
            font-size: 13px;
            font-weight: 800;
            color: #1E3A8A;
        }

        #bulk-print-output-area {
            display: none;
        }

        @media print {
            html, body { height: auto !important; overflow: visible !important; display: block !important; background: #ffffff !important; padding: 0 !important; margin: 0 !important; }
            .no-print, .studio-workspace { display: none !important; }
            #bulk-print-output-area { display: block !important; }
            #bulk-print-output-area .invoice-page-break {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                height: auto !important;
                overflow: visible !important;
                margin: 0 !important;
            }
            #bulk-print-output-area .invoice-page-break:not(.is-landscape) {
                page: bulkPortrait;
            }
            #bulk-print-output-area .invoice-page-break.is-landscape {
                page: bulkLandscape;
            }
            #bulk-print-output-area > .invoice-page-break + .invoice-page-break {
                page-break-before: always;
                break-before: page;
            }
        }
    </style>
</head>
<body>
    @include('partials.svg_3d_defs')

    @php
        $totalBillsSelected = collect($companyGroups ?? [])->sum(fn ($g) => count($g['bills']));
    @endphp

    <!-- Top Fixed Studio Bar — Matches Individual Print Studio -->
    <div class="studio-topbar no-print">
        <div>
            <div style="font-size:11px;font-weight:700;color:#DCEEFF;margin-bottom:3px;display:flex;align-items:center;gap:6px;">
                <a href="{{ route('dashboard') }}" style="color:#FFFFFF;text-decoration:none;"><i class="fa-solid fa-house mr-1"></i>Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.daily-report') }}" style="color:#FFFFFF;text-decoration:none;">Billing</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.ready-to-print') }}" style="color:#FFFFFF;text-decoration:none;">Ready-to-Print Queue</a>
                <span>&rsaquo;</span>
                <span>Bulk Print Studio</span>
            </div>
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                <span style="width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;" aria-hidden="true">
                    <x-master-icon type="invoice_studio" size="42" />
                </span>
                <h1 style="font-size:19px;font-weight:800;margin:0;">
                    Bulk Print Studio &mdash; {{ count($companyGroups ?? []) }} {{ count($companyGroups ?? []) === 1 ? 'Company' : 'Companies' }} &bull; {{ $totalBillsSelected }} {{ $totalBillsSelected === 1 ? 'Bill' : 'Bills' }}
                </h1>
                <span id="bulk_total_sheets_badge" style="padding:3px 10px;border-radius:999px;background:rgba(255,255,255,0.22);border:1px solid rgba(255,255,255,0.55);font-size:11px;font-weight:800;">
                    {{ count($orderedSheets ?? []) }} Sheets Ready
                </span>
            </div>
        </div>

        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
            <a href="{{ route('bills.ready-to-print') }}"
               style="padding:8px 13px;border-radius:9px;background:rgba(15,47,107,0.55);border:1.5px solid rgba(255,255,255,0.85);color:#FFFFFF;font-size:12px;font-weight:700;text-decoration:none;">
                &larr; Queue
            </a>
            <button type="button"
                    id="btn_bulk_print_all"
                    onclick="confirmAndPrintBulk(false)"
                    style="padding:8px 16px;border-radius:9px;background:#FF9800;border:1.5px solid #FFFFFF;color:#FFFFFF;font-size:12.5px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-print"></i>
                <span>Print All &amp; Mark Printed</span>
            </button>
            <button type="button"
                    id="btn_bulk_download_pdf"
                    onclick="confirmAndPrintBulk(true)"
                    style="padding:8px 16px;border-radius:9px;background:#FFFFFF;border:1.5px solid #FFFFFF;color:#0B2863;font-size:12.5px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-download"></i>
                <span>Download PDF</span>
            </button>
        </div>
    </div>

    <!-- 3-Column Print Studio Workspace (Sticky Left & Right Panels + Scrollable Center Preview) -->
    <div class="studio-workspace">
        <!-- LEFT SIDEBAR: COMPANY SWITCHER + DOCUMENT TYPE + PRINT SETTINGS + SPACING -->
        <div class="no-print space-y-3 studio-sidebar-col studio-left-col">
            <!-- 1. ACTIVE COMPANY SELECTOR -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span style="white-space:nowrap;"><i class="fa-solid fa-building mr-1.5"></i>Company Controls</span>
                    <span id="bp_company_index_badge" style="background:rgba(255,255,255,0.2);padding:2px 8px;border-radius:999px;font-size:10px;font-weight:800;white-space:nowrap;flex-shrink:0;">
                        Co. 1 of {{ count($companyGroups ?? []) }}
                    </span>
                </div>
                <div class="studio-card-body space-y-2.5">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:800;color:#334155;margin-bottom:4px;" for="bp_company_selector">Selected Company</label>
                        <select id="bp_company_selector" class="studio-select" onchange="selectActiveCompany(this.value)">
                            @foreach(($companyGroups ?? []) as $group)
                                <option value="{{ $group['company_id'] }}">
                                    Company {{ $group['company_index'] }} &mdash; {{ $group['company_name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div id="bp_active_bills_bar" style="display:none;">
                        <label style="display:block;font-size:10.5px;font-weight:800;color:#334155;margin-bottom:4px;">Selected Bill in Company</label>
                        <div class="bp-bill-tab-row" id="bp_bill_tabs"></div>
                    </div>
                </div>
            </div>

            <!-- 2. DOCUMENT TYPE (Active Company / Bill Checkboxes) -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-file-lines mr-1.5"></i>Document Type</span>
                    <span id="bp_doc_count_badge" style="background:rgba(255,255,255,0.2);padding:2px 8px;border-radius:999px;font-size:10px;font-weight:800;">
                        0/0 Selected
                    </span>
                </div>
                <div class="studio-card-body space-y-1.5" id="bp_doc_checkbox_list"></div>
            </div>

            <!-- 3. PRINT SETTINGS (Per-Company: Body Only / Letterhead, Stamp, Signature Spacing, Row Scale) -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-gear mr-1.5"></i>Print Settings</span>
                    <span id="bp_settings_co_tag" style="font-size:9.5px;font-weight:800;opacity:0.9;max-width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></span>
                </div>
                <div class="studio-card-body space-y-2.5">
                    <div>
                        <label style="display:block;font-size:11px;font-weight:800;color:#334155;margin-bottom:5px;">Letterhead Mode</label>
                        <div class="studio-mode-grid">
                            <button type="button" id="bp_mode_btn_body_only" onclick="setActiveCompanyPrintMode('body_only')" class="studio-mode-pill active">
                                Body Only
                            </button>
                            <button type="button" id="bp_mode_btn_letterhead" onclick="setActiveCompanyPrintMode('letterhead')" class="studio-mode-pill">
                                With Letterhead
                            </button>
                        </div>
                    </div>

                    <label id="bp_stamp_label_row" for="bp_stamp_checkbox"
                           style="display:flex;align-items:center;justify-content:space-between;gap:9px;padding:9px 11px;border-radius:9px;border:1.5px solid #CBD5E1;background:#F8FAFC;cursor:pointer;font-size:12px;font-weight:800;color:#0F172A;">
                        <span style="display:inline-flex;align-items:center;gap:8px;">
                            <input type="checkbox" id="bp_stamp_checkbox" onchange="setActiveCompanyStamp(this.checked)"
                                   style="width:15px;height:15px;accent-color:#0866D9;margin:0;flex-shrink:0;">
                            <span>Add Stamp &amp; Signature</span>
                        </span>
                        <span id="bp_stamp_avail_badge" style="font-size:9.5px;font-weight:700;color:#64748B;"></span>
                    </label>

                    <!-- Per-Company Signature Line Spacing (Top & Bottom Margin — Active when Stamp is OFF) -->
                    <div id="bp_sig_spacing_box" class="studio-spacing-box">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                            <span style="font-size:11px;font-weight:800;color:#0B2863;"><i class="fa-solid fa-pen-nib mr-1 text-blue-600"></i>Signature Line Spacing</span>
                            <span id="bp_sig_lock_note" style="font-size:9.5px;font-weight:700;color:#64748B;">Optional</span>
                        </div>
                        <div>
                            <div style="display:flex;justify-content:space-between;font-size:10.5px;font-weight:700;margin-bottom:2px;">
                                <span>Top Margin</span>
                                <span id="bp_val_sig_top_m" style="color:#0866D9;">Default (0px)</span>
                            </div>
                            <input type="range" id="bp_sl_sig_top_m" min="0" max="180" step="2" value="0"
                                   oninput="onActiveCompanySpacingChange()" style="width:100%;accent-color:#0866D9;">
                        </div>
                        <div>
                            <div style="display:flex;justify-content:space-between;font-size:10.5px;font-weight:700;margin-bottom:2px;">
                                <span>Bottom Margin</span>
                                <span id="bp_val_sig_bot_m" style="color:#0866D9;">Default (0px)</span>
                            </div>
                            <input type="range" id="bp_sl_sig_bot_m" min="0" max="150" step="2" value="0"
                                   oninput="onActiveCompanySpacingChange()" style="width:100%;accent-color:#0866D9;">
                        </div>
                    </div>

                    <!-- Per-Company Table Row Vertical Spacing / Scale -->
                    <div class="studio-spacing-box">
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:11px;font-weight:800;color:#0B2863;">
                            <span><i class="fa-solid fa-arrows-up-down mr-1 text-blue-600"></i>Table Row Spacing / Scale</span>
                            <span id="bp_val_row_scale" style="color:#0866D9;">Default (1.00x)</span>
                        </div>
                        <input type="range" id="bp_sl_row_scale" min="60" max="280" step="5" value="100"
                               oninput="onActiveCompanySpacingChange()" style="width:100%;accent-color:#0866D9;">
                    </div>
                </div>
            </div>

            <!-- 4. DIMENSIONS & MARGINS (Per-Company) -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-ruler-combined mr-1.5"></i>Dimensions &amp; Margins</span>
                </div>
                <div class="studio-card-body space-y-2.5">
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:2px;">
                            <span>Top Margin (Body)</span><span id="bp_val_top_m" style="color:#0866D9;">170px</span>
                        </div>
                        <input type="range" id="bp_sl_top_m" min="0" max="300" value="170" oninput="onActiveCompanyMarginChange()" style="width:100%;accent-color:#0866D9;">
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:2px;">
                            <span>Bottom Margin</span><span id="bp_val_bot_m" style="color:#0866D9;">98px</span>
                        </div>
                        <input type="range" id="bp_sl_bot_m" min="0" max="250" value="98" oninput="onActiveCompanyMarginChange()" style="width:100%;accent-color:#0866D9;">
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:2px;">
                            <span>Left &amp; Right Margin</span><span id="bp_val_side_m" style="color:#0866D9;">45px</span>
                        </div>
                        <input type="range" id="bp_sl_side_m" min="0" max="120" value="45" oninput="onActiveCompanyMarginChange()" style="width:100%;accent-color:#0866D9;">
                    </div>
                    <div style="display:flex;gap:8px;padding-top:4px;">
                        <button type="button" onclick="resetActiveCompanyControls()" style="flex:1;padding:7px 8px;border-radius:8px;border:1.5px solid #CBD5E1;background:#F8FAFC;font-size:11.5px;font-weight:700;cursor:pointer;color:#0F172A;">
                            Reset Company
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- CENTER SCROLLABLE COMBINED PREVIEW PANEL -->
        <div class="studio-preview-shell">
            <div class="studio-preview-meta no-print">
                <span id="bp_preview_banner">
                    Combined Bulk Preview &mdash; <strong style="color:#0866D9;">{{ count($orderedSheets ?? []) }} Sheets</strong>
                </span>
                <span style="display:inline-flex;align-items:center;gap:8px;">
                    <span id="bp_preview_active_co_pill" style="padding:2px 9px;border-radius:9999px;background:#EFF6FF;border:1px solid #93C5FD;color:#0B2863;font-size:11px;font-weight:800;"></span>
                </span>
            </div>
            <div class="studio-preview-scroll" id="studio_preview_scroll">
                <div class="studio-pages-stack" id="bulk-preview-stage"></div>
            </div>
        </div>

        <!-- RIGHT SIDEBAR: QUOTATION CONTROLS + COMPANY QUEUE OVERVIEW -->
        <div class="no-print space-y-3 studio-sidebar-col studio-right-col">
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-file-invoice mr-1.5"></i>Quotation</span>
                    <i class="fa-solid fa-gear" style="opacity:0.85;"></i>
                </div>
                <div class="studio-card-body">
                    <div class="space-y-1.5" id="bp_right_company_list" style="max-height:240px;overflow-y:auto;padding-right:2px;"></div>

                    <div class="q-markup-wrap" title="Quotation Rate Markup (%) for active company's selected bill">
                        <label for="bp_quote_markup_input" class="q-markup-label">Quotation Markup (%):</label>
                        <div class="q-markup-box">
                            <input type="number"
                                   id="bp_quote_markup_input"
                                   step="0.01"
                                   min="0"
                                   max="500"
                                   value="0.00"
                                   oninput="onRightQuotationMarkupInput(this.value)">
                            <span>%</span>
                        </div>
                    </div>

                    <label class="q-switch-row" for="bp_include_quote_toggle">
                        <span>Include Quotation with Print</span>
                        <input type="checkbox" id="bp_include_quote_toggle" checked style="display:none;" onchange="onRightQuotationToggle(this.checked)">
                        <span class="q-switch-track"></span>
                    </label>

                    <button type="button" id="bp_btn_jump_quote" onclick="jumpToActiveQuotation()" class="q-preview-btn">
                        <i class="fa-solid fa-eye"></i>
                        <span>Preview Quotation</span>
                    </button>
                </div>
            </div>

            <!-- Per-Company Status Overview -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-layer-group mr-1.5"></i>Queue Overview</span>
                </div>
                <div class="studio-card-body space-y-1.5" id="bp_queue_summary_list"></div>
            </div>
        </div>
    </div>

    <!-- Dedicated Hidden Print Output Container -->
    <div id="bulk-print-output-area"></div>

    @php
        $bulkGroupsJs = collect($companyGroups ?? [])->map(function ($g) {
            return [
                'company_index' => $g['company_index'],
                'company_id' => $g['company_id'],
                'company_name' => $g['company_name'],
                'has_stamp' => $g['has_stamp'],
                'print_mode' => $g['default_print_mode'],
                'stamp' => $g['default_stamp'],
                'margins' => $g['margins'],
                'default_margins' => $g['margins'],
                'spacing' => $g['spacing'] ?? ['sig_top' => 0, 'sig_bot' => 0, 'row_scale' => 100],
                'default_spacing' => $g['spacing'] ?? ['sig_top' => 0, 'sig_bot' => 0, 'row_scale' => 100],
                'bills' => collect($g['bills'])->map(function ($b) {
                    return [
                        'bill_id' => $b['bill_id'],
                        'bill_number' => $b['bill_number'],
                        'subject' => $b['subject'],
                        'tax_label' => $b['tax_label'],
                        'is_printed' => $b['is_printed'],
                        'available_docs' => $b['available_docs'],
                        'available_order' => array_column($b['available_docs'], 'key'),
                        'selected_docs' => $b['selected_docs'],
                        'include_quotation' => $b['include_quotation'],
                        'markup' => $b['markup'],
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        $orderedBillIdsJs = collect($companyGroups ?? [])
            ->flatMap(fn ($g) => collect($g['bills'])->pluck('bill_id'))
            ->values()
            ->all();
    @endphp

    <script>
        const bulkCatalog = @json($billCatalog ?? []);
        const bulkGroups = @json($bulkGroupsJs);
        const orderedBillIds = @json($orderedBillIdsJs);
        const renderEndpoint = @json(route('bills.bulk-print.render'));
        let activeCompanyId = bulkGroups.length ? Number(bulkGroups[0].company_id) : 0;
        let activeBillByCompany = {};
        bulkGroups.forEach(g => {
            activeBillByCompany[g.company_id] = g.bills.length ? Number(g.bills[0].bill_id) : 0;
        });

        let markupTimers = {};
        const docIconMap = {
            bill: 'fa-solid fa-file-lines text-blue-600',
            fuel_bill: 'fa-solid fa-gas-pump text-blue-600',
            sales_tax_invoice: 'fa-solid fa-receipt text-emerald-600',
            sindh_sales_tax_invoice: 'fa-solid fa-file-invoice-dollar text-emerald-600',
            delivery_challan: 'fa-solid fa-truck text-amber-600',
            work_completion: 'fa-solid fa-certificate text-indigo-600',
            comparative_statement: 'fa-solid fa-scale-balanced text-indigo-600',
        };

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function findCompanyState(companyId) {
            return bulkGroups.find(g => Number(g.company_id) === Number(companyId)) || bulkGroups[0] || null;
        }

        function findActiveBillState(companyState) {
            if (!companyState || !companyState.bills.length) return null;
            const bid = Number(activeBillByCompany[companyState.company_id] || companyState.bills[0].bill_id);
            return companyState.bills.find(b => Number(b.bill_id) === bid) || companyState.bills[0];
        }

        function selectActiveCompany(companyId, scrollToCompany = true) {
            const g = findCompanyState(companyId);
            if (!g) return;
            activeCompanyId = Number(g.company_id);
            const sel = document.getElementById('bp_company_selector');
            if (sel) sel.value = String(activeCompanyId);
            renderSideControls();
            if (scrollToCompany) {
                const target = document.querySelector(`#bulk-preview-stage .bp-sheet-stage[data-company-id="${activeCompanyId}"]`);
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function selectActiveBill(billId) {
            const g = findCompanyState(activeCompanyId);
            if (!g) return;
            activeBillByCompany[g.company_id] = Number(billId);
            renderSideControls();
            const target = document.querySelector(`#bulk-preview-stage .bp-sheet-stage[data-bill-id="${billId}"]`);
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function renderSideControls() {
            const g = findCompanyState(activeCompanyId);
            if (!g) return;
            const activeBill = findActiveBillState(g);

            // Company index badge + settings company pill
            const cIdxBadge = document.getElementById('bp_company_index_badge');
            if (cIdxBadge) cIdxBadge.textContent = `Co. ${g.company_index} of ${bulkGroups.length}`;
            const coTag = document.getElementById('bp_settings_co_tag');
            if (coTag) coTag.textContent = g.company_name;
            const activePill = document.getElementById('bp_preview_active_co_pill');
            if (activePill) activePill.textContent = `Editing: ${g.company_name}`;

            // Multi-bill tabs if company has >1 bill in bulk queue
            const billBar = document.getElementById('bp_active_bills_bar');
            const billTabs = document.getElementById('bp_bill_tabs');
            if (billBar && billTabs) {
                if (g.bills.length > 1 && activeBill) {
                    billBar.style.display = 'block';
                    billTabs.innerHTML = g.bills.map(b => `
                        <button type="button"
                                onclick="selectActiveBill(${b.bill_id})"
                                class="bp-bill-pill ${Number(b.bill_id) === Number(activeBill.bill_id) ? 'active' : ''}">
                            Bill #${escapeHtml(b.bill_number)}
                        </button>
                    `).join('');
                } else {
                    billBar.style.display = 'none';
                    billTabs.innerHTML = '';
                }
            }

            // Document Type Checkboxes for active bill
            const docList = document.getElementById('bp_doc_checkbox_list');
            const docBadge = document.getElementById('bp_doc_count_badge');
            if (docList && activeBill) {
                const availCount = activeBill.available_docs.length;
                const selCount = activeBill.selected_docs.length;
                if (docBadge) docBadge.textContent = `${selCount}/${availCount} Selected`;

                docList.innerHTML = activeBill.available_docs.map(docOpt => {
                    const checked = activeBill.selected_docs.includes(docOpt.key);
                    const iconCls = docIconMap[docOpt.key] || 'fa-solid fa-file-lines text-blue-600';
                    return `
                        <div class="studio-doc-row ${checked ? 'active' : ''}">
                            <input type="checkbox"
                                   class="studio-doc-chk"
                                   ${checked ? 'checked' : ''}
                                   onchange="onActiveBillDocChange('${escapeHtml(docOpt.key)}', this.checked)"
                                   title="Include ${escapeHtml(docOpt.label)}">
                            <button type="button"
                                    onclick="jumpToSheet(${activeBill.bill_id}, '${escapeHtml(docOpt.key)}')"
                                    class="studio-doc-preview-trigger">
                                <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <i class="${iconCls} mr-1.5"></i>${escapeHtml(docOpt.label)}
                                </span>
                                <span style="font-size:9.5px;font-weight:800;color:#64748B;">#${escapeHtml(activeBill.bill_number)}</span>
                            </button>
                        </div>
                    `;
                }).join('');
            }

            // Print Mode & Stamp for active company
            const isBody = g.print_mode !== 'letterhead';
            document.getElementById('bp_mode_btn_body_only')?.classList.toggle('active', isBody);
            document.getElementById('bp_mode_btn_letterhead')?.classList.toggle('active', !isBody);

            const stampChk = document.getElementById('bp_stamp_checkbox');
            const stampLabelRow = document.getElementById('bp_stamp_label_row');
            const stampAvailBadge = document.getElementById('bp_stamp_avail_badge');
            if (stampChk && stampLabelRow) {
                stampChk.disabled = !g.has_stamp;
                stampChk.checked = Boolean(g.has_stamp && g.stamp);
                stampLabelRow.style.opacity = g.has_stamp ? '1' : '0.6';
                stampLabelRow.style.cursor = g.has_stamp ? 'pointer' : 'not-allowed';
                if (stampAvailBadge) stampAvailBadge.textContent = g.has_stamp ? (g.stamp ? 'ON' : 'OFF') : 'Not Set';
            }

            // Signature Line Spacing & Table Row Spacing controls for active company
            const sp = g.spacing || { sig_top: 0, sig_bot: 0, row_scale: 100 };
            const stampActive = Boolean(g.has_stamp && g.stamp);
            const sigBox = document.getElementById('bp_sig_spacing_box');
            const sigNote = document.getElementById('bp_sig_lock_note');
            const slSigTop = document.getElementById('bp_sl_sig_top_m');
            const slSigBot = document.getElementById('bp_sl_sig_bot_m');
            const slRow = document.getElementById('bp_sl_row_scale');

            if (sigBox) sigBox.classList.toggle('is-stamp-locked', stampActive);
            if (sigNote) {
                sigNote.textContent = stampActive ? 'Stamp Mode' : 'Optional';
                sigNote.style.color = stampActive ? '#D97706' : '#64748B';
            }
            if (slSigTop) {
                slSigTop.value = sp.sig_top;
                slSigTop.disabled = stampActive;
            }
            if (slSigBot) {
                slSigBot.value = sp.sig_bot;
                slSigBot.disabled = stampActive;
            }
            if (slRow) slRow.value = sp.row_scale;

            document.getElementById('bp_val_sig_top_m').textContent = Number(sp.sig_top) === 0 ? 'Default (0px)' : `+${sp.sig_top}px`;
            document.getElementById('bp_val_sig_bot_m').textContent = Number(sp.sig_bot) === 0 ? 'Default (0px)' : `+${sp.sig_bot}px`;
            document.getElementById('bp_val_row_scale').textContent = Number(sp.row_scale) === 100 ? 'Default (1.00x)' : `${(Number(sp.row_scale) / 100).toFixed(2)}x`;

            // Margins for active company
            const mg = g.margins || { top: 170, bottom: 98, side: 45 };
            document.getElementById('bp_sl_top_m').value = mg.top;
            document.getElementById('bp_sl_bot_m').value = mg.bottom;
            document.getElementById('bp_sl_side_m').value = mg.side;
            document.getElementById('bp_val_top_m').textContent = `${mg.top}px`;
            document.getElementById('bp_val_bot_m').textContent = `${mg.bottom}px`;
            document.getElementById('bp_val_side_m').textContent = `${mg.side}px`;

            // Right Sidebar Quotation Company/Bill list + controls
            const rightList = document.getElementById('bp_right_company_list');
            if (rightList) {
                rightList.innerHTML = bulkGroups.map(cg => {
                    const isAct = Number(cg.company_id) === Number(g.company_id);
                    const bSummary = cg.bills.map(b => `#${b.bill_number}`).join(', ');
                    return `
                        <button type="button" onclick="selectActiveCompany(${cg.company_id})" class="studio-doc-btn ${isAct ? 'active' : ''}">
                            <span style="display:flex;align-items:center;gap:7px;min-width:0;">
                                <span style="width:9px;height:9px;border-radius:50%;background:${isAct ? '#16A34A' : '#CBD5E1'};flex-shrink:0;"></span>
                                <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${escapeHtml(cg.company_name)} (${escapeHtml(bSummary)})</span>
                            </span>
                        </button>
                    `;
                }).join('');
            }

            if (activeBill) {
                const mkEl = document.getElementById('bp_quote_markup_input');
                if (mkEl && document.activeElement !== mkEl) {
                    mkEl.value = Number(activeBill.markup || 0).toFixed(2);
                }
                const qtEl = document.getElementById('bp_include_quote_toggle');
                if (qtEl) qtEl.checked = Boolean(activeBill.include_quotation);
            }

            renderQueueOverviewCards();
        }

        function renderQueueOverviewCards() {
            const box = document.getElementById('bp_queue_summary_list');
            if (!box) return;
            box.innerHTML = bulkGroups.map(cg => {
                const isAct = Number(cg.company_id) === Number(activeCompanyId);
                let docsCount = 0;
                let quoteCount = 0;
                cg.bills.forEach(b => {
                    docsCount += b.selected_docs.length;
                    if (b.include_quotation) quoteCount++;
                });
                const qText = quoteCount > 0 ? ` + ${quoteCount} Quote` : '';
                const modeTxt = cg.print_mode === 'letterhead' ? 'With Letterhead' : 'Body Only';
                const stampTxt = cg.has_stamp ? (cg.stamp ? 'Stamp ON' : 'Stamp OFF') : 'No Stamp';
                return `
                    <button type="button" onclick="selectActiveCompany(${cg.company_id})" class="bp-queue-summary-item ${isAct ? 'active' : ''}">
                        <div style="font-size:11.5px;font-weight:800;color:#0B2863;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            Co ${cg.company_index}: ${escapeHtml(cg.company_name)}
                        </div>
                        <div style="font-size:10.5px;font-weight:700;color:#475569;margin-top:2px;">
                            ${docsCount} Doc${docsCount === 1 ? '' : 's'}${qText} &bull; ${modeTxt} &bull; ${stampTxt}
                        </div>
                    </button>
                `;
            }).join('');
        }

        function onActiveBillDocChange(docKey, checked) {
            const g = findCompanyState(activeCompanyId);
            const b = findActiveBillState(g);
            if (!b) return;
            const next = new Set(b.selected_docs);
            if (checked) next.add(docKey);
            else next.delete(docKey);
            b.selected_docs = b.available_order.filter(k => next.has(k));
            renderSideControls();
            refreshBulkSheets();
            if (checked) jumpToSheet(b.bill_id, docKey);
        }

        function setActiveCompanyPrintMode(mode) {
            const g = findCompanyState(activeCompanyId);
            if (!g) return;
            g.print_mode = mode === 'letterhead' ? 'letterhead' : 'body_only';
            renderSideControls();
            refreshBulkSheets();
        }

        function setActiveCompanyStamp(checked) {
            const g = findCompanyState(activeCompanyId);
            if (!g || !g.has_stamp) return;
            g.stamp = Boolean(checked);
            renderSideControls();
            refreshBulkSheets();
        }

        function onActiveCompanySpacingChange() {
            const g = findCompanyState(activeCompanyId);
            if (!g) return;
            g.spacing = {
                sig_top: Math.max(0, parseInt(document.getElementById('bp_sl_sig_top_m')?.value || '0', 10) || 0),
                sig_bot: Math.max(0, parseInt(document.getElementById('bp_sl_sig_bot_m')?.value || '0', 10) || 0),
                row_scale: Math.max(60, Math.min(300, parseInt(document.getElementById('bp_sl_row_scale')?.value || '100', 10) || 100)),
            };
            document.getElementById('bp_val_sig_top_m').textContent = g.spacing.sig_top === 0 ? 'Default (0px)' : `+${g.spacing.sig_top}px`;
            document.getElementById('bp_val_sig_bot_m').textContent = g.spacing.sig_bot === 0 ? 'Default (0px)' : `+${g.spacing.sig_bot}px`;
            document.getElementById('bp_val_row_scale').textContent = g.spacing.row_scale === 100 ? 'Default (1.00x)' : `${(g.spacing.row_scale / 100).toFixed(2)}x`;
            applyAllSheetCustomSpacing();
        }

        function onActiveCompanyMarginChange() {
            const g = findCompanyState(activeCompanyId);
            if (!g) return;
            g.margins = {
                top: parseInt(document.getElementById('bp_sl_top_m')?.value || '170', 10) || 170,
                bottom: parseInt(document.getElementById('bp_sl_bot_m')?.value || '98', 10) || 98,
                side: parseInt(document.getElementById('bp_sl_side_m')?.value || '45', 10) || 45,
            };
            document.getElementById('bp_val_top_m').textContent = `${g.margins.top}px`;
            document.getElementById('bp_val_bot_m').textContent = `${g.margins.bottom}px`;
            document.getElementById('bp_val_side_m').textContent = `${g.margins.side}px`;

            document.querySelectorAll(`#bulk-preview-stage .invoice-page-break[data-company-id="${g.company_id}"]`).forEach(el => {
                el.style.setProperty('--studio-top-m', `${g.margins.top}px`);
                el.style.setProperty('--studio-bot-m', `${g.margins.bottom}px`);
                el.style.setProperty('--studio-side-m', `${g.margins.side}px`);
            });
            syncHiddenPrintDomFromStage();
        }

        function resetActiveCompanyControls() {
            const g = findCompanyState(activeCompanyId);
            if (!g) return;
            g.margins = { ...(g.default_margins || { top: 170, bottom: 98, side: 45 }) };
            g.spacing = { sig_top: 0, sig_bot: 0, row_scale: 100 };
            renderSideControls();
            refreshBulkSheets();
        }

        function onRightQuotationToggle(checked) {
            const g = findCompanyState(activeCompanyId);
            const b = findActiveBillState(g);
            if (!b) return;
            b.include_quotation = Boolean(checked);
            renderSideControls();
            refreshBulkSheets();
            if (b.include_quotation) jumpToSheet(b.bill_id, 'quotation');
        }

        function onRightQuotationMarkupInput(rawVal) {
            const g = findCompanyState(activeCompanyId);
            const b = findActiveBillState(g);
            if (!b) return;
            b.markup = Math.max(0, Math.min(500, parseFloat(rawVal === '' || rawVal === null ? '0' : rawVal) || 0));
            const timerKey = `${g.company_id}_${b.bill_id}`;
            if (markupTimers[timerKey]) clearTimeout(markupTimers[timerKey]);
            markupTimers[timerKey] = setTimeout(() => {
                syncQuotationsWithServer();
            }, 280);
        }

        function jumpToSheet(billId, docKey) {
            const target = document.querySelector(`#bulk-preview-stage .bp-sheet-stage[data-bill-id="${billId}"][data-doc-key="${docKey}"]`);
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function jumpToActiveQuotation() {
            const g = findCompanyState(activeCompanyId);
            const b = findActiveBillState(g);
            if (!b) return;
            if (!b.include_quotation) {
                b.include_quotation = true;
                renderSideControls();
                refreshBulkSheets();
            }
            jumpToSheet(b.bill_id, 'quotation');
        }

        function buildSelectionsPayload() {
            const selections = {};
            bulkGroups.forEach(g => {
                const billsMap = {};
                g.bills.forEach(b => {
                    billsMap[b.bill_id] = {
                        docs: b.selected_docs,
                        include_quotation: b.include_quotation,
                        markup: b.markup,
                    };
                });
                selections[g.company_id] = {
                    print_mode: g.print_mode,
                    stamp: g.stamp,
                    margins: g.margins,
                    spacing: g.spacing,
                    bills: billsMap,
                };
            });
            return { ids: orderedBillIds, selections };
        }

        function computeClientSheetsSequence() {
            const sheets = [];
            bulkGroups.forEach(g => {
                const m = g.margins || { top: 170, bottom: 98, side: 45 };
                const sp = g.spacing || { sig_top: 0, sig_bot: 0, row_scale: 100 };
                g.bills.forEach(b => {
                    const cat = bulkCatalog[b.bill_id];
                    if (!cat) return;

                    b.available_order.forEach(docKey => {
                        if (!b.selected_docs.includes(docKey)) return;
                        const d = cat.docs ? cat.docs[docKey] : null;
                        if (!d) return;
                        sheets.push({
                            bill_id: b.bill_id,
                            company_id: g.company_id,
                            company_name: g.company_name,
                            bill_number: b.bill_number,
                            doc_key: docKey,
                            doc_label: d.label,
                            print_mode: g.print_mode,
                            stamp: g.has_stamp && g.stamp,
                            orientation: d.orientation || 'portrait',
                            is_white_paper: Boolean(d.is_white_paper),
                            margins: m,
                            spacing: sp,
                            html: d.html,
                        });
                    });

                    if (b.include_quotation && cat.quotation) {
                        const pctTxt = Number(b.markup) > 0 ? ` (+${Number(b.markup)}%)` : '';
                        sheets.push({
                            bill_id: b.bill_id,
                            company_id: g.company_id,
                            company_name: g.company_name,
                            bill_number: b.bill_number,
                            doc_key: 'quotation',
                            doc_label: `Quotation${pctTxt}`,
                            print_mode: g.print_mode,
                            stamp: g.has_stamp && g.stamp,
                            orientation: cat.quotation.orientation || 'portrait',
                            is_white_paper: false,
                            margins: m,
                            spacing: sp,
                            html: cat.quotation.html,
                        });
                    }
                });
            });
            return sheets;
        }

        function applySpacingToSheetElement(sheetEl, spacingCfg, stampOn) {
            const sigTop = Math.max(0, parseInt(spacingCfg?.sig_top || 0, 10) || 0);
            const sigBot = Math.max(0, parseInt(spacingCfg?.sig_bot || 0, 10) || 0);
            const rowScale = Math.max(60, Math.min(300, parseInt(spacingCfg?.row_scale || 100, 10) || 100));
            const isStamp = Boolean(stampOn);

            sheetEl.querySelectorAll('.lh-sig-spaced, .lh-sig-spaced-tall, .lh-sig-spaced-rz, .orig-sig-block').forEach(el => {
                if (el.dataset.origSigMt === undefined) {
                    const cs = window.getComputedStyle(el);
                    el.dataset.origSigMt = String(parseFloat(cs.marginTop) || 0);
                    el.dataset.origSigMb = String(parseFloat(cs.marginBottom) || 0);
                }
                if (isStamp || (sigTop === 0 && sigBot === 0)) {
                    el.style.removeProperty('margin-top');
                    el.style.removeProperty('margin-bottom');
                } else {
                    const baseMt = parseFloat(el.dataset.origSigMt) || 0;
                    const baseMb = parseFloat(el.dataset.origSigMb) || 0;
                    if (sigTop !== 0) el.style.setProperty('margin-top', (baseMt + sigTop) + 'px', 'important');
                    else el.style.removeProperty('margin-top');
                    if (sigBot !== 0) el.style.setProperty('margin-bottom', (baseMb + sigBot) + 'px', 'important');
                    else el.style.removeProperty('margin-bottom');
                }
            });

            sheetEl.querySelectorAll('.orig-sig-pad-cell').forEach(el => {
                if (el.dataset.origSigPt === undefined) {
                    const cs = window.getComputedStyle(el);
                    el.dataset.origSigPt = String(parseFloat(cs.paddingTop) || 14);
                    el.dataset.origSigPb = String(parseFloat(cs.paddingBottom) || 44);
                }
                if (isStamp || (sigTop === 0 && sigBot === 0)) {
                    el.style.removeProperty('padding-top');
                    el.style.removeProperty('padding-bottom');
                } else {
                    const basePt = parseFloat(el.dataset.origSigPt) || 14;
                    const basePb = parseFloat(el.dataset.origSigPb) || 44;
                    if (sigTop !== 0) el.style.setProperty('padding-top', (basePt + sigTop) + 'px', 'important');
                    else el.style.removeProperty('padding-top');
                    if (sigBot !== 0) el.style.setProperty('padding-bottom', (basePb + sigBot) + 'px', 'important');
                    else el.style.removeProperty('padding-bottom');
                }
            });

            sheetEl.querySelectorAll('table.orig-items-table > tbody > tr.orig-item-row > td').forEach(td => {
                if (td.dataset.origRowPt === undefined) {
                    const cs = window.getComputedStyle(td);
                    td.dataset.origRowPt = String(parseFloat(cs.paddingTop) || 7);
                    td.dataset.origRowPb = String(parseFloat(cs.paddingBottom) || 7);
                }
                if (rowScale === 100) {
                    td.style.removeProperty('padding-top');
                    td.style.removeProperty('padding-bottom');
                } else {
                    const factor = rowScale / 100;
                    const basePt = Math.max(4, parseFloat(td.dataset.origRowPt) || 7);
                    const basePb = Math.max(4, parseFloat(td.dataset.origRowPb) || 7);
                    td.style.setProperty('padding-top', Math.max(2, Math.round(basePt * factor * 10) / 10) + 'px', 'important');
                    td.style.setProperty('padding-bottom', Math.max(2, Math.round(basePb * factor * 10) / 10) + 'px', 'important');
                }
            });
        }

        function applyAllSheetCustomSpacing() {
            document.querySelectorAll('#bulk-preview-stage .invoice-page-break').forEach(sheetEl => {
                const cid = Number(sheetEl.getAttribute('data-company-id') || 0);
                const g = findCompanyState(cid);
                if (!g) return;
                applySpacingToSheetElement(sheetEl, g.spacing || { sig_top: 0, sig_bot: 0, row_scale: 100 }, g.has_stamp && g.stamp);
            });
            syncHiddenPrintDomFromStage();
        }

        function syncHiddenPrintDomFromStage() {
            const printArea = document.getElementById('bulk-print-output-area');
            if (!printArea) return;
            printArea.innerHTML = '';
            document.querySelectorAll('#bulk-preview-stage .invoice-page-break').forEach(sheetEl => {
                printArea.appendChild(sheetEl.cloneNode(true));
            });
        }

        function renderSheetsIntoContainers(sheets) {
            const stage = document.getElementById('bulk-preview-stage');
            const printArea = document.getElementById('bulk-print-output-area');
            if (!stage || !printArea) return;

            const total = sheets.length;
            const totalBadge = document.getElementById('bulk_total_sheets_badge');
            if (totalBadge) totalBadge.textContent = `${total} Sheet${total === 1 ? '' : 's'} Ready`;
            const previewBanner = document.getElementById('bp_preview_banner');
            if (previewBanner) previewBanner.innerHTML = `Combined Bulk Preview &mdash; <strong style="color:#0866D9;">${total} Sheet${total === 1 ? '' : 's'}</strong>`;

            ['btn_bulk_print_all', 'btn_bulk_download_pdf'].forEach(id => {
                const btn = document.getElementById(id);
                if (!btn) return;
                btn.disabled = total === 0;
                btn.style.opacity = total === 0 ? '0.55' : '1';
                btn.style.cursor = total === 0 ? 'not-allowed' : 'pointer';
            });

            if (!total) {
                stage.innerHTML = '<div class="bp-empty-state"><i class="fa-solid fa-file-circle-xmark" style="margin-right:8px;color:#0866D9;"></i>No documents selected. Choose a company on the left and check at least one document or enable Quotation.</div>';
                printArea.innerHTML = '';
                return;
            }

            let previewHtml = '';
            sheets.forEach((s, idx) => {
                const isLand = s.orientation === 'landscape';
                const isWp = Boolean(s.is_white_paper);
                const isBodyOnly = s.print_mode === 'body_only';
                const isStampOn = Boolean(s.stamp);
                const m = s.margins || { top: 170, bottom: 98, side: 45 };
                const sheetClasses = [
                    'invoice-page-break',
                    isLand ? 'is-landscape' : '',
                    isWp ? 'is-white-paper' : '',
                    isBodyOnly ? 'body-only-mode' : '',
                    isStampOn ? 'show-stamp-mode' : '',
                ].filter(Boolean).join(' ');
                const inlineStyle = `--studio-top-m:${Number(m.top) || 170}px;--studio-bot-m:${Number(m.bottom) || 98}px;--studio-side-m:${Number(m.side) || 45}px;`;

                previewHtml += `
                    <div class="bp-sheet-stage" data-company-id="${s.company_id}" data-bill-id="${s.bill_id}" data-doc-key="${escapeHtml(s.doc_key)}">
                        <div class="bp-sheet-caption no-print ${isLand ? 'is-landscape-cap' : ''}">
                            <span>
                                <span style="background:#0866D9;color:#FFF;padding:2px 8px;border-radius:999px;font-size:10px;margin-right:6px;">Sheet ${idx + 1} of ${total}</span>
                                ${escapeHtml(s.company_name)} &mdash; ${escapeHtml(s.doc_label)} (Bill #${escapeHtml(s.bill_number)})
                            </span>
                            <span style="display:inline-flex;gap:6px;font-size:10.5px;">
                                <span style="background:#EFF6FF;border:1px solid #BFDBFE;padding:2px 7px;border-radius:999px;">${isBodyOnly ? 'Body Only' : 'With Letterhead'}</span>
                                <span style="background:#F8FAFC;border:1px solid #CBD5E1;padding:2px 7px;border-radius:999px;">${isStampOn ? 'Stamp ON' : 'Stamp OFF'}</span>
                            </span>
                        </div>
                        <div class="${sheetClasses}" data-company-id="${s.company_id}" data-bill-id="${s.bill_id}" data-doc-key="${escapeHtml(s.doc_key)}" style="${inlineStyle}">
                            ${s.html}
                        </div>
                    </div>
                `;
            });

            stage.innerHTML = previewHtml;
            applyAllSheetCustomSpacing();
        }

        function refreshBulkSheets() {
            const sheets = computeClientSheetsSequence();
            renderSheetsIntoContainers(sheets);
        }

        async function syncQuotationsWithServer() {
            try {
                const payload = buildSelectionsPayload();
                const res = await fetch(renderEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(payload),
                });
                if (!res.ok) return;
                const data = await res.json();
                if (Array.isArray(data.sheets)) {
                    data.sheets.forEach(s => {
                        if (s.doc_key === 'quotation' && bulkCatalog[s.bill_id]?.quotation) {
                            bulkCatalog[s.bill_id].quotation.html = s.html;
                        }
                    });
                    refreshBulkSheets();
                }
            } catch (e) {
                console.warn('Unable to refresh quotation markup preview', e);
            }
        }

        async function confirmAndPrintBulk(asPdfDownload = false) {
            Object.values(markupTimers).forEach(t => clearTimeout(t));
            markupTimers = {};

            const printBtn = document.getElementById('btn_bulk_print_all');
            if (printBtn) printBtn.disabled = true;

            try {
                const payload = buildSelectionsPayload();
                const res = await fetch(renderEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();
                if (!res.ok || !Array.isArray(data.sheets)) {
                    throw new Error(data.message || 'Unable to prepare bulk print sheets.');
                }

                if (!data.sheets.length) {
                    alert('Please select at least one document or enable Quotation before printing.');
                    return;
                }

                renderSheetsIntoContainers(data.sheets);

                const origTitle = document.title;
                if (asPdfDownload) {
                    document.title = `Bulk_Bills_${bulkGroups.length}_Companies_${data.sheets.length}_Sheets`;
                }
                window.print();
                if (asPdfDownload) {
                    document.title = origTitle;
                }

                const csrf = document.querySelector('meta[name="csrf-token"]').content;
                const markList = Array.isArray(data.mark_printed_bills) ? data.mark_printed_bills : [];
                for (const item of markList) {
                    if (item.is_printed) continue;
                    try {
                        await fetch(`/bills/${item.bill_id}/mark-printed`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({
                                doc_type: item.doc_types || 'invoice',
                                copies: 1,
                            }),
                        });
                    } catch (err) {
                        console.warn('Mark printed failed for bill ' + item.bill_id, err);
                    }
                }
            } catch (e) {
                alert(e.message || 'Unable to print bulk sheets.');
            } finally {
                if (printBtn) {
                    const total = computeClientSheetsSequence().length;
                    printBtn.disabled = total === 0;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            renderSideControls();
            refreshBulkSheets();
        });
    </script>
</body>
</html>
