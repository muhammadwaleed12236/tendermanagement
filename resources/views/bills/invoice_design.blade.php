<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resolution['template_name'] ?? ($templateOptions[$activeTemplate]['name'] ?? 'Commercial Invoice') }} - Bill # {{ $bill->bill_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@500;700;800&family=Poppins:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        @page { size: A4 portrait; margin: 6mm 8mm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #ecf2f8;
            color: #0e2443;
            padding: 20px;
            font-size: 13px;
        }

        /* Top Action Bar */
        .no-print {
            max-width: 900px;
            margin: 0 auto 18px auto;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border: 1px solid #d5e0ec;
        }
        .btn-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
        }
        .btn-primary { background: #1f62d6; color: #fff; box-shadow: 0 4px 12px rgba(31, 98, 214, 0.25); }
        .btn-primary:hover { background: #1851b4; }
        .btn-navy { background: #0e2443; color: #fff; }
        .btn-navy:hover { background: #163661; }
        .btn-outline { background: #fff; color: #334155; border: 1px solid #d5e0ec; }
        .btn-outline:hover { background: #f8fafc; border-color: #b7c9dd; }
        .select-pill {
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 8px;
            border: 1px solid #d5e0ec;
            background: #fff;
            color: #0e2443;
            cursor: pointer;
            outline: none;
        }
        .mode-toggle {
            display: inline-flex;
            background: #f4f7fb;
            padding: 3px;
            border-radius: 9px;
            border: 1px solid #d5e0ec;
            gap: 3px;
        }
        .mode-pill {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .mode-pill.active {
            background: #0e2443;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .stamp-checkbox-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 30px;
            padding: 0 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            font-size: 11px;
            font-weight: 800;
            color: #0e2443;
            cursor: pointer;
            user-select: none;
            transition: all 0.15s;
        }
        .stamp-checkbox-pill:hover {
            border-color: #93c5fd;
            background: #f8fafc;
        }
        .stamp-checkbox-pill.is-checked {
            background: #eef4ff;
            border-color: #1f62d6;
            color: #0e2443;
        }
        .stamp-checkbox-pill input[type="checkbox"] {
            width: 14px;
            height: 14px;
            margin: 0;
            accent-color: #1f62d6;
            cursor: pointer;
        }

        /* Invoice Paper Standard Container */
        .invoice-sheet {
            max-width: 860px;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0 10px 25px -5px rgba(14, 36, 67, 0.12), 0 8px 10px -6px rgba(14, 36, 67, 0.06);
            border: 1px solid #d5e0ec;
            border-radius: 6px;
            overflow: hidden;
            position: relative;
            min-height: 1100px;
        }
        body.body-only-mode .invoice-sheet {
            min-height: auto;
        }

        @include('bills.partials.invoice_templates_css')
        @include('bills.partials.company_original_templates_css')
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .invoice-sheet {
                box-shadow: none;
                border: none;
                width: 100%;
                max-width: 100%;
                min-height: auto;
            }
        }
    </style>
</head>
<body class="{{ ($printMode ?? 'letterhead') === 'body_only' ? 'body-only-mode' : '' }} {{ !empty($showStamp) ? 'show-stamp-mode' : '' }}">

    <!-- Top Action Bar (Live Controls for Company, Document Type, Tax Variant & Fallback) -->
    <div class="no-print">
        <div class="btn-group">
            <a href="{{ route('bills.show', $bill) }}" class="btn btn-outline">&larr; Back to Bill</a>
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Print Invoice
            </button>
            <div class="mode-toggle" title="Switch between With Letterhead and Without Letterhead">
                <button type="button" id="mode-btn-letterhead" onclick="setPrintMode('letterhead')" class="mode-pill {{ ($printMode ?? 'letterhead') === 'letterhead' ? 'active' : '' }}">
                    With Letterhead
                </button>
                <button type="button" id="mode-btn-body_only" onclick="setPrintMode('body_only')" class="mode-pill {{ ($printMode ?? 'letterhead') === 'body_only' ? 'active' : '' }}">
                    Without Letterhead
                </button>
            </div>
            @if(!empty($resolution['stamp']['available']))
                <label class="stamp-checkbox-pill {{ !empty($showStamp) ? 'is-checked' : '' }}"
                       id="stamp_checkbox_label"
                       for="toggle_stamp_checkbox"
                       title="Show or hide official company stamp and signature">
                    <input type="checkbox"
                           id="toggle_stamp_checkbox"
                           onchange="toggleStampMode(this.checked)"
                           {{ !empty($showStamp) ? 'checked' : '' }}>
                    <span>Add Stamp &amp; Signature</span>
                </label>
            @endif
            @if($company)
                <span style="font-size: 11px; font-weight: 700; padding: 5px 10px; border-radius: 6px; background: {{ !empty($resolution['is_original_company_template']) ? '#ecfdf5' : '#eff6ff' }}; color: {{ !empty($resolution['is_original_company_template']) ? '#065f46' : '#1e40af' }}; border: 1px solid {{ !empty($resolution['is_original_company_template']) ? '#a7f3d0' : '#bfdbfe' }};">
                    {{ $resolution['template_name'] }} &bull; {{ $resolution['tax']['label'] }}
                </span>
            @endif
        </div>

        <!-- Live Interactive Selectors -->
        <div class="btn-group">
            @if(!empty($resolution['is_original_company_template']) && count($resolution['available_documents'] ?? []) > 1)
                <div style="display: flex; align-items: center; gap: 5px;">
                    <span style="font-size: 11px; font-weight: 800; color: #475569;">DOC:</span>
                    <select onchange="changeDocType(this.value)" class="select-pill" style="border-color: #0d9488; color: #0f766e; background: #f0fdfa;">
                        <option value="invoice" {{ ($resolution['document_type'] ?? 'invoice') === 'invoice' ? 'selected' : '' }}>Invoice / Bill</option>
                        @if(in_array('sales_tax_invoice', $resolution['available_documents'], true))
                            <option value="sales_tax_invoice" {{ ($resolution['document_type'] ?? '') === 'sales_tax_invoice' ? 'selected' : '' }}>Sales Tax Invoice</option>
                        @endif
                        @if(in_array('delivery_challan', $resolution['available_documents'], true))
                            <option value="delivery_challan" {{ ($resolution['document_type'] ?? '') === 'delivery_challan' ? 'selected' : '' }}>Delivery Challan / Completion</option>
                        @endif
                    </select>
                </div>
            @endif

            <!-- Company Selector -->
            <div style="display: flex; align-items: center; gap: 5px;">
                <span style="font-size: 11px; font-weight: 800; color: #475569;">COMPANY:</span>
                <select onchange="changeCompany(this.value)" class="select-pill">
                    @foreach($allCompanies as $c)
                        <option value="{{ $c->id }}" {{ $company && $company->id == $c->id ? 'selected' : '' }}>
                            {{ $c->company_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Fallback Gallery Override (useful for newly added unmapped companies or custom override) -->
            <div style="display: flex; align-items: center; gap: 5px;">
                <span style="font-size: 11px; font-weight: 800; color: #475569;">{{ !empty($resolution['is_original_company_template']) ? 'THEME OVERRIDE:' : 'FALLBACK THEME:' }}</span>
                <select onchange="changeTemplate(this.value)" class="select-pill" style="border-color: #6366f1; color: #4338ca; background: #eef2ff;">
                    @if(!empty($resolution['is_original_company_template']))
                        <option value="" selected>Company Original Design</option>
                    @endif
                    @foreach($templateOptions as $k => $opt)
                        <option value="{{ $k }}" {{ empty($resolution['is_original_company_template']) && $activeTemplate === $k ? 'selected' : '' }}>
                            {{ $opt['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Rate Markup Selector -->
            <div style="display: flex; align-items: center; gap: 5px;">
                <span style="font-size: 11px; font-weight: 800; color: #475569;">RATE:</span>
                <select onchange="changeMarkup(this.value)" class="select-pill">
                    <option value="0" {{ $markupPercent == 0 ? 'selected' : '' }}>Original (0%)</option>
                    <option value="5" {{ $markupPercent == 5 ? 'selected' : '' }}>+5% Rate (Q2)</option>
                    <option value="8" {{ $markupPercent == 8 ? 'selected' : '' }}>+8% Rate (Q3)</option>
                </select>
            </div>
        </div>
    </div>

    @if(!empty($resolution['tax_warning']))
        <div class="no-print" style="background: #fffbeb; border-color: #fcd34d; color: #92400e; font-size: 12px; font-weight: 600;">
            <div>⚠️ {{ $resolution['tax_warning'] }}</div>
        </div>
    @endif

    <!-- ========================================================
         INVOICE SHEET (FIXED COMPANY ORIGINAL DESIGN OR FALLBACK)
         ======================================================== -->
    <div class="invoice-sheet">
        @if(!empty($resolution['is_original_company_template']))
            @include('bills.partials.company_original_templates')
        @else
            @include('bills.partials.invoice_template_body')
        @endif
    </div>

    <!-- Live Switching JavaScript -->
    <script>
        function changeTemplate(tpl) {
            const url = new URL(window.location.href);
            if (tpl) {
                url.searchParams.set('template', tpl);
            } else {
                url.searchParams.delete('template');
            }
            window.location.href = url.toString();
        }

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

        function changeMarkup(m) {
            const url = new URL(window.location.href);
            url.searchParams.set('markup', m);
            window.location.href = url.toString();
        }

        function setPrintMode(mode) {
            const isBodyOnly = mode === 'body_only';
            document.body.classList.toggle('body-only-mode', isBodyOnly);
            const lhBtn = document.getElementById('mode-btn-letterhead');
            const boBtn = document.getElementById('mode-btn-body_only');
            if (lhBtn) lhBtn.classList.toggle('active', !isBodyOnly);
            if (boBtn) boBtn.classList.toggle('active', isBodyOnly);

            const url = new URL(window.location.href);
            if (isBodyOnly) {
                url.searchParams.set('print_mode', 'body_only');
            } else {
                url.searchParams.delete('print_mode');
            }
            window.history.replaceState({}, '', url.toString());
        }

        function toggleStampMode(checked) {
            const isEnabled = Boolean(checked);
            document.body.classList.toggle('show-stamp-mode', isEnabled);
            const labelEl = document.getElementById('stamp_checkbox_label');
            if (labelEl) {
                labelEl.classList.toggle('is-checked', isEnabled);
            }
            const url = new URL(window.location.href);
            if (isEnabled) {
                url.searchParams.set('stamp', '1');
            } else {
                url.searchParams.delete('stamp');
            }
            window.history.replaceState({}, '', url.toString());
        }
    </script>
</body>
</html>
