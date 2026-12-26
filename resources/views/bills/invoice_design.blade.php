<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ($company?->company_name ?: 'Invoice') . '_' . $bill->bill_number . '_' . ($resolution['document_type'] ?? 'invoice') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600;700&family=Carlito:wght@400;700&family=Inter:wght@400;500;600;700;800;900&family=Lora:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;600;700&family=Poppins:wght@300;400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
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
        $settingsCompany = $selectedBillingCompany ?? $company;
        $initSigTopM = max(0, min(220, (int) ($settingsCompany?->sig_top_margin ?? 0)));
        $initSigBotM = max(0, min(180, (int) ($settingsCompany?->sig_bottom_margin ?? 0)));
        $initRowScale = max(60, min(300, (int) ($settingsCompany?->table_row_scale ?? 100)));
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
        @page studioPortrait { size: A4 portrait; margin: 6mm 8mm; }
        @page studioLandscape { size: A4 landscape; margin: 6mm 8mm; }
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
                grid-template-columns: 286px minmax(0, 1fr) 264px;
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
            padding: 13px 14px;
            font-size: 12px;
        }

        .studio-doc-row {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 9px;
            border: 1.5px solid #E2E8F0;
            background: #ffffff;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.14s ease;
        }
        .studio-doc-row:hover { background: #F8FAFC; border-color: #93C5FD; }
        .studio-doc-row.active {
            border-color: #1565C0;
            background: #EFF6FF;
            color: #0B2863;
            box-shadow: 0 2px 6px rgba(21, 101, 192, 0.12);
        }
        .studio-doc-chk {
            width: 15px;
            height: 15px;
            accent-color: #0866D9;
            margin: 0;
            flex-shrink: 0;
            cursor: pointer;
        }
        .studio-doc-preview-trigger {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            background: transparent;
            border: none;
            padding: 1px 0;
            color: inherit;
            font-size: inherit;
            font-weight: inherit;
            cursor: pointer;
            text-align: left;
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
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        @media screen and (min-width: 1080px) {
            .studio-preview-shell {
                height: 100%;
            }
            .studio-preview-scroll {
                flex: 1 1 0;
                min-height: 0;
                overflow-y: auto;
            }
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

        .studio-page-unit {
            width: 100%;
        }

        .studio-sheet-header {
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

        .studio-sheet-header.is-landscape {
            max-width: 1080px;
        }

        .studio-page-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 9px;
            border-radius: 9999px;
            background: #0866D9;
            color: #FFFFFF;
            font-size: 10.5px;
            font-weight: 800;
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
            font-size: 13px;
            font-family: 'Inter', Arial, sans-serif;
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

        .invoice-sheet.is-white-paper,
        body.body-only-mode .invoice-sheet.is-white-paper {
            padding: 18px 22px !important;
            min-height: auto;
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

        /* Apply Studio Font overrides ONLY when user picks a custom font or size */
        body.studio-custom-font #studio_preview_pages .invoice-sheet .orig-doc-wrap,
        body.studio-custom-font #studio_preview_pages .invoice-sheet .orig-doc-wrap *:not(i):not(svg),
        body.studio-custom-font #print-output-area .invoice-sheet .orig-doc-wrap,
        body.studio-custom-font #print-output-area .invoice-sheet .orig-doc-wrap *:not(i):not(svg) {
            font-family: var(--studio-font-family) !important;
        }

        body.studio-custom-size #studio_preview_pages .invoice-sheet .orig-doc-wrap,
        body.studio-custom-size #studio_preview_pages .invoice-sheet .orig-doc-wrap td,
        body.studio-custom-size #studio_preview_pages .invoice-sheet .orig-doc-wrap th,
        body.studio-custom-size #studio_preview_pages .invoice-sheet .orig-doc-wrap p,
        body.studio-custom-size #studio_preview_pages .invoice-sheet .orig-doc-wrap div,
        body.studio-custom-size #print-output-area .invoice-sheet .orig-doc-wrap,
        body.studio-custom-size #print-output-area .invoice-sheet .orig-doc-wrap td,
        body.studio-custom-size #print-output-area .invoice-sheet .orig-doc-wrap th,
        body.studio-custom-size #print-output-area .invoice-sheet .orig-doc-wrap p,
        body.studio-custom-size #print-output-area .invoice-sheet .orig-doc-wrap div {
            font-size: var(--studio-font-size) !important;
        }

        #studio_preview_pages .invoice-sheet .lh-official-header .lh-plate-img,
        #print-output-area .invoice-sheet .lh-official-header .lh-plate-img {
            width: 100%;
            height: auto;
            max-height: var(--studio-header-h, none);
            object-fit: contain;
        }
        #studio_preview_pages .invoice-sheet .lh-official-footer .lh-plate-img,
        #print-output-area .invoice-sheet .lh-official-footer .lh-plate-img {
            width: 100%;
            height: auto;
            max-height: var(--studio-footer-h, none);
            object-fit: contain;
        }

        /* Quotation Right Sidebar Controls */
        .q-markup-wrap {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            background: #EFF6FF;
            border: 1.5px solid #BFDBFE;
            border-radius: 9px;
            padding: 7px 9px;
            margin-top: 8px;
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }
        .q-markup-label {
            font-size: 11px;
            font-weight: 800;
            color: #0B2863;
            flex: 1 1 auto;
            min-width: 0;
            line-height: 1.2;
        }
        .q-markup-box {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: #FFFFFF;
            border: 1.5px solid #93C5FD;
            border-radius: 7px;
            padding: 3px 7px;
            flex-shrink: 0;
            max-width: 100%;
        }
        .q-markup-box input {
            width: 50px;
            min-width: 0;
            border: none;
            outline: none;
            text-align: right;
            font-size: 12px;
            font-weight: 800;
            color: #0B2863;
            background: transparent;
        }
        .q-markup-box span {
            font-size: 11.5px;
            font-weight: 800;
            color: #1E40AF;
            flex-shrink: 0;
        }

        .q-switch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 10px;
            margin-top: 8px;
            border-radius: 9px;
            border: 1.5px solid #E2E8F0;
            background: #F8FAFC;
            cursor: pointer;
            font-size: 11.5px;
            font-weight: 800;
            color: #0F172A;
        }
        .q-switch-track {
            width: 36px;
            height: 20px;
            border-radius: 999px;
            background: #CBD5E1;
            position: relative;
            flex-shrink: 0;
            transition: background 0.16s ease;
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
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
            transition: transform 0.16s ease;
        }
        #include_quotation_toggle:checked + .q-switch-track {
            background: #0866D9;
        }
        #include_quotation_toggle:checked + .q-switch-track::after {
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
            font-size: 12.5px;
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
        .q-preview-btn.active {
            background: #0866D9;
            border-color: #0866D9;
            color: #FFFFFF;
        }

        #print-output-area {
            display: none;
        }

        @media print {
            html, body { height: auto !important; overflow: visible !important; display: block !important; background: #ffffff !important; padding: 0 !important; margin: 0 !important; }
            .no-print, .studio-workspace { display: none !important; }
            #print-output-area { display: block !important; }
            #print-output-area .invoice-sheet {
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
            #print-output-area .invoice-sheet:not(.is-landscape) {
                page: studioPortrait;
            }
            #print-output-area .invoice-sheet.is-landscape {
                page: studioLandscape;
            }
            #print-output-area > .invoice-sheet + .invoice-sheet {
                page-break-before: always;
                break-before: page;
            }
        }
    </style>
</head>
<body class="{{ ($printMode ?? 'body_only') === 'body_only' ? 'body-only-mode' : '' }} {{ !empty($showStamp) ? 'show-stamp-mode' : '' }}">
    @include('partials.svg_3d_defs')

    <!-- Top Action Bar -->
    <div class="studio-topbar no-print">
        <div>
            <div style="font-size:11px;font-weight:700;color:#DCEEFF;margin-bottom:3px;display:flex;align-items:center;gap:6px;">
                <a href="{{ route('dashboard') }}" style="color:#FFFFFF;text-decoration:none;"><i class="fa-solid fa-house mr-1"></i>Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.daily-report') }}" style="color:#FFFFFF;text-decoration:none;">Billing</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.ready-to-print') }}" style="color:#FFFFFF;text-decoration:none;">Ready-to-Print Queue</a>
                <span>&rsaquo;</span>
                <span>Print Preview Studio</span>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;" aria-hidden="true">
                    <x-master-icon type="invoice_studio" size="42" />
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
               style="padding:8px 13px;border-radius:9px;background:rgba(15,47,107,0.55);border:1.5px solid rgba(255,255,255,0.85);color:#FFFFFF;font-size:12px;font-weight:700;text-decoration:none;">
                &larr; Queue
            </a>
            <a href="{{ route('bills.show', $bill) }}"
               style="padding:8px 13px;border-radius:9px;background:rgba(15,47,107,0.55);border:1.5px solid rgba(255,255,255,0.85);color:#FFFFFF;font-size:12px;font-weight:700;text-decoration:none;">
                Bill Details
            </a>
            <button type="button" id="btn_studio_print_now" onclick="studioPrintNow()" {{ $printBlocked ? 'disabled' : '' }}
                    style="padding:8px 16px;border-radius:9px;background:#0F2F6B;border:1.5px solid #FFFFFF;color:#FFFFFF;font-size:12.5px;font-weight:800;cursor:{{ $printBlocked ? 'not-allowed' : 'pointer' }};opacity:{{ $printBlocked ? '0.55' : '1' }};display:inline-flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-print"></i> Print Now
            </button>
            <button type="button" id="btn_studio_download_pdf" onclick="studioDownloadPdf()" {{ $printBlocked ? 'disabled' : '' }}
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
        <div class="no-print space-y-3 studio-sidebar-col studio-left-col">
            <!-- 1. DOCUMENT TYPE (Multi-Select Print Checkboxes + Click to Preview) -->
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-file-lines mr-1.5"></i>Document Type</span>
                    <span id="doc_selected_count_badge" style="background:rgba(255,255,255,0.2);padding:2px 8px;border-radius:999px;font-size:10px;font-weight:800;">
                        {{ count($defaultSelectedDocs ?? []) }}/{{ count($availableDocs ?? []) }} Selected
                    </span>
                </div>
                <div class="studio-card-body space-y-1.5" id="studio_doc_buttons">
                    @php
                        $docIcons = [
                            'bill' => 'fa-solid fa-file-lines text-blue-600',
                            'fuel_bill' => 'fa-solid fa-gas-pump text-blue-600',
                            'sales_tax_invoice' => 'fa-solid fa-receipt text-emerald-600',
                            'sindh_sales_tax_invoice' => 'fa-solid fa-file-invoice-dollar text-emerald-600',
                            'delivery_challan' => 'fa-solid fa-truck text-amber-600',
                            'work_completion' => 'fa-solid fa-certificate text-indigo-600',
                            'comparative_statement' => 'fa-solid fa-scale-balanced text-indigo-600',
                        ];
                        $curKey = $activeDocKey ?? ($docType === 'invoice' ? 'bill' : $docType);
                    @endphp
                    @foreach(($availableDocs ?? []) as $docOpt)
                        @php
                            $isActDoc = ($curKey === $docOpt['key']);
                            $isCheckedDoc = in_array($docOpt['key'], $defaultSelectedDocs ?? [], true);
                        @endphp
                        <div class="studio-doc-row {{ $isActDoc ? 'active' : '' }}" data-doc-key="{{ $docOpt['key'] }}">
                            <input type="checkbox"
                                   id="chk_doc_{{ $docOpt['key'] }}"
                                   class="studio-doc-chk doc-include-checkbox"
                                   data-doc-key="{{ $docOpt['key'] }}"
                                   {{ $isCheckedDoc ? 'checked' : '' }}
                                   onchange="toggleDocumentSelection('{{ $docOpt['key'] }}', this.checked)"
                                   title="Include {{ $docOpt['label'] }} in print output">
                            <button type="button"
                                    onclick="switchDocument('{{ $docOpt['key'] }}')"
                                    class="studio-doc-preview-trigger"
                                    title="Preview {{ $docOpt['label'] }}">
                                <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <i class="{{ $docIcons[$docOpt['key']] ?? 'fa-solid fa-file-lines text-blue-600' }} mr-1.5"></i>{{ $docOpt['label'] }}
                                </span>
                                <span class="doc-viewing-pill" style="{{ $isActDoc ? 'display:inline-block;' : 'display:none;' }}font-size:9.5px;font-weight:800;color:#0866D9;background:#DBEAFE;padding:1px 6px;border-radius:999px;flex-shrink:0;">
                                    View
                                </span>
                            </button>
                        </div>
                    @endforeach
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
                            <option value="auto" selected id="opt_auto_orient">Auto ({{ ucfirst($activeDocMeta['orientation'] ?? 'portrait') }})</option>
                            <option value="portrait">Portrait</option>
                            <option value="landscape">Landscape</option>
                        </select>
                    </div>

                    <div>
                        <label style="display:block;font-size:11px;font-weight:800;color:#334155;margin-bottom:5px;">Letterhead Mode</label>
                        <div class="studio-mode-grid">
                            <button type="button" id="mode-btn-body_only" onclick="setPrintMode('body_only')"
                                    class="studio-mode-pill {{ ($printMode ?? 'body_only') === 'body_only' ? 'active' : '' }}">
                                Body Only
                            </button>
                            <button type="button" id="mode-btn-letterhead" onclick="setPrintMode('letterhead')"
                                    class="studio-mode-pill {{ ($printMode ?? 'body_only') === 'letterhead' ? 'active' : '' }}">
                                With Letterhead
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

                    <!-- Signature Line Spacing (Top & Bottom Margin — Applies when Stamp is OFF) -->
                    <div id="sig_spacing_box" class="studio-spacing-box {{ !empty($showStamp) ? 'is-stamp-locked' : '' }}">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                            <span style="font-size:11px;font-weight:800;color:#0B2863;"><i class="fa-solid fa-pen-nib mr-1 text-blue-600"></i>Signature Line Spacing</span>
                            <span id="sig_lock_note" style="font-size:9.5px;font-weight:700;color:{{ !empty($showStamp) ? '#D97706' : '#64748B' }};">
                                {{ !empty($showStamp) ? 'Stamp Mode' : 'Optional' }}
                            </span>
                        </div>
                        <div>
                            <div style="display:flex;justify-content:space-between;font-size:10.5px;font-weight:700;margin-bottom:2px;">
                                <span>Top Margin</span>
                                <span id="val_sig_top_m" style="color:#0866D9;">{{ $initSigTopM === 0 ? 'Default (0px)' : '+' . $initSigTopM . 'px' }}</span>
                            </div>
                            <input type="range" id="sl_sig_top_m" min="0" max="180" step="2" value="{{ $initSigTopM }}"
                                   {{ !empty($showStamp) ? 'disabled' : '' }}
                                   oninput="applyStudioCustomSpacing()" style="width:100%;accent-color:#0866D9;">
                        </div>
                        <div>
                            <div style="display:flex;justify-content:space-between;font-size:10.5px;font-weight:700;margin-bottom:2px;">
                                <span>Bottom Margin</span>
                                <span id="val_sig_bot_m" style="color:#0866D9;">{{ $initSigBotM === 0 ? 'Default (0px)' : '+' . $initSigBotM . 'px' }}</span>
                            </div>
                            <input type="range" id="sl_sig_bot_m" min="0" max="150" step="2" value="{{ $initSigBotM }}"
                                   {{ !empty($showStamp) ? 'disabled' : '' }}
                                   oninput="applyStudioCustomSpacing()" style="width:100%;accent-color:#0866D9;">
                        </div>
                    </div>

                    <!-- Table Row Vertical Spacing / Scale (Optional — Default 1.00x Preserves Approved Layout) -->
                    <div class="studio-spacing-box">
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:11px;font-weight:800;color:#0B2863;">
                            <span><i class="fa-solid fa-arrows-up-down mr-1 text-blue-600"></i>Table Row Spacing / Scale</span>
                            <span id="val_row_scale" style="color:#0866D9;">{{ $initRowScale === 100 ? 'Default (1.00x)' : number_format($initRowScale / 100, 2) . 'x' }}</span>
                        </div>
                        <input type="range" id="sl_row_scale" min="60" max="280" step="5" value="{{ $initRowScale }}"
                               oninput="applyStudioCustomSpacing()" style="width:100%;accent-color:#0866D9;">
                    </div>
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
                            <option value="company_default" selected>Company Original Font</option>
                            <option value="Arial, 'Helvetica Neue', sans-serif">Arial / Sans</option>
                            <option value="'Inter', Arial, sans-serif">Inter / Modern</option>
                            <option value="'Open Sans', Arial, sans-serif">Open Sans</option>
                            <option value="'Roboto', Arial, sans-serif">Roboto</option>
                            <option value="'Poppins', Arial, sans-serif">Poppins</option>
                            <option value="'Lora', Georgia, serif">Lora</option>
                            <option value="'Times New Roman', Times, serif">Times New Roman</option>
                            <option value="'Courier New', monospace">Courier New</option>
                        </select>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                        <span style="font-size:10.5px;font-weight:800;">Size:</span>
                        <div style="display:flex;gap:4px;">
                            <button type="button" onclick="setFontSizePx('default', this)" class="studio-size-pill active">Default</button>
                            <button type="button" onclick="setFontSizePx('11px', this)" class="studio-size-pill">11px</button>
                            <button type="button" onclick="setFontSizePx('12px', this)" class="studio-size-pill">12px</button>
                            <button type="button" onclick="setFontSizePx('13px', this)" class="studio-size-pill">13px</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CENTER LIVE PREVIEW SHEET -->
        @php
            $initOrient = ($activeDocMeta['orientation'] ?? 'portrait') === 'landscape' ? 'landscape' : 'portrait';
            $isInitCs = (($activeDocKey ?? '') === 'comparative_statement');
        @endphp
        <div class="studio-preview-shell">
            <div class="studio-preview-meta no-print">
                <span id="studio_template_banner">
                    @if($isInitCs)
                        Document: <strong style="color:#0866D9;">Comparative Statement — White Paper</strong>
                    @elseif(($activeDocKey ?? '') === 'quotation')
                        Quotation Preview: <strong style="color:#0866D9;">{{ $chosenCompany?->company_name ?: 'Quotation' }}</strong>
                    @else
                        Template: <strong style="color:#0866D9;">{{ ($selectedBillingCompany ?? $company)?->company_name ?: 'Standard' }}</strong>
                    @endif
                </span>
                <span style="display:inline-flex;align-items:center;gap:8px;">
                    <button type="button" id="btn_back_from_quote" onclick="switchDocument('{{ ($availableDocs[0]['key'] ?? 'bill') }}')"
                            style="{{ ($activeDocKey ?? '') === 'quotation' ? 'display:inline-flex;' : 'display:none;' }}padding:2px 8px;border-radius:6px;border:1px solid #93C5FD;background:#EFF6FF;color:#0B2863;font-size:11px;font-weight:800;cursor:pointer;">
                        &larr; Back to Bill
                    </button>
                    <span id="studio_page_badge">A4 &bull; {{ ucfirst($initOrient) }}</span>
                </span>
            </div>
            <div class="studio-preview-scroll" id="studio_preview_scroll">
                <div class="studio-pages-stack" id="studio_preview_pages">
                    <div class="studio-page-unit" data-preview-unit-key="{{ $activeDocKey ?? ($docType === 'invoice' ? 'bill' : $docType) }}">
                        <div class="invoice-sheet {{ $initOrient === 'landscape' ? 'is-landscape' : '' }} {{ $isInitCs ? 'is-white-paper' : '' }}" data-preview-doc-key="{{ $activeDocKey ?? ($docType === 'invoice' ? 'bill' : $docType) }}">
                            @if($isDuplicate)
                                <div class="studio-dup-watermark">DUPLICATE</div>
                            @endif
                            {!! $initialPrimaryHtml !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDEBAR: QUOTATION STUDIO -->
        <div class="no-print space-y-3 studio-sidebar-col studio-right-col">
            <div class="studio-card">
                <div class="studio-card-head">
                    <span><i class="fa-solid fa-file-invoice mr-1.5"></i>Quotation</span>
                    <i class="fa-solid fa-gear" style="opacity:0.85;"></i>
                </div>
                <div class="studio-card-body">
                    <div class="space-y-1.5" id="studio_quotation_list" style="max-height:310px;overflow-y:auto;padding-right:2px;">
                        @php $qTargetId = ($chosenCompany ?? $company)?->id; @endphp
                        @foreach($allCompanies as $c)
                            @php $isQ = (int) $qTargetId === (int) $c->id; @endphp
                            <button type="button"
                                    data-qcompany-id="{{ $c->id }}"
                                    onclick="selectQuotationCompany({{ $c->id }})"
                                    class="studio-doc-btn {{ $isQ ? 'active' : '' }}">
                                <span style="display:flex;align-items:center;gap:7px;min-width:0;">
                                    <span class="qco-dot" style="width:9px;height:9px;border-radius:50%;background:{{ $isQ ? '#16A34A' : '#CBD5E1' }};flex-shrink:0;transition:background 0.15s;"></span>
                                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $c->company_name }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <div class="q-markup-wrap" title="Quotation Rate Markup vs Original Bill Unit Rate">
                        <label for="quotation_markup_input" class="q-markup-label">Quotation Markup (%):</label>
                        <div class="q-markup-box">
                            <input type="number"
                                   id="quotation_markup_input"
                                   step="0.01"
                                   min="0"
                                   value="{{ number_format((float) ($markupPercent ?? 0), 2, '.', '') }}"
                                   oninput="handleMarkupInput(this.value)"
                                   onchange="updateQuotationMarkup(this.value)">
                            <span>%</span>
                        </div>
                    </div>

                    <label class="q-switch-row" for="include_quotation_toggle">
                        <span>Include Quotation with Print</span>
                        <input type="checkbox" id="include_quotation_toggle" {{ !empty($includeQuotation) ? 'checked' : '' }} style="display:none;" onchange="handleQuotationToggle()">
                        <span class="q-switch-track"></span>
                    </label>

                    <button type="button"
                            id="btn_preview_quotation"
                            onclick="previewSelectedQuotation()"
                            class="q-preview-btn {{ ($activeDocKey ?? '') === 'quotation' ? 'active' : '' }}">
                        <i class="fa-solid fa-eye"></i>
                        <span>Preview Quotation</span>
                    </button>
                </div>
            </div>

            @if(!empty($isAlMehran))
                <div style="background:#EFF6FF;border:1.5px solid #93C5FD;border-radius:12px;padding:10px 12px;font-size:11.5px;color:#0B2863;line-height:1.45;">
                    <strong>Al-Mehran Gasoline Active:</strong> Tax regime is fixed at <strong>0% (Tax Exempt)</strong>. Only <strong>Fuel / POL Bill</strong> is enabled.
                </div>
            @endif
        </div>
    </div>

    <!-- HIDDEN PRINT / PDF OUTPUT CONTAINER (Supports Multi-Copy + Bundled Quotation) -->
    <div id="print-output-area"></div>

    <script>
        const studioState = {
            billId: {{ (int) $bill->id }},
            billNumber: @json($bill->bill_number),
            billingCompanyId: {{ (int) (($selectedBillingCompany ?? $company)?->id ?? 0) }},
            billingCompanyName: @json(($selectedBillingCompany ?? $company)?->company_name ?: 'Standard'),
            quotationCompanyName: @json(($chosenCompany ?? $company)?->company_name ?: 'Quotation'),
            docKey: @json($activeDocKey ?? ($docType === 'invoice' ? 'bill' : $docType)),
            defaultDocKey: @json($availableDocs[0]['key'] ?? 'bill'),
            availableOrder: @json(array_values(array_column($availableDocs ?? [], 'key'))),
            selectedDocs: @json(array_values($defaultSelectedDocs ?? [])),
            docsData: @json($initialDocsData ?? []),
            autoOrientation: @json($activeDocMeta['orientation'] ?? 'portrait'),
            quotationCompanyId: {{ (int) (($chosenCompany ?? $company)?->id ?? 1) }},
            markup: {{ (float) ($markupPercent ?? 0) }},
            printMode: @json($printMode ?? 'body_only'),
            stamp: {{ !empty($showStamp) ? 'true' : 'false' }},
            taxMode: @json(request()->query('tax_mode', '')),
            primaryHtml: @json($initialPrimaryHtml ?? ''),
            quotationHtml: @json($initialQuotationHtml ?? ''),
            docLabel: @json($activeDocMeta['label'] ?? 'Invoice Bill'),
            isDuplicate: @json($isDuplicate),
            printBlocked: @json($printBlocked),
        };

        const previewEndpoint = @json(route('bills.preview-document', $bill));
        let markupDebounceTimer = null;
        let inFlightPreviewPromise = null;
        let pendingMarkupDirty = false;

        function syncStudioButtonsUI() {
            document.querySelectorAll('#studio_doc_buttons .studio-doc-row[data-doc-key]').forEach(row => {
                const key = row.getAttribute('data-doc-key');
                const isAct = key === studioState.docKey;
                row.classList.toggle('active', isAct);
                const pill = row.querySelector('.doc-viewing-pill');
                if (pill) pill.style.display = isAct ? 'inline-block' : 'none';
                const chk = row.querySelector('.doc-include-checkbox');
                if (chk) chk.checked = studioState.selectedDocs.includes(key);
            });

            const totalAvail = studioState.availableOrder.length;
            const totalChecked = studioState.selectedDocs.length;
            const countBadge = document.getElementById('doc_selected_count_badge');
            if (countBadge) {
                countBadge.textContent = `${totalChecked}/${totalAvail} Selected`;
            }

            const includeQuote = Boolean(document.getElementById('include_quotation_toggle')?.checked);
            const hasAnythingToPrint = totalChecked > 0 || includeQuote;
            const canPrint = !studioState.printBlocked && hasAnythingToPrint;
            ['btn_studio_print_now', 'btn_studio_download_pdf'].forEach(btnId => {
                const b = document.getElementById(btnId);
                if (!b) return;
                b.disabled = !canPrint;
                b.style.cursor = canPrint ? 'pointer' : 'not-allowed';
                b.style.opacity = canPrint ? '1' : '0.55';
            });

            document.querySelectorAll('#studio_quotation_list button[data-qcompany-id]').forEach(btn => {
                const isAct = Number(btn.getAttribute('data-qcompany-id')) === Number(studioState.quotationCompanyId);
                btn.classList.toggle('active', isAct);
                const dot = btn.querySelector('.qco-dot');
                if (dot) dot.style.background = isAct ? '#16A34A' : '#CBD5E1';
            });

            const previewQBtn = document.getElementById('btn_preview_quotation');
            if (previewQBtn) previewQBtn.classList.toggle('active', studioState.docKey === 'quotation');

            const backBtn = document.getElementById('btn_back_from_quote');
            if (backBtn) backBtn.style.display = studioState.docKey === 'quotation' ? 'inline-flex' : 'none';

            const banner = document.getElementById('studio_template_banner');
            if (banner) {
                const pageCount = getSelectedPrintSequenceKeys().length;
                const countTxt = pageCount === 1 ? '1 Page' : `${pageCount} Pages`;
                if (studioState.docKey === 'comparative_statement') {
                    banner.innerHTML = `Document: <strong style="color:#0866D9;">Comparative Statement — White Paper</strong> (${countTxt})`;
                } else if (studioState.docKey === 'quotation') {
                    const pctTxt = Number(studioState.markup) > 0 ? ` (+${Number(studioState.markup)}%)` : '';
                    banner.innerHTML = `Quotation Preview: <strong style="color:#0866D9;">${studioState.quotationCompanyName}${pctTxt}</strong> &bull; ${countTxt}`;
                } else {
                    banner.innerHTML = `Template: <strong style="color:#0866D9;">${studioState.billingCompanyName}</strong> &bull; ${countTxt} Selected`;
                }
            }
        }

        function buildStudioPageUnitsData() {
            const units = [];
            studioState.availableOrder.forEach(k => {
                if (studioState.selectedDocs.includes(k) && studioState.docsData && studioState.docsData[k] && studioState.docsData[k].html) {
                    units.push({
                        key: k,
                        label: studioState.docsData[k].label || k,
                        orientation: studioState.docsData[k].orientation || 'portrait',
                        html: studioState.docsData[k].html,
                        isWhitePaper: k === 'comparative_statement',
                    });
                }
            });
            const includeQuote = Boolean(document.getElementById('include_quotation_toggle')?.checked);
            if (includeQuote && studioState.quotationHtml) {
                const pctTxt = Number(studioState.markup) > 0 ? ` (+${Number(studioState.markup)}%)` : '';
                units.push({
                    key: 'quotation',
                    label: `Quotation — ${studioState.quotationCompanyName}${pctTxt}`,
                    orientation: studioState.autoOrientation === 'landscape' && studioState.defaultDocKey === 'fuel_bill' ? 'landscape' : 'portrait',
                    html: studioState.quotationHtml,
                    isWhitePaper: false,
                });
            }
            return units;
        }

        function renderAllSelectedPreviews(scrollToKey = null) {
            const stage = document.getElementById('studio_preview_pages');
            if (!stage) return;

            const units = buildStudioPageUnitsData();
            const rawOrient = document.getElementById('studio_orientation')?.value || 'auto';
            const size = document.getElementById('studio_page_size')?.value || 'A4';
            const dupHtml = studioState.isDuplicate ? '<div class="studio-dup-watermark">DUPLICATE</div>' : '';
            const modeLabel = studioState.printMode === 'body_only' ? 'Body Only' : 'With Letterhead';
            const total = units.length;

            if (!total) {
                stage.innerHTML = `<div style="max-width:560px;margin:48px auto;background:#FFFFFF;border:1.5px dashed #93C5FD;border-radius:14px;padding:34px 24px;text-align:center;color:#475569;font-weight:700;font-size:13px;">
                    <i class="fa-regular fa-file-lines" style="font-size:30px;color:#0866D9;margin-bottom:10px;display:block;"></i>
                    Select at least one Document Type or enable <strong>Include Quotation with Print</strong> to preview pages here.
                </div>`;
                const badge = document.getElementById('studio_page_badge');
                if (badge) badge.textContent = `${size} • 0 Pages`;
                rebuildPrintOutput();
                return;
            }

            let html = '';
            units.forEach((u, idx) => {
                const effOrient = rawOrient === 'auto' ? (u.orientation || 'portrait') : rawOrient;
                const landCls = effOrient === 'landscape' ? ' is-landscape' : '';
                const wpCls = u.isWhitePaper ? ' is-white-paper' : '';
                const activeOutline = u.key === studioState.docKey ? 'border-color:#0866D9;' : '';
                html += `<div class="studio-page-unit" data-preview-unit-key="${u.key}">
                    <div class="studio-sheet-header no-print${landCls}">
                        <span style="display:inline-flex;align-items:center;gap:8px;">
                            <span class="studio-page-badge">Page ${idx + 1} of ${total}</span>
                            <span>${u.label}</span>
                        </span>
                        <span style="font-size:10.5px;color:#475569;font-weight:700;">${modeLabel} &bull; ${size} ${effOrient.charAt(0).toUpperCase() + effOrient.slice(1)}</span>
                    </div>
                    <div class="invoice-sheet${landCls}${wpCls}" data-preview-doc-key="${u.key}" style="${activeOutline}">
                        ${dupHtml}${u.html}
                    </div>
                </div>`;
            });

            stage.innerHTML = html;

            const badge = document.getElementById('studio_page_badge');
            if (badge) {
                const orients = new Set(units.map(u => rawOrient === 'auto' ? (u.orientation || 'portrait') : rawOrient));
                const orientText = orients.size > 1 ? 'Mixed Orientations' : (Array.from(orients)[0].charAt(0).toUpperCase() + Array.from(orients)[0].slice(1));
                badge.textContent = `${size} • ${orientText} • ${total} ${total === 1 ? 'Page' : 'Pages'}`;
            }

            applyMarginSliders(false);
            applyFontSettings();
            const activeSizeBtn = document.querySelector('.studio-size-pill.active');
            const activeSizeText = activeSizeBtn ? activeSizeBtn.textContent.trim().toLowerCase() : 'default';
            document.querySelectorAll('#studio_preview_pages .invoice-sheet').forEach(s => {
                if (activeSizeText !== 'default') s.style.setProperty('--studio-font-size', activeSizeText);
                else s.style.removeProperty('--studio-font-size');
            });
            applyStudioCustomSpacing();
            rebuildPrintOutput();

            if (scrollToKey) {
                const targetUnit = stage.querySelector(`[data-preview-unit-key="${scrollToKey}"]`);
                if (targetUnit) {
                    targetUnit.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }

        async function fetchStudioPreview(scrollToKey = null) {
            clearTimeout(markupDebounceTimer);
            pendingMarkupDirty = false;
            const fetchDoc = studioState.docKey || studioState.defaultDocKey || 'bill';
            const params = new URLSearchParams({
                doc: fetchDoc,
                quotation_company_id: String(studioState.quotationCompanyId),
                markup: String(studioState.markup),
                print_mode: studioState.printMode,
                stamp: studioState.stamp ? '1' : '0',
            });
            if (studioState.billingCompanyId) params.set('company_id', String(studioState.billingCompanyId));
            if (studioState.taxMode) params.set('tax_mode', studioState.taxMode);

            const reqPromise = (async () => {
                try {
                    const res = await fetch(`${previewEndpoint}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Preview update failed');
                    const data = await res.json();

                    studioState.primaryHtml = data.html || '';
                    if (fetchDoc !== 'quotation' && studioState.docsData && studioState.docsData[fetchDoc]) {
                        studioState.docsData[fetchDoc].html = data.html || '';
                        studioState.docsData[fetchDoc].orientation = data.orientation || 'portrait';
                    }
                    if (typeof data.quotation_html === 'string' && data.quotation_html.length > 0) {
                        studioState.quotationHtml = data.quotation_html;
                    } else if (fetchDoc === 'quotation') {
                        studioState.quotationHtml = data.html || '';
                    }
                    studioState.docLabel = data.doc_label || studioState.docLabel;
                    studioState.autoOrientation = data.orientation || 'portrait';
                    if (data.quotation_company_name) {
                        studioState.quotationCompanyName = data.quotation_company_name;
                    }

                    const autoOpt = document.getElementById('opt_auto_orient');
                    if (autoOpt) {
                        const label = studioState.autoOrientation === 'landscape' ? 'Auto (Landscape)' : 'Auto (Portrait)';
                        autoOpt.textContent = label;
                    }

                    syncStudioButtonsUI();
                    renderAllSelectedPreviews(scrollToKey);
                } catch (e) {
                    console.error(e);
                } finally {
                    inFlightPreviewPromise = null;
                }
            })();

            inFlightPreviewPromise = reqPromise;
            return reqPromise;
        }

        function switchDocument(docKey) {
            studioState.docKey = docKey;
            if (docKey !== 'quotation' && !studioState.selectedDocs.includes(docKey) && studioState.availableOrder.includes(docKey)) {
                const next = new Set(studioState.selectedDocs);
                next.add(docKey);
                studioState.selectedDocs = studioState.availableOrder.filter(k => next.has(k));
            }
            if (docKey === 'quotation') {
                const qChk = document.getElementById('include_quotation_toggle');
                if (qChk && !qChk.checked) qChk.checked = true;
            }
            syncStudioButtonsUI();
            renderAllSelectedPreviews(docKey);
        }

        function toggleDocumentSelection(docKey, checked) {
            const next = new Set(studioState.selectedDocs);
            if (checked) next.add(docKey);
            else next.delete(docKey);
            studioState.selectedDocs = studioState.availableOrder.filter(k => next.has(k));
            if (checked) studioState.docKey = docKey;
            syncStudioButtonsUI();
            renderAllSelectedPreviews(checked ? docKey : null);
        }

        function handleQuotationToggle() {
            const checked = Boolean(document.getElementById('include_quotation_toggle')?.checked);
            if (!checked && studioState.docKey === 'quotation') {
                studioState.docKey = studioState.selectedDocs[0] || studioState.defaultDocKey;
            }
            syncStudioButtonsUI();
            renderAllSelectedPreviews(checked ? 'quotation' : null);
        }

        function selectQuotationCompany(compId) {
            studioState.quotationCompanyId = Number(compId);
            syncStudioButtonsUI();
            fetchStudioPreview();
        }

        function handleMarkupInput(val) {
            pendingMarkupDirty = true;
            clearTimeout(markupDebounceTimer);
            markupDebounceTimer = setTimeout(() => {
                updateQuotationMarkup(val);
            }, 220);
        }

        function updateQuotationMarkup(val) {
            const parsed = Math.max(0, parseFloat(val === '' || val === null ? '0' : val) || 0);
            studioState.markup = parsed;
            const prevDoc = studioState.docKey;
            studioState.docKey = 'quotation';
            return fetchStudioPreview().finally(() => {
                studioState.docKey = prevDoc;
                syncStudioButtonsUI();
            });
        }

        function previewSelectedQuotation() {
            studioState.docKey = 'quotation';
            const qChk = document.getElementById('include_quotation_toggle');
            if (qChk && !qChk.checked) qChk.checked = true;
            syncStudioButtonsUI();
            fetchStudioPreview('quotation');
        }

        function setPrintMode(mode) {
            const isBodyOnly = mode === 'body_only';
            studioState.printMode = isBodyOnly ? 'body_only' : 'letterhead';
            document.body.classList.toggle('body-only-mode', isBodyOnly);
            document.getElementById('mode-btn-letterhead')?.classList.toggle('active', !isBodyOnly);
            document.getElementById('mode-btn-body_only')?.classList.toggle('active', isBodyOnly);
            const url = new URL(window.location.href);
            if (!isBodyOnly) url.searchParams.set('print_mode', 'letterhead');
            else url.searchParams.delete('print_mode');
            window.history.replaceState({}, '', url.toString());
            renderAllSelectedPreviews();
        }

        function toggleStampMode(checked) {
            const on = Boolean(checked);
            studioState.stamp = on;
            document.body.classList.toggle('show-stamp-mode', on);
            const sigBox = document.getElementById('sig_spacing_box');
            const sigNote = document.getElementById('sig_lock_note');
            const sigTopEl = document.getElementById('sl_sig_top_m');
            const sigBotEl = document.getElementById('sl_sig_bot_m');
            if (sigBox) sigBox.classList.toggle('is-stamp-locked', on);
            if (sigNote) {
                sigNote.textContent = on ? 'Stamp Mode' : 'Optional';
                sigNote.style.color = on ? '#D97706' : '#64748B';
            }
            if (sigTopEl) sigTopEl.disabled = on;
            if (sigBotEl) sigBotEl.disabled = on;

            const url = new URL(window.location.href);
            if (on) url.searchParams.set('stamp', '1');
            else url.searchParams.delete('stamp');
            window.history.replaceState({}, '', url.toString());
            applyStudioCustomSpacing();
            rebuildPrintOutput();
        }

        function updatePageLayout() {
            const size = document.getElementById('studio_page_size')?.value || 'A4';
            const rawOrient = document.getElementById('studio_orientation')?.value || 'auto';
            const orient = rawOrient === 'auto' ? (studioState.autoOrientation || 'portrait') : rawOrient;
            const st = document.getElementById('studio-page-style');
            if (st) {
                const pOrient = rawOrient === 'landscape' ? 'landscape' : 'portrait';
                const lOrient = rawOrient === 'portrait' ? 'portrait' : 'landscape';
                st.textContent = `@page { size: ${size} ${orient}; margin: 6mm 8mm; }\n@page studioPortrait { size: ${size} ${pOrient}; margin: 6mm 8mm; }\n@page studioLandscape { size: ${size} ${lOrient}; margin: 6mm 8mm; }`;
            }
            renderAllSelectedPreviews();
        }

        function applyStudioCustomSpacing() {
            const sigTop = Math.max(0, parseInt(document.getElementById('sl_sig_top_m')?.value || '0', 10) || 0);
            const sigBot = Math.max(0, parseInt(document.getElementById('sl_sig_bot_m')?.value || '0', 10) || 0);
            const rowScale = Math.max(60, Math.min(300, parseInt(document.getElementById('sl_row_scale')?.value || '100', 10) || 100));
            const stampOn = Boolean(document.getElementById('toggle_stamp_checkbox')?.checked);

            const vTop = document.getElementById('val_sig_top_m');
            const vBot = document.getElementById('val_sig_bot_m');
            const vRow = document.getElementById('val_row_scale');
            if (vTop) vTop.textContent = sigTop === 0 ? 'Default (0px)' : `+${sigTop}px`;
            if (vBot) vBot.textContent = sigBot === 0 ? 'Default (0px)' : `+${sigBot}px`;
            if (vRow) vRow.textContent = rowScale === 100 ? 'Default (1.00x)' : `${(rowScale / 100).toFixed(2)}x`;

            document.querySelectorAll('#studio_preview_pages .invoice-sheet').forEach(sheet => {
                // 1. Signature Line Spacing (Only when Stamp is disabled & non-zero offset)
                sheet.querySelectorAll('.lh-sig-spaced, .lh-sig-spaced-tall, .lh-sig-spaced-rz, .orig-sig-block').forEach(el => {
                    if (el.dataset.origSigMt === undefined) {
                        const cs = window.getComputedStyle(el);
                        el.dataset.origSigMt = String(parseFloat(cs.marginTop) || 0);
                        el.dataset.origSigMb = String(parseFloat(cs.marginBottom) || 0);
                    }
                    if (stampOn || (sigTop === 0 && sigBot === 0)) {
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

                sheet.querySelectorAll('.orig-sig-pad-cell').forEach(el => {
                    if (el.dataset.origSigPt === undefined) {
                        const cs = window.getComputedStyle(el);
                        el.dataset.origSigPt = String(parseFloat(cs.paddingTop) || 14);
                        el.dataset.origSigPb = String(parseFloat(cs.paddingBottom) || 44);
                    }
                    if (stampOn || (sigTop === 0 && sigBot === 0)) {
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

                // 2. Table Row Vertical Spacing / Scale (Only item rows; preserves defaults & font size)
                sheet.querySelectorAll('table.orig-items-table > tbody > tr.orig-item-row > td').forEach(td => {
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
            });

            rebuildPrintOutput();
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

            const targets = [
                ...document.querySelectorAll('#studio_preview_pages .invoice-sheet'),
                ...document.querySelectorAll('#print-output-area .invoice-sheet')
            ];

            targets.forEach(sheet => {
                sheet.style.setProperty('--studio-header-h', headerHeightOverridden ? `${hh}px` : 'none');
                sheet.style.setProperty('--studio-footer-h', footerHeightOverridden ? `${fh}px` : 'none');
                sheet.style.setProperty('--studio-top-m', `${tm}px`);
                sheet.style.setProperty('--studio-bot-m', `${bm}px`);
                sheet.style.setProperty('--studio-side-m', `${sm}px`);
            });
        }

        function resetMarginSliders() {
            headerHeightOverridden = false;
            footerHeightOverridden = false;
            document.getElementById('sl_header_h').value = naturalHeaderH;
            document.getElementById('sl_footer_h').value = naturalFooterH;
            document.getElementById('sl_top_m').value = 170;
            document.getElementById('sl_bot_m').value = 98;
            document.getElementById('sl_side_m').value = 45;
            const sigTopEl = document.getElementById('sl_sig_top_m');
            const sigBotEl = document.getElementById('sl_sig_bot_m');
            const rowScaleEl = document.getElementById('sl_row_scale');
            if (sigTopEl) sigTopEl.value = 0;
            if (sigBotEl) sigBotEl.value = 0;
            if (rowScaleEl) rowScaleEl.value = 100;
            applyMarginSliders(false);
            applyStudioCustomSpacing();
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
                        sig_top_margin: document.getElementById('sl_sig_top_m')?.value ?? 0,
                        sig_bottom_margin: document.getElementById('sl_sig_bot_m')?.value ?? 0,
                        table_row_scale: document.getElementById('sl_row_scale')?.value ?? 100,
                    })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Save failed');
                msg.textContent = 'Margins & spacing saved to company template.';
                msg.style.display = 'block';
                setTimeout(() => { msg.style.display = 'none'; }, 2500);
            } catch (e) {
                alert(e.message);
            }
        }

        function applyFontSettings() {
            const fam = document.getElementById('studio_font_family')?.value || 'company_default';
            const isCustom = fam !== 'company_default';
            document.body.classList.toggle('studio-custom-font', isCustom);

            const targets = [
                ...document.querySelectorAll('#studio_preview_pages .invoice-sheet'),
                ...document.querySelectorAll('#print-output-area .invoice-sheet')
            ];

            targets.forEach(sheet => {
                if (isCustom) sheet.style.setProperty('--studio-font-family', fam);
                else sheet.style.removeProperty('--studio-font-family');
            });
        }

        function setFontSizePx(sz, btn) {
            document.querySelectorAll('.studio-size-pill').forEach(b => b.classList.remove('active'));
            btn?.classList.add('active');
            const isCustom = sz && sz !== 'default';
            document.body.classList.toggle('studio-custom-size', isCustom);

            const targets = [
                ...document.querySelectorAll('#studio_preview_pages .invoice-sheet'),
                ...document.querySelectorAll('#print-output-area .invoice-sheet')
            ];

            targets.forEach(sheet => {
                if (isCustom) sheet.style.setProperty('--studio-font-size', sz);
                else sheet.style.removeProperty('--studio-font-size');
            });
        }

        function getSelectedPrintSequenceKeys() {
            const selected = studioState.availableOrder.filter(k => studioState.selectedDocs.includes(k));
            const includeQuote = Boolean(document.getElementById('include_quotation_toggle')?.checked);
            if (includeQuote && studioState.quotationHtml) {
                selected.push('quotation');
            }
            return selected;
        }

        function rebuildPrintOutput() {
            const out = document.getElementById('print-output-area');
            if (!out) return;

            const copies = Math.max(1, Math.min(5, parseInt(document.getElementById('studio_copies')?.value || '1', 10) || 1));
            const previewSheets = Array.from(document.querySelectorAll('#studio_preview_pages .invoice-sheet'));
            out.innerHTML = '';

            for (let c = 0; c < copies; c++) {
                previewSheets.forEach(sheet => {
                    const clone = sheet.cloneNode(true);
                    clone.style.removeProperty('border-color');
                    out.appendChild(clone);
                });
            }
        }

        async function ensurePreviewSyncedBeforePrint() {
            if (pendingMarkupDirty) {
                clearTimeout(markupDebounceTimer);
                const val = document.getElementById('quotation_markup_input')?.value ?? '0';
                await updateQuotationMarkup(val);
            } else if (inFlightPreviewPromise) {
                await inFlightPreviewPromise;
            }
        }

        async function studioMarkPrintedIfReady(printedKeys) {
            const alreadyPrinted = @json($isPrinted);
            if (alreadyPrinted || !printedKeys.length) return;
            try {
                await fetch(`{{ route('bills.mark-printed', $bill) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        doc_type: printedKeys.join(','),
                        copies: document.getElementById('studio_copies')?.value || 1,
                    })
                });
            } catch (e) { console.warn('Could not mark printed', e); }
        }

        async function studioPrintNow() {
            await ensurePreviewSyncedBeforePrint();
            const printedKeys = getSelectedPrintSequenceKeys();
            if (!printedKeys.length) {
                alert('Please select at least one document or enable Quotation before printing.');
                return;
            }
            rebuildPrintOutput();
            window.print();
            studioMarkPrintedIfReady(printedKeys);
        }

        async function studioDownloadPdf() {
            await ensurePreviewSyncedBeforePrint();
            const printedKeys = getSelectedPrintSequenceKeys();
            if (!printedKeys.length) {
                alert('Please select at least one document or enable Quotation before exporting.');
                return;
            }
            rebuildPrintOutput();
            const origTitle = document.title;
            const cleanComp = studioState.billingCompanyName.replace(/[^A-Za-z0-9_-]+/g, '_');
            const suffix = printedKeys.length === 1 ? printedKeys[0] : `${printedKeys.length}_documents`;
            document.title = `${cleanComp}_${studioState.billNumber}_${suffix}`;
            window.print();
            document.title = origTitle;
            studioMarkPrintedIfReady(printedKeys);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const copiesEl = document.getElementById('studio_copies');
            if (copiesEl) copiesEl.addEventListener('change', rebuildPrintOutput);
            syncStudioButtonsUI();
            updatePageLayout();
            applyMarginSliders(false);
            applyFontSettings();
            rebuildPrintOutput();
            if (@json($autoPrint) && !@json($printBlocked)) {
                setTimeout(() => studioPrintNow(), 350);
            }
        });
    </script>
</body>
</html>
