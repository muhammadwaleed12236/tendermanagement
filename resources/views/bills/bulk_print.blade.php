<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bulk Print Queue ({{ $preparedDocs->count() }} Invoices)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600;700&family=Carlito:wght@400;700&family=Inter:wght@400;500;600;700;800;900&family=Lora:wght@400;600;700&family=Open+Sans:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&family=Poppins:wght@300;400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />
    <style>
        @page { size: A4 portrait; margin: 6mm 8mm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #e6effa;
            color: #0e2443;
            padding: 18px;
        }
        .no-print {
            max-width: 880px;
            margin: 0 auto 16px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            border: 2px solid #ffffff;
            border-radius: 14px;
            padding: 12px 18px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.22);
        }
        .invoice-page-break {
            max-width: 860px;
            margin: 0 auto 24px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.10);
            overflow: hidden;
            page-break-after: always;
            break-after: page;
        }
        .invoice-page-break:last-child {
            page-break-after: auto;
            break-after: auto;
        }
        @include('bills.partials.invoice_templates_css')
        @include('bills.partials.company_original_templates_css')
        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .invoice-page-break {
                max-width: 100%;
                margin: 0;
                border: none;
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body class="{{ $printMode === 'body_only' ? 'body-only-mode' : '' }} {{ $showStamp ? 'show-stamp-mode' : '' }}">
    <div class="no-print">
        <div style="display:flex;align-items:center;gap:10px;font-weight:800;font-size:15px;">
            <i class="fa-solid fa-layer-group"></i>
            <span>Bulk Print Sheets &mdash; {{ $preparedDocs->count() }} Invoices Selected</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            <a href="{{ route('bills.ready-to-print') }}" style="padding:7px 14px;border-radius:8px;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.45);color:#fff;font-size:12px;font-weight:700;text-decoration:none;">&larr; Queue</a>
            <button type="button" onclick="confirmAndPrintBulk()" style="padding:8px 16px;border-radius:8px;background:#FF9800;border:1px solid #fff;color:#fff;font-size:12.5px;font-weight:800;cursor:pointer;">
                <i class="fa-solid fa-print mr-1"></i> Print All &amp; Mark Printed
            </button>
        </div>
    </div>

    @foreach($preparedDocs as $doc)
        @php
            $bill = $doc['bill'];
            $company = $doc['company'];
            $resolution = $doc['resolution'];
            $taxSummary = $doc['taxSummary'] ?? [];
            $calculatedItems = $doc['calculatedItems'] ?? [];
            $docTitle = $doc['docTitle'] ?? 'BILL / INVOICE';
        @endphp
        <div class="invoice-page-break" data-bill-id="{{ $bill->id }}">
            @if(!empty($resolution['is_original_company_template']))
                @include('bills.partials.company_original_templates', $doc)
            @else
                @include('bills.partials.invoice_template_body', $doc)
            @endif
        </div>
    @endforeach

    <script>
        async function confirmAndPrintBulk() {
            window.print();
            const ids = Array.from(document.querySelectorAll('.invoice-page-break')).map(el => el.dataset.billId);
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            for (const id of ids) {
                try {
                    await fetch(`/bills/${id}/mark-printed`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ doc_type: 'invoice', copies: 1 })
                    });
                } catch (e) { console.warn('Mark printed failed for bill ' + id, e); }
            }
        }
    </script>
</body>
</html>
