<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ strtoupper(str_replace('-', ' ', $tab)) }} — {{ $tender->effective_tender_no }}</title>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background: #F4F7FB;
            color: #0F172A;
            margin: 0;
            padding: 28px;
        }
        .sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            padding: 36px 44px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        .header {
            border-bottom: 2px solid #0052B4;
            padding-bottom: 14px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #0052B4;
        }
        .meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 18px;
            margin-bottom: 22px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
        }
        .content {
            font-size: 14px;
            line-height: 1.7;
        }
        .actions {
            max-width: 820px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 7px;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #0F172A;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary {
            background: #0052B4;
            border-color: #0052B4;
            color: #FFFFFF;
        }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .actions { display: none; }
            .sheet { border: none; box-shadow: none; padding: 12px; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('tenders.award-documents', ['tender' => $tender->id, 'tab' => $tab]) }}" class="btn">&larr; Back</a>
        <button onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1>
                    @if($tab === 'loi') LETTER OF INTENT (LOI)
                    @elseif($tab === 'performance-security') PERFORMANCE SECURITY RECORD
                    @elseif($tab === 'award-letter') AWARD LETTER / WORK ORDER
                    @else CONTRACT AGREEMENT SUMMARY
                    @endif
                </h1>
                <div style="font-size:12.5px; color:#475569; margin-top:4px;">{{ $tender->department ? $tender->department->name : 'Procuring Department' }}</div>
            </div>
            <div style="text-align:right; font-size:12.5px;">
                <div><strong>Tender No.:</strong> {{ $tender->effective_tender_no }}</div>
                <div><strong>Ref Code:</strong> {{ $tender->reference_no ?: $tender->effective_tender_no }}</div>
            </div>
        </div>

        <div class="meta">
            <div><strong>Tender Title:</strong> {{ $tender->title }}</div>
            <div><strong>Awarded Company:</strong> {{ $tender->company ? ($tender->company->company_name ?: $tender->company->name) : 'Al Madina Enterprises' }}</div>
            @if($tab === 'loi')
                <div><strong>LOI No.:</strong> {{ $tender->letter_of_intent_ref ?: ('LOI/' . $tender->effective_tender_no) }}</div>
                <div><strong>Issue Date:</strong> {{ optional($tender->letter_of_intent_date)->format('d-M-Y') ?: now()->format('d-M-Y') }}</div>
            @elseif($tab === 'performance-security')
                <div><strong>Security Reference:</strong> PS/{{ $tender->effective_tender_no }}</div>
                <div><strong>Instrument No.:</strong> {{ $tender->performance_certificate_no ?: 'Pending' }}</div>
                <div><strong>Issuing Bank:</strong> {{ $tender->performance_security_bank ?: '—' }} ({{ $tender->performance_security_branch ?: '—' }})</div>
                <div><strong>Amount:</strong> PKR {{ number_format((float) ($tender->performance_security_amount ?? 0), 2) }}</div>
            @elseif($tab === 'award-letter')
                <div><strong>Award Letter No.:</strong> {{ $tender->award_letter_ref ?: ('AWD/' . $tender->effective_tender_no) }}</div>
                <div><strong>Award Date:</strong> {{ optional($tender->award_letter_date)->format('d-M-Y') ?: now()->format('d-M-Y') }}</div>
                <div><strong>LOI Reference:</strong> {{ $tender->letter_of_intent_ref ?: ('LOI/' . $tender->effective_tender_no) }}</div>
                <div><strong>Security Reference:</strong> PS/{{ $tender->effective_tender_no }}</div>
            @else
                <div><strong>Contract No.:</strong> {{ $tender->contract_no ?: ('CON/' . $tender->effective_tender_no) }}</div>
                <div><strong>Contract Date:</strong> {{ optional($tender->contract_date)->format('d-M-Y') ?: now()->format('d-M-Y') }}</div>
                <div><strong>Contract Value:</strong> PKR {{ number_format((float) ($tender->contract_value ?: ($tender->awarded_amount ?: 0)), 2) }}</div>
                <div><strong>Contract Period:</strong> {{ optional($tender->contract_commencement_date)->format('d-M-Y') }} to {{ optional($tender->contract_completion_date)->format('d-M-Y') }}</div>
            @endif
        </div>

        <div class="content">
            @if($tab === 'loi')
                {!! $tender->loi_body ?: '<p>Dear Sir,<br><br>This is to inform you that your bid for the subject tender has been found responsive and is hereby accepted in principle by the Procuring Agency.</p>' !!}
            @elseif($tab === 'performance-security')
                <p><strong>Security Type:</strong> {{ ucwords(str_replace('_', ' ', $tender->performance_security_type ?: 'pay_order')) }}</p>
                <p><strong>In Favour Of (Beneficiary):</strong> {{ $tender->performance_security_beneficiary ?: ($tender->department ? $tender->department->name : 'Procuring Agency') }}</p>
                @if($tender->performance_security_remarks)
                    <p><strong>Remarks:</strong> {{ $tender->performance_security_remarks }}</p>
                @endif
            @elseif($tab === 'award-letter')
                {!! $tender->award_body ?: '<p>Dear Sir,<br><br>Reference to your bid for the subject tender and submission of Performance Security, the contract is hereby formally awarded.</p>' !!}
            @else
                <p><strong>Contract Title / Scope:</strong> {{ $tender->contract_title ?: $tender->title }}</p>
                <p><strong>Contract Type:</strong> {{ $tender->contract_type ?: 'Supply & Installation' }}</p>
                <p><strong>Terms &amp; Conditions:</strong> {{ $tender->contract_terms ?: 'As per tender document specifications and agreed delivery schedule.' }}</p>
            @endif
        </div>
    </div>
</body>
</html>
