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
    <style>
        @page { size: A4 portrait; margin: 6mm 8mm; }
        @page bulkPortrait { size: A4 portrait; margin: 6mm 8mm; }
        @page bulkLandscape { size: A4 landscape; margin: 6mm 8mm; }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 55%, #dcebfa 100%);
            color: #0b2863;
            min-height: 100vh;
            padding: 14px;
        }

        .studio-topbar {
            max-width: 1080px;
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

        .bp-controls-shell {
            max-width: 1080px;
            margin: 0 auto 18px;
            background: #ffffff;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.10);
            overflow: hidden;
        }

        .bp-controls-head {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #ffffff;
            padding: 10px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .bp-acc-list {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .bp-acc-item {
            border: 1.5px solid #BFDBFE;
            border-radius: 12px;
            background: #F8FBFF;
            overflow: hidden;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .bp-acc-item.is-open {
            border-color: #1565C0;
            background: #FFFFFF;
            box-shadow: 0 3px 12px rgba(21, 101, 192, 0.10);
        }

        .bp-acc-header {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 14px;
            background: #F5F9FF;
            border: none;
            cursor: pointer;
            text-align: left;
            color: #0B2863;
            transition: background 0.15s ease;
        }

        .bp-acc-item.is-open .bp-acc-header {
            background: #EFF6FF;
            border-bottom: 1.5px solid #BFDBFE;
        }

        .bp-acc-header:hover {
            background: #E8F2FF;
        }

        .bp-acc-body-wrap {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.24s ease;
        }

        .bp-acc-item.is-open .bp-acc-body-wrap {
            grid-template-rows: 1fr;
        }

        .bp-acc-body-inner {
            overflow: hidden;
        }

        .bp-acc-body {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .bp-ctrl-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            align-items: start;
        }

        @media (min-width: 780px) {
            .bp-ctrl-grid {
                grid-template-columns: minmax(0, 1.15fr) minmax(270px, 0.85fr);
            }
        }

        .bp-subpanel {
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            padding: 11px 12px;
        }

        .bp-sub-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #1E40AF;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .bp-doc-check-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 7px;
        }

        @media (min-width: 520px) {
            .bp-doc-check-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .bp-doc-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            color: #0F172A;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        .bp-doc-label:hover {
            border-color: #60A5FA;
            background: #F8FBFF;
        }

        .bp-doc-label.is-checked {
            border-color: #1565C0;
            background: #EFF6FF;
            color: #0B2863;
        }

        .bp-doc-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #0866D9;
            margin: 0;
            flex-shrink: 0;
            cursor: pointer;
        }

        .bp-switch-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            background: #FFFFFF;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            color: #0F172A;
        }

        .bp-switch-card.is-disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .bp-switch-track {
            width: 36px;
            height: 20px;
            border-radius: 999px;
            background: #CBD5E1;
            position: relative;
            flex-shrink: 0;
            transition: background 0.16s ease;
        }

        .bp-switch-track::after {
            content: '';
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #FFFFFF;
            top: 3px;
            left: 3px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            transition: transform 0.16s ease;
        }

        .bp-toggle-input:checked + .bp-switch-track {
            background: #0866D9;
        }

        .bp-toggle-input:checked + .bp-switch-track::after {
            transform: translateX(16px);
        }

        .bp-mode-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            background: #E2E8F0;
            padding: 4px;
            border-radius: 9px;
            border: 1px solid #CBD5E1;
        }

        .bp-mode-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 11.5px;
            font-weight: 800;
            padding: 6px 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        .bp-mode-btn.active {
            background: #0866D9;
            color: #FFFFFF;
            box-shadow: 0 1px 3px rgba(0, 82, 180, 0.25);
        }

        .bp-markup-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #EFF6FF;
            border: 1.5px solid #BFDBFE;
            border-radius: 8px;
            padding: 6px 10px;
            width: 100%;
            max-width: 100%;
        }

        .bp-markup-box {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: #FFFFFF;
            border: 1.5px solid #93C5FD;
            border-radius: 7px;
            padding: 3px 7px;
            flex-shrink: 0;
        }

        .bp-markup-box input {
            width: 54px;
            min-width: 0;
            border: none;
            outline: none;
            text-align: right;
            font-size: 12px;
            font-weight: 800;
            color: #0B2863;
            background: transparent;
        }

        .bp-summary-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            background: #FFFFFF;
            border: 1px solid #BFDBFE;
            color: #0B2863;
            white-space: nowrap;
        }

        .bp-sheet-stage {
            max-width: 1080px;
            margin: 0 auto 22px;
        }

        .bp-sheet-caption {
            max-width: 820px;
            margin: 0 auto 6px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid #93C5FD;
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
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
            overflow: hidden;
        }

        .invoice-page-break.is-landscape {
            max-width: 1080px;
        }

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

        .bp-empty-state {
            max-width: 820px;
            margin: 16px auto;
            background: #FFFFFF;
            border: 2px dashed #93C5FD;
            border-radius: 14px;
            padding: 36px 24px;
            text-align: center;
            color: #475569;
            font-size: 13.5px;
            font-weight: 700;
        }

        #bulk-print-output-area {
            display: none;
        }

        @include('bills.partials.invoice_templates_css')
        @include('bills.partials.company_original_templates_css')

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print,
            #bulk-preview-stage {
                display: none !important;
            }
            #bulk-print-output-area {
                display: block !important;
            }
            #bulk-print-output-area .invoice-page-break {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                min-height: auto !important;
                height: auto !important;
                overflow: visible !important;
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
        $docIcons = [
            'bill' => 'fa-solid fa-file-lines',
            'fuel_bill' => 'fa-solid fa-gas-pump',
            'sales_tax_invoice' => 'fa-solid fa-receipt',
            'sindh_sales_tax_invoice' => 'fa-solid fa-file-invoice-dollar',
            'delivery_challan' => 'fa-solid fa-truck',
            'work_completion' => 'fa-solid fa-certificate',
            'comparative_statement' => 'fa-solid fa-scale-balanced',
        ];
        $totalBillsCount = collect($companyGroups ?? [])->sum(fn ($g) => count($g['bills']));
    @endphp

    <!-- Top Bulk Print Studio Header -->
    <div class="studio-topbar no-print">
        <div>
            <div style="font-size:11px;font-weight:700;color:#DCEEFF;margin-bottom:3px;display:flex;align-items:center;gap:6px;">
                <a href="{{ route('dashboard') }}" style="color:#FFFFFF;text-decoration:none;"><i class="fa-solid fa-house" style="margin-right:4px;"></i>Dashboard</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.daily-report') }}" style="color:#FFFFFF;text-decoration:none;">Billing</a>
                <span>&rsaquo;</span>
                <a href="{{ route('bills.ready-to-print') }}" style="color:#FFFFFF;text-decoration:none;">Ready-to-Print Queue</a>
                <span>&rsaquo;</span>
                <span>Bulk Print Studio</span>
            </div>
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                <span style="width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;" aria-hidden="true">
                    <x-master-icon type="bulk_print" size="42" />
                </span>
                <h1 style="font-size:18px;font-weight:800;margin:0;">
                    Bulk Print Sheets &mdash; {{ count($companyGroups ?? []) }} {{ Str::plural('Company', count($companyGroups ?? [])) }} &bull; {{ $totalBillsCount }} {{ Str::plural('Bill', $totalBillsCount) }}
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
                    onclick="confirmAndPrintBulk()"
                    style="padding:8px 16px;border-radius:9px;background:#FF9800;border:1.5px solid #FFFFFF;color:#FFFFFF;font-size:12.5px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-print"></i>
                <span>Print All &amp; Mark Printed</span>
            </button>
        </div>
    </div>

    <!-- Company-Wise Expandable Document Controls -->
    <div class="bp-controls-shell no-print">
        <div class="bp-controls-head">
            <div style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.03em;">
                <i class="fa-solid fa-sliders"></i>
                <span>Company-Wise Document &amp; Print Controls</span>
            </div>
            <div style="display:flex;align-items:center;gap:6px;">
                <button type="button" onclick="toggleAllAccordions(true)"
                        style="padding:4px 10px;border-radius:7px;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.45);color:#FFFFFF;font-size:11px;font-weight:700;cursor:pointer;">
                    Expand All
                </button>
                <button type="button" onclick="toggleAllAccordions(false)"
                        style="padding:4px 10px;border-radius:7px;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.45);color:#FFFFFF;font-size:11px;font-weight:700;cursor:pointer;">
                    Collapse All
                </button>
            </div>
        </div>

        <div class="bp-acc-list">
            @foreach(($companyGroups ?? []) as $gIdx => $group)
                @php
                    $cid = (int) $group['company_id'];
                    $billCount = count($group['bills']);
                    $firstBill = $group['bills'][0] ?? null;
                    $isFirstOpen = ($gIdx === 0);
                    $billLabelText = $billCount === 1
                        ? ($firstBill['subject'] . ' • Bill #' . $firstBill['bill_number'])
                        : ($billCount . ' Bills Selected (' . collect($group['bills'])->map(fn ($b) => 'Bill #' . $b['bill_number'])->implode(', ') . ')');
                @endphp
                <div class="bp-acc-item {{ $isFirstOpen ? 'is-open' : '' }}" data-company-accordion="{{ $cid }}">
                    <button type="button"
                            class="bp-acc-header"
                            aria-expanded="{{ $isFirstOpen ? 'true' : 'false' }}"
                            onclick="toggleCompanyAccordion({{ $cid }})">
                        <div style="min-width:0;flex:1;">
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                                <span style="padding:2px 9px;border-radius:999px;background:#0866D9;color:#FFFFFF;font-size:10.5px;font-weight:800;">
                                    Company {{ $group['company_index'] }}
                                </span>
                                <span style="font-size:14px;font-weight:800;color:#0B2863;">
                                    {{ $group['company_name'] }}
                                </span>
                                <span style="font-size:12px;font-weight:700;color:#475569;">
                                    &mdash; {{ $billLabelText }}
                                </span>
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;flex-shrink:0;">
                            <span class="bp-summary-pill" id="pill_docs_{{ $cid }}">...</span>
                            <span class="bp-summary-pill" id="pill_mode_{{ $cid }}">Body Only</span>
                            <span class="bp-summary-pill" id="pill_stamp_{{ $cid }}">
                                {{ $group['has_stamp'] ? ($group['default_stamp'] ? 'Stamp ON' : 'Stamp OFF') : 'No Stamp' }}
                            </span>
                            <i class="fa-solid fa-chevron-down bp-acc-chevron"
                               style="margin-left:4px;font-size:12px;color:#0866D9;transition:transform 0.2s ease;{{ $isFirstOpen ? 'transform:rotate(180deg);' : '' }}"></i>
                        </div>
                    </button>

                    <div class="bp-acc-body-wrap">
                        <div class="bp-acc-body-inner">
                            <div class="bp-acc-body">
                                @if($billCount === 1 && $firstBill)
                                    @php $bid = (int) $firstBill['bill_id']; @endphp
                                    <div class="bp-ctrl-grid">
                                        <!-- Left: Tax-Validated Applicable Document Checkboxes -->
                                        <div class="bp-subpanel">
                                            <div class="bp-sub-title">
                                                <span><i class="fa-solid fa-file-lines" style="margin-right:5px;"></i>Document Type ({{ $firstBill['tax_label'] }})</span>
                                                <span style="font-size:10px;color:#475569;font-weight:700;">Bill #{{ $firstBill['bill_number'] }}</span>
                                            </div>
                                            <div class="bp-doc-check-grid">
                                                @foreach($firstBill['available_docs'] as $docOpt)
                                                    @php
                                                        $dKey = $docOpt['key'];
                                                        $isChecked = in_array($dKey, $firstBill['selected_docs'], true);
                                                    @endphp
                                                    <label class="bp-doc-label {{ $isChecked ? 'is-checked' : '' }}">
                                                        <input type="checkbox"
                                                               class="bp-doc-chk"
                                                               data-company-id="{{ $cid }}"
                                                               data-bill-id="{{ $bid }}"
                                                               data-doc-key="{{ $dKey }}"
                                                               {{ $isChecked ? 'checked' : '' }}
                                                               onchange="onDocCheckboxChange({{ $cid }}, {{ $bid }}, '{{ $dKey }}', this)">
                                                        <span>
                                                            <i class="{{ $docIcons[$dKey] ?? 'fa-solid fa-file-lines' }}" style="margin-right:5px;color:#0866D9;"></i>{{ $docOpt['label'] }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Right: Independent Quotation, Stamp & Print Mode Controls -->
                                        <div class="bp-subpanel" style="display:flex;flex-direction:column;gap:8px;">
                                            <label class="bp-switch-card" for="quote_toggle_{{ $cid }}_{{ $bid }}">
                                                <span><i class="fa-solid fa-file-invoice" style="margin-right:6px;color:#0866D9;"></i>Include Quotation with Print</span>
                                                <input type="checkbox"
                                                       id="quote_toggle_{{ $cid }}_{{ $bid }}"
                                                       class="bp-toggle-input"
                                                       style="display:none;"
                                                       {{ $firstBill['include_quotation'] ? 'checked' : '' }}
                                                       onchange="onQuotationToggle({{ $cid }}, {{ $bid }}, this.checked)">
                                                <span class="bp-switch-track"></span>
                                            </label>

                                            <div class="bp-markup-row">
                                                <label for="markup_input_{{ $cid }}_{{ $bid }}" style="font-size:11.5px;font-weight:800;color:#0B2863;">
                                                    Quotation Markup (%):
                                                </label>
                                                <div class="bp-markup-box">
                                                    <input type="number"
                                                           id="markup_input_{{ $cid }}_{{ $bid }}"
                                                           step="0.01"
                                                           min="0"
                                                           max="500"
                                                           value="{{ number_format((float) $firstBill['markup'], 2, '.', '') }}"
                                                           oninput="onMarkupInput({{ $cid }}, {{ $bid }}, this.value)">
                                                    <span style="font-size:11.5px;font-weight:800;color:#1E40AF;">%</span>
                                                </div>
                                            </div>

                                            <label class="bp-switch-card {{ !$group['has_stamp'] ? 'is-disabled' : '' }}" for="stamp_toggle_{{ $cid }}">
                                                <span>
                                                    <i class="fa-solid fa-stamp" style="margin-right:6px;color:#0866D9;"></i>Add Stamp &amp; Signature
                                                    @if(!$group['has_stamp'])
                                                        <small style="display:block;font-size:10px;color:#64748B;font-weight:600;">No stamp asset configured</small>
                                                    @endif
                                                </span>
                                                <input type="checkbox"
                                                       id="stamp_toggle_{{ $cid }}"
                                                       class="bp-toggle-input"
                                                       style="display:none;"
                                                       {{ !$group['has_stamp'] ? 'disabled' : '' }}
                                                       {{ $group['default_stamp'] ? 'checked' : '' }}
                                                       onchange="onStampToggle({{ $cid }}, this.checked)">
                                                <span class="bp-switch-track"></span>
                                            </label>

                                            <div>
                                                <div style="font-size:10.5px;font-weight:800;color:#334155;margin-bottom:4px;">Print Mode</div>
                                                <div class="bp-mode-grid">
                                                    <button type="button"
                                                            id="bp_mode_btn_{{ $cid }}_body_only"
                                                            onclick="onPrintModeChange({{ $cid }}, 'body_only')"
                                                            class="bp-mode-btn {{ $group['default_print_mode'] === 'body_only' ? 'active' : '' }}">
                                                        Body Only
                                                    </button>
                                                    <button type="button"
                                                            id="bp_mode_btn_{{ $cid }}_letterhead"
                                                            onclick="onPrintModeChange({{ $cid }}, 'letterhead')"
                                                            class="bp-mode-btn {{ $group['default_print_mode'] === 'letterhead' ? 'active' : '' }}">
                                                        With Letterhead
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- Company with 2+ Selected Bills: Shared Company Stamp/Print Mode + Per-Bill Validated Docs & Quotation -->
                                    <div class="bp-subpanel" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                                        <label class="bp-switch-card {{ !$group['has_stamp'] ? 'is-disabled' : '' }}" for="stamp_toggle_{{ $cid }}" style="min-width:240px;">
                                            <span>
                                                <i class="fa-solid fa-stamp" style="margin-right:6px;color:#0866D9;"></i>Add Stamp &amp; Signature
                                                @if(!$group['has_stamp'])
                                                    <small style="display:block;font-size:10px;color:#64748B;font-weight:600;">No stamp asset configured</small>
                                                @endif
                                            </span>
                                            <input type="checkbox"
                                                   id="stamp_toggle_{{ $cid }}"
                                                   class="bp-toggle-input"
                                                   style="display:none;"
                                                   {{ !$group['has_stamp'] ? 'disabled' : '' }}
                                                   {{ $group['default_stamp'] ? 'checked' : '' }}
                                                   onchange="onStampToggle({{ $cid }}, this.checked)">
                                            <span class="bp-switch-track"></span>
                                        </label>

                                        <div style="min-width:250px;">
                                            <div class="bp-mode-grid">
                                                <button type="button"
                                                        id="bp_mode_btn_{{ $cid }}_body_only"
                                                        onclick="onPrintModeChange({{ $cid }}, 'body_only')"
                                                        class="bp-mode-btn {{ $group['default_print_mode'] === 'body_only' ? 'active' : '' }}">
                                                    Body Only
                                                </button>
                                                <button type="button"
                                                        id="bp_mode_btn_{{ $cid }}_letterhead"
                                                        onclick="onPrintModeChange({{ $cid }}, 'letterhead')"
                                                        class="bp-mode-btn {{ $group['default_print_mode'] === 'letterhead' ? 'active' : '' }}">
                                                    With Letterhead
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    @foreach($group['bills'] as $bItem)
                                        @php $bid = (int) $bItem['bill_id']; @endphp
                                        <div class="bp-subpanel" style="background:#FFFFFF;">
                                            <div class="bp-sub-title" style="border-bottom:1px solid #E2E8F0;padding-bottom:6px;margin-bottom:10px;">
                                                <span><i class="fa-solid fa-file-invoice-dollar" style="margin-right:5px;"></i>{{ $bItem['subject'] }} &mdash; Bill #{{ $bItem['bill_number'] }}</span>
                                                <span style="padding:2px 8px;border-radius:999px;background:#EFF6FF;color:#0B2863;font-size:10px;font-weight:800;">{{ $bItem['tax_label'] }}</span>
                                            </div>
                                            <div class="bp-ctrl-grid">
                                                <div class="bp-doc-check-grid">
                                                    @foreach($bItem['available_docs'] as $docOpt)
                                                        @php
                                                            $dKey = $docOpt['key'];
                                                            $isChecked = in_array($dKey, $bItem['selected_docs'], true);
                                                        @endphp
                                                        <label class="bp-doc-label {{ $isChecked ? 'is-checked' : '' }}">
                                                            <input type="checkbox"
                                                                   class="bp-doc-chk"
                                                                   data-company-id="{{ $cid }}"
                                                                   data-bill-id="{{ $bid }}"
                                                                   data-doc-key="{{ $dKey }}"
                                                                   {{ $isChecked ? 'checked' : '' }}
                                                                   onchange="onDocCheckboxChange({{ $cid }}, {{ $bid }}, '{{ $dKey }}', this)">
                                                            <span>
                                                                <i class="{{ $docIcons[$dKey] ?? 'fa-solid fa-file-lines' }}" style="margin-right:5px;color:#0866D9;"></i>{{ $docOpt['label'] }}
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>

                                                <div style="display:flex;flex-direction:column;gap:8px;">
                                                    <label class="bp-switch-card" for="quote_toggle_{{ $cid }}_{{ $bid }}">
                                                        <span><i class="fa-solid fa-file-invoice" style="margin-right:6px;color:#0866D9;"></i>Include Quotation with Print</span>
                                                        <input type="checkbox"
                                                               id="quote_toggle_{{ $cid }}_{{ $bid }}"
                                                               class="bp-toggle-input"
                                                               style="display:none;"
                                                               {{ $bItem['include_quotation'] ? 'checked' : '' }}
                                                               onchange="onQuotationToggle({{ $cid }}, {{ $bid }}, this.checked)">
                                                        <span class="bp-switch-track"></span>
                                                    </label>

                                                    <div class="bp-markup-row">
                                                        <label for="markup_input_{{ $cid }}_{{ $bid }}" style="font-size:11.5px;font-weight:800;color:#0B2863;">
                                                            Quotation Markup (%):
                                                        </label>
                                                        <div class="bp-markup-box">
                                                            <input type="number"
                                                                   id="markup_input_{{ $cid }}_{{ $bid }}"
                                                                   step="0.01"
                                                                   min="0"
                                                                   max="500"
                                                                   value="{{ number_format((float) $bItem['markup'], 2, '.', '') }}"
                                                                   oninput="onMarkupInput({{ $cid }}, {{ $bid }}, this.value)">
                                                            <span style="font-size:11.5px;font-weight:800;color:#1E40AF;">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- On-Screen Ordered Sheet Stack -->
    <div id="bulk-preview-stage" class="no-print">
        @foreach(($orderedSheets ?? []) as $sIdx => $sheet)
            @php
                $isLand = ($sheet['orientation'] ?? 'portrait') === 'landscape';
                $isWp = !empty($sheet['is_white_paper']);
                $isBodyOnly = ($sheet['print_mode'] ?? 'body_only') === 'body_only';
                $isStampOn = !empty($sheet['stamp']);
                $m = $sheet['margins'] ?? ['top' => 170, 'bottom' => 98, 'side' => 45];
            @endphp
            <div class="bp-sheet-stage">
                <div class="bp-sheet-caption {{ $isLand ? 'is-landscape-cap' : '' }}">
                    <span>
                        <span style="background:#0866D9;color:#FFF;padding:2px 7px;border-radius:999px;font-size:10px;margin-right:6px;">Sheet {{ $sIdx + 1 }} of {{ count($orderedSheets) }}</span>
                        {{ $sheet['company_name'] }} &mdash; {{ $sheet['doc_label'] }} (Bill #{{ $sheet['bill_number'] }})
                    </span>
                    <span style="display:inline-flex;gap:6px;font-size:10.5px;">
                        <span style="background:#EFF6FF;border:1px solid #BFDBFE;padding:2px 7px;border-radius:999px;">{{ $isBodyOnly ? 'Body Only' : 'With Letterhead' }}</span>
                        <span style="background:#F8FAFC;border:1px solid #CBD5E1;padding:2px 7px;border-radius:999px;">{{ $isStampOn ? 'Stamp ON' : 'Stamp OFF' }}</span>
                    </span>
                </div>
                <div class="invoice-page-break {{ $isLand ? 'is-landscape' : '' }} {{ $isWp ? 'is-white-paper' : '' }} {{ $isBodyOnly ? 'body-only-mode' : '' }} {{ $isStampOn ? 'show-stamp-mode' : '' }}"
                     style="--studio-top-m:{{ (int) $m['top'] }}px;--studio-bot-m:{{ (int) $m['bottom'] }}px;--studio-side-m:{{ (int) $m['side'] }}px;">
                    {!! $sheet['html'] !!}
                </div>
            </div>
        @endforeach
    </div>

    <!-- Dedicated Print Output Area (Server-Validated & Page-Break Clean) -->
    <div id="bulk-print-output-area"></div>

    @php
        $bulkGroupsJs = collect($companyGroups ?? [])->map(function ($g) {
            return [
                'company_id' => $g['company_id'],
                'company_name' => $g['company_name'],
                'has_stamp' => $g['has_stamp'],
                'print_mode' => $g['default_print_mode'],
                'stamp' => $g['default_stamp'],
                'margins' => $g['margins'],
                'bills' => collect($g['bills'])->map(function ($b) {
                    return [
                        'bill_id' => $b['bill_id'],
                        'bill_number' => $b['bill_number'],
                        'is_printed' => $b['is_printed'],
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
        let markupTimers = {};
        let isRefreshingServer = false;

        function findCompanyState(companyId) {
            return bulkGroups.find(g => Number(g.company_id) === Number(companyId));
        }

        function findBillState(companyId, billId) {
            const g = findCompanyState(companyId);
            if (!g) return null;
            return g.bills.find(b => Number(b.bill_id) === Number(billId)) || null;
        }

        function toggleCompanyAccordion(companyId) {
            const item = document.querySelector(`.bp-acc-item[data-company-accordion="${companyId}"]`);
            if (!item) return;
            const willOpen = !item.classList.contains('is-open');
            item.classList.toggle('is-open', willOpen);
            const btn = item.querySelector('.bp-acc-header');
            if (btn) btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            const chev = item.querySelector('.bp-acc-chevron');
            if (chev) chev.style.transform = willOpen ? 'rotate(180deg)' : 'rotate(0deg)';
        }

        function toggleAllAccordions(expand) {
            document.querySelectorAll('.bp-acc-item[data-company-accordion]').forEach(item => {
                item.classList.toggle('is-open', expand);
                const btn = item.querySelector('.bp-acc-header');
                if (btn) btn.setAttribute('aria-expanded', expand ? 'true' : 'false');
                const chev = item.querySelector('.bp-acc-chevron');
                if (chev) chev.style.transform = expand ? 'rotate(180deg)' : 'rotate(0deg)';
            });
        }

        function onDocCheckboxChange(companyId, billId, docKey, inputEl) {
            const b = findBillState(companyId, billId);
            if (!b) return;
            const next = new Set(b.selected_docs);
            if (inputEl.checked) next.add(docKey);
            else next.delete(docKey);
            b.selected_docs = b.available_order.filter(k => next.has(k));
            inputEl.closest('.bp-doc-label')?.classList.toggle('is-checked', inputEl.checked);
            refreshBulkUIAndSheets();
        }

        function onQuotationToggle(companyId, billId, checked) {
            const b = findBillState(companyId, billId);
            if (!b) return;
            b.include_quotation = Boolean(checked);
            refreshBulkUIAndSheets();
        }

        function onStampToggle(companyId, checked) {
            const g = findCompanyState(companyId);
            if (!g || !g.has_stamp) return;
            g.stamp = Boolean(checked);
            refreshBulkUIAndSheets();
        }

        function onPrintModeChange(companyId, mode) {
            const g = findCompanyState(companyId);
            if (!g) return;
            g.print_mode = mode === 'letterhead' ? 'letterhead' : 'body_only';
            document.getElementById(`bp_mode_btn_${companyId}_body_only`)?.classList.toggle('active', g.print_mode === 'body_only');
            document.getElementById(`bp_mode_btn_${companyId}_letterhead`)?.classList.toggle('active', g.print_mode === 'letterhead');
            refreshBulkUIAndSheets();
        }

        function onMarkupInput(companyId, billId, val) {
            const b = findBillState(companyId, billId);
            if (!b) return;
            b.markup = Math.max(0, Math.min(500, parseFloat(val === '' ? '0' : val) || 0));
            const timerKey = `${companyId}_${billId}`;
            clearTimeout(markupTimers[timerKey]);
            markupTimers[timerKey] = setTimeout(() => {
                syncQuotationsWithServer();
            }, 260);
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
                    bills: billsMap,
                };
            });
            return { ids: orderedBillIds, selections };
        }

        function computeClientSheetsSequence() {
            const sheets = [];
            bulkGroups.forEach(g => {
                const m = g.margins || { top: 170, bottom: 98, side: 45 };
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
                            html: d.html,
                        });
                    });

                    if (b.include_quotation && cat.quotation) {
                        sheets.push({
                            bill_id: b.bill_id,
                            company_id: g.company_id,
                            company_name: g.company_name,
                            bill_number: b.bill_number,
                            doc_key: 'quotation',
                            doc_label: 'Quotation',
                            print_mode: g.print_mode,
                            stamp: g.has_stamp && g.stamp,
                            orientation: cat.quotation.orientation || 'portrait',
                            is_white_paper: false,
                            margins: m,
                            html: cat.quotation.html,
                        });
                    }
                });
            });
            return sheets;
        }

        function updateAccordionSummaryPills(totalSheets) {
            bulkGroups.forEach(g => {
                let docCount = 0;
                let quoteCount = 0;
                g.bills.forEach(b => {
                    docCount += b.selected_docs.length;
                    if (b.include_quotation) quoteCount++;
                });
                const docsPill = document.getElementById(`pill_docs_${g.company_id}`);
                if (docsPill) {
                    const qText = quoteCount > 0 ? (g.bills.length === 1 ? ' + Quote' : ` + ${quoteCount} Quote${quoteCount > 1 ? 's' : ''}`) : '';
                    docsPill.textContent = `${docCount} Doc${docCount === 1 ? '' : 's'}${qText}`;
                }
                const modePill = document.getElementById(`pill_mode_${g.company_id}`);
                if (modePill) {
                    modePill.textContent = g.print_mode === 'letterhead' ? 'With Letterhead' : 'Body Only';
                }
                const stampPill = document.getElementById(`pill_stamp_${g.company_id}`);
                if (stampPill) {
                    stampPill.textContent = !g.has_stamp ? 'No Stamp' : (g.stamp ? 'Stamp ON' : 'Stamp OFF');
                }
            });

            const totalBadge = document.getElementById('bulk_total_sheets_badge');
            if (totalBadge) {
                totalBadge.textContent = `${totalSheets} Sheet${totalSheets === 1 ? '' : 's'} Ready`;
            }

            const printBtn = document.getElementById('btn_bulk_print_all');
            if (printBtn) {
                printBtn.disabled = totalSheets === 0;
                printBtn.style.opacity = totalSheets === 0 ? '0.55' : '1';
                printBtn.style.cursor = totalSheets === 0 ? 'not-allowed' : 'pointer';
            }
        }

        function renderSheetsIntoContainers(sheets) {
            const stage = document.getElementById('bulk-preview-stage');
            const printArea = document.getElementById('bulk-print-output-area');
            if (!stage || !printArea) return;

            if (!sheets.length) {
                stage.innerHTML = '<div class="bp-empty-state"><i class="fa-solid fa-file-excel" style="margin-right:8px;color:#0866D9;"></i>No documents selected. Select at least one document type or enable Quotation in any company panel above.</div>';
                printArea.innerHTML = '';
                return;
            }

            const total = sheets.length;
            let previewHtml = '';
            let printHtml = '';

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
                    <div class="bp-sheet-stage">
                        <div class="bp-sheet-caption ${isLand ? 'is-landscape-cap' : ''}">
                            <span>
                                <span style="background:#0866D9;color:#FFF;padding:2px 7px;border-radius:999px;font-size:10px;margin-right:6px;">Sheet ${idx + 1} of ${total}</span>
                                ${escapeHtml(s.company_name)} &mdash; ${escapeHtml(s.doc_label)} (Bill #${escapeHtml(s.bill_number)})
                            </span>
                            <span style="display:inline-flex;gap:6px;font-size:10.5px;">
                                <span style="background:#EFF6FF;border:1px solid #BFDBFE;padding:2px 7px;border-radius:999px;">${isBodyOnly ? 'Body Only' : 'With Letterhead'}</span>
                                <span style="background:#F8FAFC;border:1px solid #CBD5E1;padding:2px 7px;border-radius:999px;">${isStampOn ? 'Stamp ON' : 'Stamp OFF'}</span>
                            </span>
                        </div>
                        <div class="${sheetClasses}" style="${inlineStyle}">
                            ${s.html}
                        </div>
                    </div>
                `;

                printHtml += `
                    <div class="${sheetClasses}" data-bill-id="${s.bill_id}" data-doc-key="${escapeHtml(s.doc_key)}" style="${inlineStyle}">
                        ${s.html}
                    </div>
                `;
            });

            stage.innerHTML = previewHtml;
            printArea.innerHTML = printHtml;
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function refreshBulkUIAndSheets() {
            const sheets = computeClientSheetsSequence();
            updateAccordionSummaryPills(sheets.length);
            renderSheetsIntoContainers(sheets);
        }

        async function syncQuotationsWithServer() {
            try {
                isRefreshingServer = true;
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
                    refreshBulkUIAndSheets();
                }
            } catch (e) {
                console.warn('Unable to refresh quotation markup preview', e);
            } finally {
                isRefreshingServer = false;
            }
        }

        async function confirmAndPrintBulk() {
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

                updateAccordionSummaryPills(data.sheets.length);
                renderSheetsIntoContainers(data.sheets);

                window.print();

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
                const currentTotal = computeClientSheetsSequence().length;
                updateAccordionSummaryPills(currentTotal);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            refreshBulkUIAndSheets();
        });
    </script>
</body>
</html>
