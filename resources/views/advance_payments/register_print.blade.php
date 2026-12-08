<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Advance Voucher — {{ $transaction->advance_no }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; color: #0e2443; margin: 0; padding: 24px; background: #f1f5f9; }
        .no-print { max-width: 820px; margin: 0 auto 12px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn { padding: 7px 14px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; font-weight: 700; cursor: pointer; text-decoration: none; color: #0e2443; }
        .btn-blue { background: #0b6ef6; color: #fff; border-color: #0759cf; }
        .sheet { max-width: 820px; margin: 0 auto; background: #fff; padding: 30px 34px; border-radius: 10px; border: 1px solid #cbd5e1; }
        .head { display: flex; justify-content: space-between; border-bottom: 3px solid #083d91; padding-bottom: 14px; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 13px; }
        th { background: #083d91; color: #fff; padding: 9px 10px; text-align: left; }
        td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; }
        .num { text-align: right; font-weight: 700; }
        @media print { @page { size: A4; margin: 12mm; } body { background: #fff; padding: 0; } .no-print { display: none; } .sheet { border: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.close()" class="btn">Close</button>
        <button onclick="window.print()" class="btn btn-blue">Print / Save as PDF</button>
    </div>
    <div class="sheet">
        <div class="head">
            <div>
                <h1 style="margin:0;font-size:20px;">{{ $companyCtx['name'] }}</h1>
                <div style="font-size:12px;color:#475569;">{{ $companyCtx['tagline'] }} &bull; {{ $companyCtx['address'] }}</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:11px;font-weight:800;color:#0b6ef6;text-transform:uppercase;">Advance Voucher</div>
                <div style="font-size:16px;font-weight:800;">{{ $transaction->advance_no }}</div>
                <div style="font-size:12px;color:#475569;">Date: {{ $transaction->transaction_date?->format('d-M-Y') ?? '-' }}</div>
            </div>
        </div>
        <table>
            <tbody>
                <tr><td><strong>Contact Person</strong></td><td>{{ $transaction->display_contact_person }}</td><td><strong>Contact No.</strong></td><td>{{ $transaction->display_contact_no }}</td></tr>
                <tr><td><strong>Cost Centre</strong></td><td>{{ $transaction->display_cost_centre }}</td><td><strong>Department</strong></td><td>{{ $transaction->department?->name ?? '-' }}</td></tr>
            </tbody>
        </table>
        <table>
            <thead><tr><th>S. No.</th><th>Description</th><th class="num">Debit (PKR)</th><th class="num">Credit (PKR)</th><th class="num">Outstanding (PKR)</th></tr></thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>{{ $transaction->description }}</td>
                    <td class="num" style="color:#dc2626;">{{ number_format($transaction->debit_value, 2) }}</td>
                    <td class="num" style="color:#15803d;">{{ number_format($transaction->credit_value, 2) }}</td>
                    <td class="num">{{ number_format($transaction->outstanding_value, 2) }}</td>
                </tr>
            </tbody>
        </table>
        <div style="display:flex;justify-content:space-between;margin-top:50px;font-size:12px;">
            <div style="border-top:1px solid #64748b;padding-top:6px;width:200px;text-align:center;"><strong>Prepared By</strong></div>
            <div style="border-top:1px solid #64748b;padding-top:6px;width:200px;text-align:center;"><strong>Authorized Signature</strong></div>
        </div>
    </div>
</body>
</html>
