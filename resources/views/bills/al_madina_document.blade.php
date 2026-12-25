<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $documentTitle ?? 'Document' }} - Bill # {{ $bill->bill_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            background: #e2e8f0;
            color: #000000;
            font-family: 'Myriad Pro', 'Open Sans', 'Segoe UI', Arial, sans-serif;
        }
        body { padding: 18px 22px 28px; }
        .no-print {
            max-width: 820px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .print-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 16px;
            border-radius: 8px;
            border: 1px solid #0e2443;
            background: #132c52;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .print-btn.secondary {
            background: #ffffff;
            color: #0e2443;
        }
        .doc-sheet {
            width: 820px;
            max-width: 100%;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
            border: 1px solid #cbd5e1;
        }
        body.body-only-mode .doc-sheet {
            padding-top: {{ (int) ($company?->body_top_margin ?? 170) }}px;
            padding-bottom: {{ (int) ($company?->body_bottom_margin ?? 98) }}px;
            padding-left: {{ (int) ($company?->body_side_margin ?? 45) }}px;
            padding-right: {{ (int) ($company?->body_side_margin ?? 45) }}px;
        }
        @include('bills.partials.company_original_templates_css')
        @media print {
            @page { size: A4 portrait; margin: 6mm 8mm; }
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .doc-sheet { width: 100%; max-width: 100%; border: none; box-shadow: none; }
        }
    </style>
</head>
@php
    $resolvedDocType = match ($documentType ?? 'bill_cash_memo') {
        'work_completion' => 'work_completion',
        'delivery_challan' => 'delivery_challan',
        default => 'invoice',
    };
    $isBodyOnly = ($printMode ?? request()->query('print_mode')) === 'body_only';
@endphp
<body class="{{ $isBodyOnly ? 'body-only-mode' : '' }} {{ request()->boolean('stamp') ? 'show-stamp-mode' : '' }}">
    <div class="no-print">
        <div>
            <a class="print-btn secondary" href="{{ route('bills.invoice-design', $bill) }}?company_id={{ $company?->id }}&doc_type={{ $resolvedDocType === 'invoice' ? 'bill' : $resolvedDocType }}">&larr; Open in Print Studio</a>
        </div>
        <div>
            <button type="button" class="print-btn" onclick="window.print()">Print {{ $documentTitle ?? 'Document' }}</button>
        </div>
    </div>

    <div class="doc-sheet">
        @include('bills.partials.company_original_templates', [
            'docType' => $resolvedDocType,
        ])
    </div>
</body>
</html>
