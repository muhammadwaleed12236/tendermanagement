<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $activeDocMeta['label'] ?? 'Document' }} #{{ $bill->bill_number }} — Print Preview Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600;700&family=Carlito:wght@400;700&family=Inter:wght@400;500;600;700;800&family=Lora:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;600;700&family=Poppins:wght@300;400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style id="studio-dynamic-page-style">
        @page {
            size: A4 {{ ($activeDocMeta['orientation'] ?? 'portrait') === 'landscape' ? 'landscape' : 'portrait' }};
            margin: 6mm 8mm;
        }
    </style>

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }

        /* ================= PRINT PREVIEW STUDIO CHROME ================= */
        .studio-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .studio-crumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 3px;
        }
        .studio-crumb a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 700;
        }
        .studio-crumb a:hover { text-decoration: underline; }
        .studio-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .studio-title {
            margin: 0;
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .studio-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .studio-badge.pol {
            background: #ecfeff;
            color: #0e7490;
            border-color: #a5f3fc;
        }
        .studio-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .btn-studio-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
            transition: background 0.15s;
        }
        .btn-studio-print:hover { background: #1e293b; }
        .btn-studio-pdf {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-studio-pdf:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        /* 3-Column Studio Workspace */
        .studio-workspace {
            max-width: 1520px;
            margin: 0 auto;
            padding: 20px 24px 36px;
            display: grid;
            grid-template-columns: 248px minmax(0, 1fr) 264px;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 1200px) {
            .studio-workspace {
                grid-template-columns: 220px minmax(0, 1fr) 236px;
                gap: 14px;
                padding: 14px;
            }
        }
        @media (max-width: 980px) {
            .studio-workspace {
                grid-template-columns: 1fr;
            }
        }

        .studio-panel-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
            position: sticky;
            top: 84px;
        }
        .studio-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .studio-card-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #475569;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Left Doc Buttons */
        .doc-btn-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .doc-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 9px 11px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            text-align: left;
            transition: all 0.14s;
        }
        .doc-btn:hover {
            border-color: #93c5fd;
            background: #f8fafc;
        }
        .doc-btn.active {
            background: #eff6ff;
            border-color: #2563eb;
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 0 0 1px #2563eb;
        }
        .doc-btn-check {
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: #2563eb;
            color: #ffffff;
            font-size: 10px;
            display: none;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .doc-btn.active .doc-btn-check { display: inline-flex; }

        /* Print Settings Controls */
        .settings-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 10px;
        }
        .setting-field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 4px;
        }
        .setting-select {
            width: 100%;
            height: 36px;
            padding: 0 10px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            cursor: pointer;
        }
        .setting-select option {
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.5;
        }
        @supports (appearance: base-select) {
            select.setting-select {
                appearance: base-select !important;
                align-items: center;
                gap: 6px;
            }
            select.setting-select::picker(select) {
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
            select.setting-select option {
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
            select.setting-select option::checkmark { display: none; }
            select.setting-select option:hover,
            select.setting-select option:focus { background: #EFF6FF; color: #0052B4; }
            select.setting-select option:checked { background: #0866D9; color: #FFFFFF; font-weight: 700; }
            select.setting-select::picker-icon { color: #0B2863; font-size: 10px; margin-left: auto; }
        }
        .setting-select:focus { border-color: #2563eb; }
        .lh-seg {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 9px;
            gap: 3px;
            margin-top: 8px;
        }
        .lh-seg button {
            border: none;
            background: transparent;
            padding: 6px 6px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
        }
        .lh-seg button.active {
            background: #0f172a;
            color: #ffffff;
        }
        .stamp-toggle-row {
            margin-top: 10px;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
        }
        .stamp-toggle-row input {
            width: 15px;
            height: 15px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        /* Center Live Preview Canvas */
        .preview-stage {
            background: #e2e8f0;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 22px;
            min-height: 780px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        .preview-meta-strip {
            width: 100%;
            max-width: 820px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
        }
        .preview-meta-strip.landscape { max-width: 1040px; }
        .studio-paper {
            width: 100%;
            max-width: 810px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12);
            border-radius: 4px;
            overflow: hidden;
            transition: opacity 0.15s ease, max-width 0.2s ease;
        }
        .studio-paper.landscape { max-width: 1040px; }
        .studio-paper.loading { opacity: 0.45; }

        /* Right Sidebar Companies */
        .company-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 360px;
            overflow-y: auto;
            padding-right: 2px;
        }
        .co-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            text-align: left;
            cursor: pointer;
            transition: all 0.14s;
        }
        .co-btn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }
        .co-btn.active {
            background: #f8fafc;
            border-color: #0f172a;
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 0 0 1px #0f172a;
        }
        .co-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #cbd5e1;
            flex-shrink: 0;
        }
        .co-btn.active .co-dot {
            background: #16a34a;
            box-shadow: 0 0 0 3px #dcfce7;
        }
        .co-name {
            flex: 1;
            line-height: 1.25;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .co-bill-tag {
            font-size: 9px;
            font-weight: 800;
            padding: 2px 5px;
            border-radius: 5px;
            background: #dbeafe;
            color: #1d4ed8;
            flex-shrink: 0;
        }

        /* Include Quotation Switch */
        .switch-row {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            cursor: pointer;
        }
        .switch-track {
            position: relative;
            width: 38px;
            height: 22px;
            background: #cbd5e1;
            border-radius: 999px;
            transition: background 0.18s;
            flex-shrink: 0;
        }
        .switch-track::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: #ffffff;
            transition: transform 0.18s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
        }
        #include_quotation_toggle:checked + .switch-track {
            background: #0f172a;
        }
        #include_quotation_toggle:checked + .switch-track::after {
            transform: translateX(16px);
        }

        .markup-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 5px;
            margin-top: 10px;
        }
        .markup-pill {
            padding: 5px 4px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 7px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            text-align: center;
        }
        .markup-pill.active {
            background: #eff6ff;
            border-color: #2563eb;
            color: #1d4ed8;
        }
        .btn-preview-quotation {
            width: 100%;
            margin-top: 10px;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.14s;
        }
        .btn-preview-quotation:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }
        .btn-preview-quotation.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .pol-notice-card {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 11px 12px;
            font-size: 11.5px;
            color: #166534;
            line-height: 1.45;
        }

        @include('bills.partials.invoice_templates_css')
        @include('bills.partials.company_original_templates_css')

        /* Hidden screen print container */
        #print-output-area { display: none; }
        .print-page-item {
            width: 100%;
            background: #ffffff;
        }
        .print-page-break {
            page-break-before: always;
            break-before: page;
        }

        @media print {
            body { background: #ffffff !important; }
            #studio-ui { display: none !important; }
            #print-output-area { display: block !important; }
        }
    </style>
</head>
<body class="{{ $printMode === 'body_only' ? 'body-only-mode' : '' }} {{ $showStamp ? 'show-stamp-mode' : '' }}">

<div id="studio-ui">
    <!-- TOP HEADER BAR -->
    <header class="studio-header">
        <div>
            <div class="studio-crumb">
                <a href="{{ route('bills.show', $bill) }}">&larr; Back to Bills</a>
                <span>/</span>
                <span>Print Preview Studio</span>
            </div>
            <div class="studio-title-row">
                <h1 class="studio-title" id="studio_main_title">
                    {{ $activeDocMeta['label'] ?? 'Document' }} #{{ $bill->bill_number }} — Print &amp; Export View
                </h1>
                <span class="studio-badge {{ $isAlMehran ? 'pol' : '' }}" id="studio_tax_badge">
                    {{ $isAlMehran ? 'Al-Mahran POL — Simple Bill Only' : ($resolution['tax']['label'] ?? 'Without Tax') }}
                </span>
            </div>
        </div>

        <div class="studio-actions">
            <button type="button" onclick="executeStudioPrint(false)" class="btn-studio-print">
                <span>Print Now</span>
            </button>
            <button type="button" onclick="executeStudioPrint(true)" class="btn-studio-pdf">
                <span>Download PDF</span>
            </button>
        </div>
    </header>

    <!-- 3-PANEL PRINT STUDIO -->
    <main class="studio-workspace">
        <!-- LEFT SIDEBAR: DOCUMENT TYPE & PRINT SETTINGS -->
        <aside class="studio-panel-stack">
            <section class="studio-card">
                <h2 class="studio-card-title">
                    <span>DOCUMENT TYPE</span>
                </h2>
                <div class="doc-btn-list" id="doc_type_list">
                    @foreach($availableDocs as $docOption)
                        <button type="button"
                                class="doc-btn {{ $activeDocKey === $docOption['key'] ? 'active' : '' }}"
                                data-doc-key="{{ $docOption['key'] }}"
                                data-orientation="{{ $docOption['orientation'] }}"
                                onclick="switchDocument('{{ $docOption['key'] }}')">
                            <span>{{ $docOption['label'] }}</span>
                            <span class="doc-btn-check">&#10003;</span>
                        </button>
                    @endforeach
                </div>
            </section>

            <section class="studio-card">
                <h2 class="studio-card-title">PRINT SETTINGS</h2>

                <div class="settings-grid-2">
                    <div class="setting-field">
                        <label for="setting_copies">Copies</label>
                        <select id="setting_copies" class="setting-select" onchange="rebuildPrintOutput()">
                            @for($c = 1; $c <= 10; $c++)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="setting-field">
                        <label for="setting_page_size">Page Size</label>
                        <select id="setting_page_size" class="setting-select" onchange="updatePageRules()">
                            <option value="A4" selected>A4</option>
                            <option value="Letter">Letter</option>
                            <option value="Legal">Legal</option>
                        </select>
                    </div>
                </div>

                <div class="setting-field" style="margin-bottom: 6px;">
                    <label for="setting_orientation">Orientation</label>
                    <select id="setting_orientation" class="setting-select" onchange="updatePageRules()">
                        <option value="auto" selected>Auto ({{ ucfirst($activeDocMeta['orientation'] ?? 'portrait') }})</option>
                        <option value="portrait">Portrait</option>
                        <option value="landscape">Landscape</option>
                    </select>
                </div>

                <div class="setting-field">
                    <label>Letterhead Mode</label>
                    <div class="lh-seg">
                        <button type="button" id="lh_btn_letterhead" class="{{ $printMode === 'letterhead' ? 'active' : '' }}" onclick="setStudioPrintMode('letterhead')">With Letterhead</button>
                        <button type="button" id="lh_btn_body_only" class="{{ $printMode === 'body_only' ? 'active' : '' }}" onclick="setStudioPrintMode('body_only')">Body Only</button>
                    </div>
                </div>

                <label class="stamp-toggle-row" for="studio_stamp_toggle">
                    <span>Add Stamp &amp; Signature</span>
                    <input type="checkbox" id="studio_stamp_toggle" {{ $showStamp ? 'checked' : '' }} onchange="setStudioStamp(this.checked)">
                </label>
            </section>
        </aside>

        <!-- CENTER: LIVE DOCUMENT PREVIEW -->
        <section class="preview-stage">
            <div class="preview-meta-strip {{ ($activeDocMeta['orientation'] ?? 'portrait') === 'landscape' ? 'landscape' : '' }}" id="preview_meta_strip">
                <span id="preview_company_label">Template: <strong>{{ $vendorName }}</strong></span>
                <span id="preview_page_badge">A4 &bull; {{ ucfirst($activeDocMeta['orientation'] ?? 'portrait') }}</span>
            </div>
            <div class="studio-paper {{ ($activeDocMeta['orientation'] ?? 'portrait') === 'landscape' ? 'landscape' : '' }}" id="studio_preview_paper">
                {!! $initialPrimaryHtml !!}
            </div>
        </section>

        <!-- RIGHT SIDEBAR: QUOTATION SELECTOR -->
        <aside class="studio-panel-stack">
            <section class="studio-card">
                <h2 class="studio-card-title">
                    <span>QUOTATION</span>
                    <span style="font-size: 10px; font-weight: 700; color: #64748b;" id="quotation_rate_badge">+{{ number_format($markupPercent, 0) }}%</span>
                </h2>

                <div class="company-list" id="quotation_company_list">
                    @foreach($allCompanies as $co)
                        <button type="button"
                                class="co-btn {{ ($chosenCompany && $chosenCompany->id === $co->id) ? 'active' : '' }}"
                                data-company-id="{{ $co->id }}"
                                data-company-name="{{ $co->company_name }}"
                                onclick="selectQuotationCompany({{ $co->id }})">
                            <span class="co-dot"></span>
                            <span class="co-name" title="{{ $co->company_name }}">{{ $co->company_name }}</span>
                            @if($bill->company_id === $co->id)
                                <span class="co-bill-tag">BILL</span>
                            @endif
                        </button>
                    @endforeach
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:9px;padding:7px 10px;margin:8px 0;" title="Quotation Rate Markup vs Saved Bill">
                    <label for="studio_q_markup_input" style="font-size:11.5px;font-weight:800;color:#0b2863;white-space:nowrap;">Quotation Markup (%):</label>
                    <div style="display:inline-flex;align-items:center;gap:4px;background:#fff;border:1.5px solid #93c5fd;border-radius:7px;padding:3px 8px;">
                        <input type="number" id="studio_q_markup_input" step="0.01" min="0"
                               value="{{ number_format((float) $markupPercent, 2, '.', '') }}"
                               oninput="handleQuotationMarkupInput(this.value)"
                               onchange="setQuotationMarkup(this.value)"
                               style="width:64px;border:none;outline:none;text-align:right;font-size:12.5px;font-weight:800;color:#0b2863;background:transparent;">
                        <span style="font-size:12px;font-weight:800;color:#1e40af;">%</span>
                    </div>
                </div>

                <label class="switch-row" for="include_quotation_toggle">
                    <span style="font-size: 12px; font-weight: 700; color: #0f172a;">Include Quotation with Print</span>
                    <input type="checkbox" id="include_quotation_toggle" style="display: none;" onchange="rebuildPrintOutput()">
                    <span class="switch-track"></span>
                </label>

                <button type="button"
                        id="btn_preview_quotation"
                        class="btn-preview-quotation {{ $activeDocKey === 'quotation' ? 'active' : '' }}"
                        onclick="previewSelectedQuotation()">
                    Preview Quotation
                </button>
            </section>

            @if($isAlMehran)
                <div class="pol-notice-card">
                    <strong>Al-Mahran Gasoline Active:</strong> Tax regime locked to <strong>0% (No GST / No SST)</strong>. Only the <strong>Fuel / POL Bill</strong> document is enabled.
                </div>
            @endif
        </aside>
    </main>
</div>

<!-- PRINT / PDF CONTAINER -->
<div id="print-output-area"></div>

<script>
    const studioState = {
        billId: {{ (int) $bill->id }},
        billNumber: @json($bill->bill_number),
        docKey: @json($activeDocKey),
        autoOrientation: @json($activeDocMeta['orientation'] ?? 'portrait'),
        quotationCompanyId: {{ (int) ($chosenCompany?->id ?? $billCompany?->id ?? 1) }},
        markup: {{ (float) $markupPercent }},
        printMode: @json($printMode),
        stamp: {{ $showStamp ? 'true' : 'false' }},
        taxMode: @json(request()->query('tax_mode', '')),
        primaryHtml: @json($initialPrimaryHtml),
        quotationHtml: @json($initialQuotationHtml),
        docLabel: @json($activeDocMeta['label'] ?? 'Document'),
        companyName: @json($vendorName),
    };

    const previewEndpoint = @json(route('bills.preview-document', $bill));

    function resolveEffectiveOrientation() {
        const sel = document.getElementById('setting_orientation').value;
        return sel === 'auto' ? (studioState.autoOrientation || 'portrait') : sel;
    }

    function updatePageRules() {
        const size = document.getElementById('setting_page_size').value || 'A4';
        const orient = resolveEffectiveOrientation();
        const styleEl = document.getElementById('studio-dynamic-page-style');
        styleEl.textContent = `@page { size: ${size} ${orient}; margin: 6mm 8mm; }`;

        const paper = document.getElementById('studio_preview_paper');
        const meta = document.getElementById('preview_meta_strip');
        paper.classList.toggle('landscape', orient === 'landscape');
        meta.classList.toggle('landscape', orient === 'landscape');

        document.getElementById('preview_page_badge').textContent =
            `${size} \u2022 ${orient.charAt(0).toUpperCase() + orient.slice(1)}`;
    }

    function rebuildPrintOutput() {
        const copies = Math.max(1, parseInt(document.getElementById('setting_copies').value || '1', 10));
        const includeQuotation = document.getElementById('include_quotation_toggle').checked;
        const container = document.getElementById('print-output-area');

        let html = '';
        for (let i = 0; i < copies; i++) {
            const breakCls = i > 0 ? ' print-page-break' : '';
            html += `<div class="print-page-item${breakCls}">${studioState.primaryHtml}</div>`;
        }

        if (includeQuotation && studioState.docKey !== 'quotation' && studioState.quotationHtml) {
            html += `<div class="print-page-item print-page-break">${studioState.quotationHtml}</div>`;
        }

        container.innerHTML = html;
    }

    async function fetchPreview() {
        const paper = document.getElementById('studio_preview_paper');
        paper.classList.add('loading');

        const params = new URLSearchParams({
            doc: studioState.docKey,
            quotation_company_id: String(studioState.quotationCompanyId),
            markup: String(studioState.markup),
            print_mode: studioState.printMode,
            stamp: studioState.stamp ? '1' : '0',
        });
        if (studioState.taxMode) {
            params.set('tax_mode', studioState.taxMode);
        }

        try {
            const res = await fetch(`${previewEndpoint}?${params.toString()}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('Failed to load preview');
            const data = await res.json();

            studioState.primaryHtml = data.html;
            studioState.quotationHtml = data.quotation_html || '';
            studioState.autoOrientation = data.orientation || 'portrait';
            studioState.docLabel = data.doc_label || studioState.docLabel;
            studioState.companyName = data.company_name || studioState.companyName;

            paper.innerHTML = studioState.primaryHtml;

            document.getElementById('studio_main_title').textContent =
                `${studioState.docLabel} #${studioState.billNumber} — Print & Export View`;
            document.getElementById('preview_company_label').innerHTML =
                `Template: <strong>${escapeHtml(studioState.companyName)}</strong>`;

            const autoOpt = document.querySelector('#setting_orientation option[value="auto"]');
            if (autoOpt) {
                autoOpt.textContent = `Auto (${studioState.autoOrientation.charAt(0).toUpperCase() + studioState.autoOrientation.slice(1)})`;
            }

            updatePageRules();
            rebuildPrintOutput();
        } catch (err) {
            console.error(err);
        } finally {
            paper.classList.remove('loading');
        }
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str || '';
        return div.innerHTML;
    }

    function syncDocButtons() {
        document.querySelectorAll('#doc_type_list .doc-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.docKey === studioState.docKey);
        });
        const qBtn = document.getElementById('btn_preview_quotation');
        if (qBtn) qBtn.classList.toggle('active', studioState.docKey === 'quotation');
    }

    function switchDocument(docKey) {
        studioState.docKey = docKey;
        syncDocButtons();
        fetchPreview();
    }

    function selectQuotationCompany(companyId) {
        studioState.quotationCompanyId = companyId;
        document.querySelectorAll('#quotation_company_list .co-btn').forEach(btn => {
            btn.classList.toggle('active', Number(btn.dataset.companyId) === Number(companyId));
        });
        // Live-update preview if viewing quotation OR refresh attached quotation HTML cleanly
        fetchPreview();
    }

    let qMarkupTimer = null;
    function handleQuotationMarkupInput(val) {
        clearTimeout(qMarkupTimer);
        qMarkupTimer = setTimeout(() => setQuotationMarkup(val), 220);
    }

    function setQuotationMarkup(rawPct) {
        const pct = Math.max(0, parseFloat(rawPct === '' || rawPct === null ? '0' : rawPct) || 0);
        studioState.markup = pct;
        const badge = document.getElementById('quotation_rate_badge');
        if (badge) badge.textContent = `+${pct}%`;
        fetchPreview();
    }

    function previewSelectedQuotation() {
        studioState.docKey = 'quotation';
        syncDocButtons();
        fetchPreview();
    }

    function setStudioPrintMode(mode) {
        studioState.printMode = mode;
        document.body.classList.toggle('body-only-mode', mode === 'body_only');
        document.getElementById('lh_btn_letterhead').classList.toggle('active', mode === 'letterhead');
        document.getElementById('lh_btn_body_only').classList.toggle('active', mode === 'body_only');
        fetchPreview();
    }

    function setStudioStamp(enabled) {
        studioState.stamp = !!enabled;
        document.body.classList.toggle('show-stamp-mode', !!enabled);
        rebuildPrintOutput();
    }

    function executeStudioPrint(isPdfDownload) {
        updatePageRules();
        rebuildPrintOutput();
        const prevTitle = document.title;
        const safeCo = (studioState.companyName || 'Company').replace(/[^A-Za-z0-9_-]+/g, '_');
        const safeDoc = (studioState.docLabel || 'Document').replace(/[^A-Za-z0-9_-]+/g, '_');
        document.title = `Bill_${studioState.billNumber}_${safeDoc}_${safeCo}`;
        window.print();
        setTimeout(() => { document.title = prevTitle; }, 600);
    }

    document.addEventListener('DOMContentLoaded', () => {
        updatePageRules();
        rebuildPrintOutput();
    });
</script>
</body>
</html>
