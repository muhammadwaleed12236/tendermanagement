<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ($company?->company_name ?: 'Invoice') . '_' . $bill->bill_number . '_' . ($resolution['document_type'] ?? 'invoice') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />

    @php
        $lhMeta = $resolution['official_letterhead'] ?? null;
        $natHeaderH = 220;
        $natFooterH = 110;
        if (!empty($lhMeta['header_image_url'])) {
            $relH = ltrim(str_replace(asset(''), '', $lhMeta['header_image_url']), '/');
            $absH = public_path($relH);
            if (is_file($absH) && ($szH = @getimagesize($absH)) && $szH[0] > 0) {
                $natHeaderH = (int) round($szH[1] * (820 / $szH[0]));
            }
        }
        if (!empty($lhMeta['footer_image_url'])) {
            $relF = ltrim(str_replace(asset(''), '', $lhMeta['footer_image_url']), '/');
            $absF = public_path($relF);
            if (is_file($absF) && ($szF = @getimagesize($absF)) && $szF[0] > 0) {
                $natFooterH = (int) round($szF[1] * (820 / $szF[0]));
            }
        }
        $dbHeaderH = (int) ($company?->header_height ?? 0);
        $dbFooterH = (int) ($company?->footer_height ?? 0);
        $useCustomHeaderH = $dbHeaderH > 0 && !in_array($dbHeaderH, [138, 140], true);
        $useCustomFooterH = $dbFooterH > 0 && !in_array($dbFooterH, [80, 88], true);
        $initHeaderH = $useCustomHeaderH ? $dbHeaderH : $natHeaderH;
        $initFooterH = $useCustomFooterH ? $dbFooterH : $natFooterH;
        $initTopM = (int) ($company?->body_top_margin ?? 170);
        $initBotM = (int) ($company?->body_bottom_margin ?? 98);
        $initSideM = (int) ($company?->body_side_margin ?? 45);
        $docType = $resolution['document_type'] ?? 'invoice';
        $isDuplicate = request()->boolean('duplicate');
        $autoPrint = request()->boolean('auto_print');
        $isPrinted = in_array(strtolower((string) $bill->status), ['printed', 'paid'], true);
        $hasItems = $bill->items->count() > 0;
        $hasVendorNo = !empty($bill->vendor_number ?: $company?->vendor_no ?: $company?->vendor_ag_sindh);
        $hasNtn = !empty($bill->ntn_number ?: $company?->ntn);
        $printBlocked = !$hasItems || !$hasVendorNo || !$hasNtn;
    @endphp

    <style id="studio-page-style">
        @page { size: A4 portrait; margin: 6mm 8mm; }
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

        /* Lock PDF Top Studio Header */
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

        @media (min-width: 1080px) {
            .studio-workspace {
                grid-template-columns: 286px minmax(0, 1fr) 264px;
                gap: 16px;
            }
        }

        /* Standalone Utility Spacing & Color Helpers (No Tailwind CDN Dependency) */
        .space-y-3 { display: flex; flex-direction: column; gap: 14px; }
        .space-y-2\.5 { display: flex; flex-direction: column; gap: 12px; }
        .space-y-2 { display: flex; flex-direction: column; gap: 10px; }
        .space-y-1\.5 { display: flex; flex-direction: column; gap: 7px; }
        .mr-1\.5 { margin-right: 6px; }
        .mr-1 { margin-right: 4px; }
        .no-underline { text-decoration: none; }
        .text-\[10px\] { font-size: 10px; }
        .text-\[11\.5px\] { font-size: 11.5px; }
        .text-blue-600 { color: #2563EB; }
        .text-emerald-600 { color: #059669; }
        .text-amber-600 { color: #D97706; }
        .text-indigo-600 { color: #4F46E5; }
        .text-slate-400 { color: #94A3B8; }

        .studio-card {
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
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
            padding: 13px 14px;
            font-size: 12px;
        }

        .studio-doc-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 11px;
            border-radius: 9px;
            border: 1.5px solid #E2E8F0;
            background: #ffffff;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
            transition: all 0.14s ease;
        }

        .studio-doc-btn:hover { background: #F8FAFC; border-color: #93C5FD; }
        .studio-doc-btn.active {
            border-color: #1565C0;
            background: #EFF6FF;
            color: #0B2863;
            box-shadow: 0 2px 6px rgba(21, 101, 192, 0.12);
        }

        .studio-input, .studio-select {
            width: 100%;
            height: 36px;
            border: 1.5px solid #CBD5E1;
            border-radius: 8px;
            padding: 0 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #0F172A;
            background: #ffffff;
            cursor: pointer;
        }

        .studio-select option {
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.5;
        }
        @supports (appearance: base-select) {
            select.studio-select {
                appearance: base-select !important;
                align-items: center;
                gap: 6px;
            }
            select.studio-select::picker(select) {
                appearance: base-select;
                background: #FFFFFF;
                border: 1.5px solid #7CA9E6;
                border-radius: 10px;
                padding: 5px;
                margin-top: 3px;
                box-shadow: 0 12px 28px rgba(15, 41, 74, 0.18);
                width: max-content;
                min-width: anchor-size(width);
                max-height: 280px;
                overflow-y: auto;
            }
            select.studio-select option {
                display: flex;
                align-items: center;
                padding: 8px 12px;
                min-height: 33px;
                border-radius: 7px;
                font-size: 13px;
                font-weight: 600;
                color: #0F172A;
                background: #FFFFFF;
                cursor: pointer;
                white-space: nowrap;
            }
            select.studio-select option::checkmark { display: none; }
            select.studio-select option:hover,
            select.studio-select option:focus { background: #EFF6FF; color: #0052B4; }
            select.studio-select option:checked { background: #0866D9; color: #FFFFFF; font-weight: 700; }
            select.studio-select::picker-icon { color: #0B2863; font-size: 10px; margin-left: auto; }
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

        .studio-size-pill {
            padding: 4px 8px;
            border-radius: 6px;
            border: 1.5px solid #CBD5E1;
            background: #ffffff;
            color: #334155;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .studio-size-pill.active {
            background: #0866D9;
            border-color: #0052B4;
            color: #ffffff;
        }

        /* Center Live Preview Frame */
        .studio-preview-shell {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.10);
            overflow: hidden;
        }

        .studio-preview-meta {
            background: #F5F8FE;
            border-bottom: 1.5px solid #BFDBFE;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 800;
            color: #0B2863;
        }

        .studio-preview-scroll {
            padding: 16px;
            background: #E2E8F0;
            overflow-x: auto;
        }

        .invoice-sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
            min-height: 1080px;
            font-size: var(--studio-font-size, 13px);
            font-family: var(--studio-font-family, 'Inter', Arial, sans-serif);
        }

        .invoice-sheet.is-landscape {
            max-width: 1080px;
        }

        body.body-only-mode .invoice-sheet {
            min-height: auto;
            padding-top: var(--studio-top-m, 170px) !important;
            padding-bottom: var(--studio-bot-m, 98px) !important;
            padding-left: var(--studio-side-m, 45px) !important;
            padding-right: var(--studio-side-m, 45px) !important;
        }

        body.body-only-mode .lh-plate-img,
        body.body-only-mode .inv-letterhead-banner,
        body.body-only-mode .inv-letterhead-footer {
            display: none !important;
        }

        .studio-dup-watermark {
            position: absolute;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-32deg);
            font-size: 74px;
            font-weight: 900;
            letter-spacing: 0.14em;
            color: rgba(220, 38, 38, 0.13);
            border: 6px solid rgba(220, 38, 38, 0.13);
            padding: 8px 28px;
            border-radius: 14px;
            pointer-events: none;
            z-index: 25;
            user-select: none;
        }

        @include('bills.partials.invoice_templates_css')
        @include('bills.partials.company_original_templates_css')

        /* Ensure Studio Font Settings & Header/Footer Heights apply cleanly */
        #studio_invoice_sheet .orig-doc-wrap,
        #studio_invoice_sheet .orig-doc-wrap td,
        #studio_invoice_sheet .orig-doc-wrap th,
        #studio_invoice_sheet .orig-doc-wrap p,
        #studio_invoice_sheet .orig-doc-wrap div {
            font-family: var(--studio-font-family, inherit);
            font-size: var(--studio-font-size, inherit);
        }

        #studio_invoice_sheet .lh-official-header .lh-plate-img {
            width: 100%;
            height: auto;
            max-height: var(--studio-header-h, none);
            object-fit: contain;
        }
        #studio_invoice_sheet .lh-official-footer .lh-plate-img {
            width: 100%;
            height: auto;
            max-height: var(--studio-footer-h, none);
            object-fit: contain;
        }

        @media print {
            body { background: #ffffff !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .studio-workspace { display: block !important; max-width: 100% !important; }
            .studio-preview-shell { border: none !important; box-shadow: none !important; border-radius: 0 !important; }
            .studio-preview-scroll { padding: 0 !important; background: #ffffff !important; }
            .invoice-sheet {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
            }
        }
    </style>
</head>
<body class="{{ ($printMode ?? 'letterhead') === 'body_only' ? 'body-only-mode' : '' }} {{ !empty($showStamp) ? 'show-stamp-mode' : '' }}">

    <!-- Top Action Bar -->
    <div class="studio-topbar no-print">
        <div>
            <div style="font-size:11px;font-weight:700;color:#DCEEFF;margin-bottom:3px;display:flex;align-items:center;gap:6px;">
                <a href="{{ route('dashboard') }}" style="color:#FFFFFF;text-decoration:none;"><i class="fa-solid fa-house mr-1"></i>Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.index') }}" style="color:#FFFFFF;text-decoration:none;">Billing</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.ready-to-print') }}" style="color:#FFFFFF;text-decoration:none;">Ready-to-Print Queue</a>
                <span>&rsaquo;</span>
                <span>Print Preview Studio</span>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="width:36px;height:36px;border-radius:10px;background:#FFFFFF;border:1.5px solid #DBEAFE;color:#0052B4;display:inline-flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 2px 8px rgba(0,0,0,0.14);">
                    <i class="fa-solid fa-file-invoice"></i>
                </span>
                <h1 style="font-size:19px;font-weight:800;margin:0;">
                    Invoice #{{ $bill->bill_number }} &mdash; Print &amp; Export View
                </h1>
                @if($isDuplicate)
                    <span style="padding:3px 10px;border-radius:9999px;background:#DC2626;color:#FFF;font-size:11px;font-weight:800;">DUPLICATE COPY</span>
                @elseif($isPrinted)
                    <span style="padding:3px 10px;border-radius:9999px;background:#16A34A;color:#FFF;font-size:11px;font-weight:800;">PRINTED</span>
                @endif
            </div>
        </div>

        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
            <a href="{{ route('bills.ready-to-print') }}"
               style="padding:8px 13px;border-radius:9px;background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.45);color:#FFFFFF;font-size:12px;font-weight:700;text-decoration:none;">
                &larr; Queue
            </a>
            <a href="{{ route('bills.show', $bill) }}"
               style="padding:8px 13px;border-radius:9px;background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.45);color:#FFFFFF;font-size:12px;font-weight:700;text-decoration:none;">
                Bill Details
            </a>
            <button type="button" onclick="studioPrintNow()" {{ $printBlocked ? 'disabled' : '' }}
                    style="padding:8px 16px;border-radius:9px;background:#0F2F6B;border:1.5px solid #FFFFFF;color:#FFFFFF;font-size:12.5px;font-weight:800;cursor:{{ $printBlocked ? 'not-allowed' : 'pointer' }};opacity:{{ $printBlocked ? '0.55' : '1' }};display:inline-flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-print"></i> Print Now
            </button>
            <button type="button" onclick="studioDownloadPdf()" {{ $printBlocked ? 'disabled' : '' }}
                    style="padding:8px 16px;border-radius:9px;background:#FFFFFF;border:1.5px solid #FFFFFF;color:#0B2863;font-size:12.5px;font-weight:800;cursor:{{ $printBlocked ? 'not-allowed' : 'pointer' }};opacity:{{ $printBlocked ? '0.55' : '1' }};display:inline-flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-download"></i> Download PDF
            </button>
        </div>
    </div>

    @if($printBlocked)
        <div class="no-print" style="max-width:1460px;margin:0 auto 12px;background:#FEF2F2;border:1.5px solid #FECACA;color:#991B1B;border-radius:10px;padding:10px 16px;font-size:12.5px;font-weight:700;display:flex;align-items:center;gap:8px;">
            <i class="fa-solid fa-ban"></i>
            <span>Print Blocked (Validation): Ensure the bill has line items ({{ $hasItems ? 'OK' : 'Missing' }}), Vendor # ({{ $hasVendorNo ? 'OK' : 'Missing' }}), and NTN # ({{ $hasNtn ? 'OK' : 'Missing' }}) before printing.</span>
        </div>
    @endif

    <!-- 3-Column Print Preview Studio Workspace -->
    <div class="studio-workspace">
        <!-- LEFT SIDEBAR -->
        <div class="no-print space-y-3">
            <!-- 1. DOCUMENT TYPE -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-file-lines mr-1.5"></i>Document Type</span>
                </div>
                <div class="studio-card-body space-y-1.5">
                    <button type="button" onclick="changeDocType('invoice')" class="studio-doc-btn {{ $docType === 'invoice' ? 'active' : '' }}">
                        <span><i class="fa-regular fa-file-lines mr-1.5 text-blue-600"></i>Invoice Bill</span>
                        @if($docType === 'invoice') <i class="fa-solid fa-circle-check text-blue-600"></i> @endif
                    </button>
                    <button type="button" onclick="changeDocType('sales_tax_invoice')" class="studio-doc-btn {{ $docType === 'sales_tax_invoice' ? 'active' : '' }}">
                        <span><i class="fa-solid fa-receipt mr-1.5 text-emerald-600"></i>Sales Tax Invoice</span>
                        @if($docType === 'sales_tax_invoice') <i class="fa-solid fa-circle-check text-blue-600"></i> @endif
                    </button>
                    <button type="button" onclick="changeDocType('delivery_challan')" class="studio-doc-btn {{ $docType === 'delivery_challan' ? 'active' : '' }}">
                        <span><i class="fa-solid fa-truck mr-1.5 text-amber-600"></i>Delivery Challan</span>
                        @if($docType === 'delivery_challan') <i class="fa-solid fa-circle-check text-blue-600"></i> @endif
                    </button>
                    <a href="{{ route('bills.comparative-statement', $bill) }}" class="studio-doc-btn no-underline">
                        <span><i class="fa-solid fa-scale-balanced mr-1.5 text-indigo-600"></i>Comparative Statement</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
                    </a>
                </div>
            </div>

            <!-- 2. PRINT SETTINGS -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-gear mr-1.5"></i>Print Settings</span>
                </div>
                <div class="studio-card-body space-y-2.5">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:800;color:#334155;margin-bottom:5px;">Copies (1-5)</label>
                            <select id="studio_copies" class="studio-select">
                                @for($c = 1; $c <= 5; $c++)
                                    <option value="{{ $c }}">{{ $c }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:800;color:#334155;margin-bottom:5px;">Page Size</label>
                            <select id="studio_page_size" onchange="updatePageLayout()" class="studio-select">
                                <option value="A4" selected>A4</option>
                                <option value="Letter">Letter</option>
                                <option value="Legal">Legal</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:800;color:#334155;margin-bottom:5px;">Orientation</label>
                        <select id="studio_orientation" onchange="updatePageLayout()" class="studio-select">
                            <option value="portrait" selected>Auto (Portrait)</option>
                            <option value="portrait_strict">Portrait</option>
                            <option value="landscape">Landscape</option>
                        </select>
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:800;color:#334155;margin-bottom:5px;">Letterhead Mode</label>
                        <div class="studio-mode-grid">
                            <button type="button" id="mode-btn-letterhead" onclick="setPrintMode('letterhead')"
                                    class="studio-mode-pill {{ ($printMode ?? 'letterhead') === 'letterhead' ? 'active' : '' }}">
                                With Letterhead
                            </button>
                            <button type="button" id="mode-btn-body_only" onclick="setPrintMode('body_only')"
                                    class="studio-mode-pill {{ ($printMode ?? 'letterhead') === 'body_only' ? 'active' : '' }}">
                                Body Only
                            </button>
                        </div>
                    </div>

                    <!-- Single Official Stamp & Signature Checkbox (Spec 3.2) -->
                    <label for="toggle_stamp_checkbox"
                           style="display:flex;align-items:center;gap:9px;padding:9px 11px;border-radius:9px;border:1.5px solid #CBD5E1;background:#F8FAFC;cursor:pointer;font-size:12px;font-weight:800;color:#0F172A;">
                        <input type="checkbox" id="toggle_stamp_checkbox"
                               onchange="toggleStampMode(this.checked)"
                               {{ !empty($showStamp) ? 'checked' : '' }}
                               style="width:15px;height:15px;accent-color:#0866D9;margin:0;flex-shrink:0;">
                        <span>Add Stamp &amp; Signature</span>
                    </label>
                </div>
            </div>

            <!-- 3. DIMENSIONS & MARGINS -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-ruler-combined mr-1.5"></i>Dimensions &amp; Margins</span>
                </div>
                <div class="studio-card-body space-y-2.5">
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:4px;">
                            <span>Header Height</span><span id="val_header_h" style="color:#0866D9;">{{ $useCustomHeaderH ? $initHeaderH . 'px' : 'Auto (' . $initHeaderH . 'px)' }}</span>
                        </div>
                        <input type="range" id="sl_header_h" min="0" max="340" value="{{ $initHeaderH }}" oninput="applyMarginSliders(true)" style="width:100%;accent-color:#0866D9;">
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:4px;">
                            <span>Footer Height</span><span id="val_footer_h" style="color:#0866D9;">{{ $useCustomFooterH ? $initFooterH . 'px' : 'Auto (' . $initFooterH . 'px)' }}</span>
                        </div>
                        <input type="range" id="sl_footer_h" min="0" max="240" value="{{ $initFooterH }}" oninput="applyMarginSliders(true)" style="width:100%;accent-color:#0866D9;">
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:4px;">
                            <span>Top Margin (Body)</span><span id="val_top_m" style="color:#0866D9;">{{ $initTopM }}px</span>
                        </div>
                        <input type="range" id="sl_top_m" min="0" max="300" value="{{ $initTopM }}" oninput="applyMarginSliders(false)" style="width:100%;accent-color:#0866D9;">
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:4px;">
                            <span>Bottom Margin</span><span id="val_bot_m" style="color:#0866D9;">{{ $initBotM }}px</span>
                        </div>
                        <input type="range" id="sl_bot_m" min="0" max="250" value="{{ $initBotM }}" oninput="applyMarginSliders(false)" style="width:100%;accent-color:#0866D9;">
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;margin-bottom:4px;">
                            <span>Left &amp; Right Margin</span><span id="val_side_m" style="color:#0866D9;">{{ $initSideM }}px</span>
                        </div>
                        <input type="range" id="sl_side_m" min="0" max="120" value="{{ $initSideM }}" oninput="applyMarginSliders(false)" style="width:100%;accent-color:#0866D9;">
                    </div>

                    <div style="display:flex;gap:8px;padding-top:6px;">
                        <button type="button" onclick="resetMarginSliders()" style="flex:1;padding:7px 8px;border-radius:8px;border:1.5px solid #CBD5E1;background:#F8FAFC;font-size:11.5px;font-weight:700;cursor:pointer;color:#0F172A;">Reset Default</button>
                        @if($company)
                            <button type="button" onclick="saveStudioMargins({{ $company->id }})" style="flex:1;padding:7px 8px;border-radius:8px;border:none;background:#0866D9;color:#FFF;font-size:11.5px;font-weight:700;cursor:pointer;">Save Template</button>
                        @endif
                    </div>
                    <div id="studio_save_msg" style="display:none;font-size:10.5px;font-weight:700;color:#15803D;text-align:center;"></div>
                </div>
            </div>

            <!-- 4. FONT SETTINGS -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-font mr-1.5"></i>Font Settings</span>
                </div>
                <div class="studio-card-body space-y-2.5">
                    <div>
                        <label style="display:block;font-size:10.5px;font-weight:800;margin-bottom:3px;">Preview Font</label>
                        <select id="studio_font_family" onchange="applyFontSettings()" class="studio-select">
                            <option value="Arial, 'Helvetica Neue', sans-serif" selected>Arial / Sans</option>
                            <option value="'Inter', Arial, sans-serif">Inter / Modern</option>
                            <option value="'Times New Roman', Times, serif">Times New Roman</option>
                            <option value="'Courier New', monospace">Courier New</option>
                        </select>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                        <span style="font-size:10.5px;font-weight:800;">Size:</span>
                        <div style="display:flex;gap:4px;">
                            <button type="button" onclick="setFontSizePx('11px', this)" class="studio-size-pill">11px</button>
                            <button type="button" onclick="setFontSizePx('12px', this)" class="studio-size-pill">12px</button>
                            <button type="button" onclick="setFontSizePx('13px', this)" class="studio-size-pill active">13px</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CENTER LIVE PREVIEW SHEET -->
        <div class="studio-preview-shell">
            <div class="studio-preview-meta no-print">
                <span>Template: <strong style="color:#0866D9;">{{ $resolution['template_name'] ?? ($company?->company_name ?: 'Standard') }}</strong></span>
                <span id="studio_page_badge">A4 &bull; Portrait</span>
            </div>
            <div class="studio-preview-scroll">
                <div class="invoice-sheet" id="studio_invoice_sheet">
                    @if($isDuplicate)
                        <div class="studio-dup-watermark">DUPLICATE</div>
                    @endif
                    @if(!empty($resolution['is_original_company_template']))
                        @include('bills.partials.company_original_templates')
                    @else
                        @include('bills.partials.invoice_template_body')
                    @endif
                </div>
            </div>
        </div>

        <!-- RIGHT SIDEBAR: COMPANY TEMPLATE SWITCHER & VALIDATION -->
        <div class="no-print space-y-3">
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-building mr-1.5"></i>Company Template</span>
                </div>
                <div class="studio-card-body space-y-1.5" style="max-height:360px;overflow-y:auto;">
                    @foreach($allCompanies as $c)
                        @php $isCur = $company && (int) $company->id === (int) $c->id; @endphp
                        <button type="button" onclick="changeCompany({{ $c->id }})" class="studio-doc-btn {{ $isCur ? 'active' : '' }}">
                            <span style="display:flex;align-items:center;gap:6px;min-width:0;">
                                <span style="width:8px;height:8px;border-radius:50%;background:{{ $isCur ? '#16A34A' : '#CBD5E1' }};flex-shrink:0;"></span>
                                <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $c->company_name }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-shield-check mr-1.5"></i>Print Audit Check</span>
                </div>
                <div class="studio-card-body space-y-2 text-[11.5px]">
                    <div style="display:flex;justify-content:space-between;font-weight:700;">
                        <span>Line Items ({{ $bill->items->count() }})</span>
                        <span style="color:{{ $hasItems ? '#15803D' : '#DC2626' }};">{{ $hasItems ? 'Ready' : 'Missing' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-weight:700;">
                        <span>Vendor #</span>
                        <span style="color:{{ $hasVendorNo ? '#15803D' : '#DC2626' }};">{{ $hasVendorNo ? ($bill->vendor_number ?: $company?->vendor_no) : 'Missing' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-weight:700;">
                        <span>NTN #</span>
                        <span style="color:{{ $hasNtn ? '#15803D' : '#DC2626' }};">{{ $hasNtn ? ($bill->ntn_number ?: $company?->ntn) : 'Missing' }}</span>
                    </div>
                    <div style="padding-top:6px;border-top:1px solid #E2E8F0;display:flex;justify-content:space-between;font-weight:800;color:#0B2863;">
                        <span>Grand Total</span>
                        <span>PKR {{ number_format((float) ($bill->net_amount ?: $bill->gross_amount), 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function changeDocType(docType) {
            const url = new URL(window.location.href);
            url.searchParams.set('doc_type', docType);
            url.searchParams.delete('template');
            window.location.href = url.toString();
        }

        function changeCompany(compId) {
            const url = new URL(window.location.href);
            url.searchParams.set('company_id', compId);
            url.searchParams.delete('template');
            window.location.href = url.toString();
        }

        function setPrintMode(mode) {
            const isBodyOnly = mode === 'body_only';
            document.body.classList.toggle('body-only-mode', isBodyOnly);
            document.getElementById('mode-btn-letterhead')?.classList.toggle('active', !isBodyOnly);
            document.getElementById('mode-btn-body_only')?.classList.toggle('active', isBodyOnly);
            const url = new URL(window.location.href);
            if (isBodyOnly) url.searchParams.set('print_mode', 'body_only');
            else url.searchParams.delete('print_mode');
            window.history.replaceState({}, '', url.toString());
        }

        function toggleStampMode(checked) {
            const on = Boolean(checked);
            document.body.classList.toggle('show-stamp-mode', on);
            const url = new URL(window.location.href);
            if (on) url.searchParams.set('stamp', '1');
            else url.searchParams.delete('stamp');
            window.history.replaceState({}, '', url.toString());
        }

        function updatePageLayout() {
            const size = document.getElementById('studio_page_size')?.value || 'A4';
            const orientRaw = document.getElementById('studio_orientation')?.value || 'portrait';
            const orient = orientRaw === 'landscape' ? 'landscape' : 'portrait';
            document.getElementById('studio_page_badge').textContent = `${size} • ${orient.charAt(0).toUpperCase() + orient.slice(1)}`;
            document.getElementById('studio_invoice_sheet')?.classList.toggle('is-landscape', orient === 'landscape');
            const st = document.getElementById('studio-page-style');
            if (st) st.textContent = `@page { size: ${size} ${orient}; margin: 6mm 8mm; }`;
        }

        const naturalHeaderH = {{ (int) $natHeaderH }};
        const naturalFooterH = {{ (int) $natFooterH }};
        let headerHeightOverridden = {{ $useCustomHeaderH ? 'true' : 'false' }};
        let footerHeightOverridden = {{ $useCustomFooterH ? 'true' : 'false' }};

        function applyMarginSliders(fromHeaderFooterSlider = false) {
            if (fromHeaderFooterSlider) {
                headerHeightOverridden = true;
                footerHeightOverridden = true;
            }
            const hh = document.getElementById('sl_header_h')?.value || naturalHeaderH;
            const fh = document.getElementById('sl_footer_h')?.value || naturalFooterH;
            const tm = document.getElementById('sl_top_m')?.value || 170;
            const bm = document.getElementById('sl_bot_m')?.value || 98;
            const sm = document.getElementById('sl_side_m')?.value || 45;

            document.getElementById('val_header_h').textContent = headerHeightOverridden ? `${hh}px` : `Auto (${hh}px)`;
            document.getElementById('val_footer_h').textContent = footerHeightOverridden ? `${fh}px` : `Auto (${fh}px)`;
            document.getElementById('val_top_m').textContent = `${tm}px`;
            document.getElementById('val_bot_m').textContent = `${bm}px`;
            document.getElementById('val_side_m').textContent = `${sm}px`;

            const sheet = document.getElementById('studio_invoice_sheet');
            if (sheet) {
                sheet.style.setProperty('--studio-header-h', headerHeightOverridden ? `${hh}px` : 'none');
                sheet.style.setProperty('--studio-footer-h', footerHeightOverridden ? `${fh}px` : 'none');
                sheet.style.setProperty('--studio-top-m', `${tm}px`);
                sheet.style.setProperty('--studio-bot-m', `${bm}px`);
                sheet.style.setProperty('--studio-side-m', `${sm}px`);
            }
        }

        function resetMarginSliders() {
            headerHeightOverridden = false;
            footerHeightOverridden = false;
            document.getElementById('sl_header_h').value = naturalHeaderH;
            document.getElementById('sl_footer_h').value = naturalFooterH;
            document.getElementById('sl_top_m').value = 170;
            document.getElementById('sl_bot_m').value = 98;
            document.getElementById('sl_side_m').value = 45;
            applyMarginSliders(false);
        }

        async function saveStudioMargins(companyId) {
            const msg = document.getElementById('studio_save_msg');
            try {
                const res = await fetch(`{{ route('bills.save-studio-settings') }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        company_id: companyId,
                        header_height: document.getElementById('sl_header_h').value,
                        footer_height: document.getElementById('sl_footer_h').value,
                        body_top_margin: document.getElementById('sl_top_m').value,
                        body_bottom_margin: document.getElementById('sl_bot_m').value,
                        body_side_margin: document.getElementById('sl_side_m').value,
                    })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Save failed');
                msg.textContent = 'Margins saved to company template.';
                msg.style.display = 'block';
                setTimeout(() => { msg.style.display = 'none'; }, 2500);
            } catch (e) {
                alert(e.message);
            }
        }

        function applyFontSettings() {
            const sheet = document.getElementById('studio_invoice_sheet');
            const fam = document.getElementById('studio_font_family')?.value;
            if (sheet && fam) sheet.style.setProperty('--studio-font-family', fam);
        }

        function setFontSizePx(sz, btn) {
            document.querySelectorAll('.studio-size-pill').forEach(b => b.classList.remove('active'));
            btn?.classList.add('active');
            document.getElementById('studio_invoice_sheet')?.style.setProperty('--studio-font-size', sz);
        }

        async function studioMarkPrintedIfReady() {
            const alreadyPrinted = @json($isPrinted);
            if (alreadyPrinted) return;
            try {
                await fetch(`{{ route('bills.mark-printed', $bill) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        doc_type: @json($docType),
                        copies: document.getElementById('studio_copies')?.value || 1,
                    })
                });
            } catch (e) { console.warn('Could not mark printed', e); }
        }

        function studioPrintNow() {
            window.print();
            studioMarkPrintedIfReady();
        }

        function studioDownloadPdf() {
            const origTitle = document.title;
            document.title = @json(preg_replace('/[^A-Za-z0-9_-]+/', '_', ($company?->company_name ?: 'Company')) . '_' . $bill->bill_number . '_' . $docType);
            window.print();
            document.title = origTitle;
            studioMarkPrintedIfReady();
        }

        document.addEventListener('DOMContentLoaded', function() {
            applyMarginSliders();
            applyFontSettings();
            if (@json($autoPrint) && !@json($printBlocked)) {
                setTimeout(() => studioPrintNow(), 350);
            }
        });
    </script>
</body>
</html>
