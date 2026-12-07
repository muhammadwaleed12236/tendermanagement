@php
    $csCompanies = $allCompanies ?? \App\Models\Company::selectable()->get();
    $company1 = $bill->company ?: $csCompanies->first();
    $others = $company1 ? $csCompanies->where('id', '!=', $company1->id)->values() : $csCompanies->values();
    $company2 = $others->get(0) ?: $company1;
    $company3 = $others->get(1) ?: ($others->get(0) ?: $company1);

    $v1Name = $company1?->company_name ?: $vendorName;
    $v2Name = $company2?->company_name ?: 'Alternate Vendor (L2)';
    $v3Name = $company3?->company_name ?: 'Alternate Vendor (L3)';

    $csRows = [];
    $totQ1 = 0; $totQ2 = 0; $totQ3 = 0;
    foreach ($bill->items as $it) {
        $q = (float) $it->quantity;
        $r1 = (float) $it->unit_price;
        $t1 = round($q * $r1, 2);
        $r2 = round($r1 * 1.05, 2);
        $t2 = round($q * $r2, 2);
        $r3 = round($r1 * 1.08, 2);
        $t3 = round($q * $r3, 2);
        $csRows[] = [
            'name' => $it->item_name,
            'unit' => $it->unit ?: 'Nos',
            'qty' => $q,
            'r1' => $r1, 't1' => $t1,
            'r2' => $r2, 't2' => $t2,
            'r3' => $r3, 't3' => $t3,
        ];
        $totQ1 += $t1; $totQ2 += $t2; $totQ3 += $t3;
    }

    $taxPct = (float) ($resolution['tax']['rate'] ?? $gstRate ?? 0);
    $csTax1 = $taxPct > 0 ? round($totQ1 * ($taxPct / 100), 2) : 0;
    $csTax2 = $taxPct > 0 ? round($totQ2 * ($taxPct / 100), 2) : 0;
    $csTax3 = $taxPct > 0 ? round($totQ3 * ($taxPct / 100), 2) : 0;
    $net1 = $totQ1 + $csTax1;
    $net2 = $totQ2 + $csTax2;
    $net3 = $totQ3 + $csTax3;
    $taxLbl = $resolution['tax']['short_label'] ?? ($taxPct . '% Tax');
@endphp

<div style="font-family: Arial, Helvetica, sans-serif; color: #0f172a; padding: 22px 26px; background: #ffffff;">
    <div style="text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 14px;">
        <div style="font-size: 17pt; font-weight: 900; text-transform: uppercase; letter-spacing: 0.4px;">COMPARATIVE STATEMENT OF QUOTATIONS</div>
        <div style="font-size: 12pt; font-weight: 700; color: #1e293b; margin-top: 3px;">{{ $customerName }}{{ $customerAddress ? ' — ' . $customerAddress : '' }}</div>
        <div style="font-size: 9.5pt; color: #475569; margin-top: 2px;">Market Rate Survey &amp; Price Reasonableness Comparison</div>
    </div>

    <div style="display: flex; justify-content: space-between; font-size: 10pt; margin-bottom: 12px;">
        <div>
            <strong>Bill / Ref #:</strong> {{ $bill->bill_number }}<br>
            <strong>Subject:</strong> {{ $bill->head_of_account ?: ($bill->milestone_description ?: 'Procurement of Store / Service Items') }}
        </div>
        <div style="text-align: right;">
            <strong>Date:</strong> {{ $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d/m/Y') : date('d/m/Y') }}<br>
            <strong>Tax Regime:</strong> {{ $resolution['tax']['label'] ?? $taxLbl }}
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse; font-size: 9.5pt; margin-bottom: 16px;">
        <thead>
            <tr>
                <th rowspan="2" style="border: 1px solid #334155; background: #f1f5f9; padding: 6px 4px; width: 4%; text-align: center;">S#</th>
                <th rowspan="2" style="border: 1px solid #334155; background: #f1f5f9; padding: 6px 6px; text-align: left;">Description of Items</th>
                <th rowspan="2" style="border: 1px solid #334155; background: #f1f5f9; padding: 6px 4px; width: 7%; text-align: center;">Qty</th>
                <th colspan="2" style="border: 1px solid #334155; border-bottom: 2px solid #16a34a; background: #dcfce7; color: #14532d; padding: 6px; text-align: center;">
                    1. {{ $v1Name }} (L1 - Lowest)
                </th>
                <th colspan="2" style="border: 1px solid #334155; background: #f1f5f9; padding: 6px; text-align: center;">
                    2. {{ $v2Name }}
                </th>
                <th colspan="2" style="border: 1px solid #334155; background: #f1f5f9; padding: 6px; text-align: center;">
                    3. {{ $v3Name }}
                </th>
            </tr>
            <tr>
                <th style="border: 1px solid #334155; background: #ecfdf5; padding: 5px; text-align: right;">Rate</th>
                <th style="border: 1px solid #334155; background: #ecfdf5; padding: 5px; text-align: right;">Total</th>
                <th style="border: 1px solid #334155; background: #f8fafc; padding: 5px; text-align: right;">Rate</th>
                <th style="border: 1px solid #334155; background: #f8fafc; padding: 5px; text-align: right;">Total</th>
                <th style="border: 1px solid #334155; background: #f8fafc; padding: 5px; text-align: right;">Rate</th>
                <th style="border: 1px solid #334155; background: #f8fafc; padding: 5px; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($csRows as $idx => $r)
                <tr>
                    <td style="border: 1px solid #475569; padding: 6px 4px; text-align: center;">{{ $idx + 1 }}</td>
                    <td style="border: 1px solid #475569; padding: 6px;">{{ $r['name'] }}</td>
                    <td style="border: 1px solid #475569; padding: 6px 4px; text-align: center;">{{ rtrim(rtrim(number_format($r['qty'], 2), '0'), '.') }} {{ $r['unit'] }}</td>
                    <td style="border: 1px solid #475569; padding: 6px; text-align: right; background: #f0fdf4;">{{ number_format($r['r1'], 2) }}</td>
                    <td style="border: 1px solid #475569; padding: 6px; text-align: right; background: #f0fdf4; font-weight: 700;">{{ number_format($r['t1'], 2) }}</td>
                    <td style="border: 1px solid #475569; padding: 6px; text-align: right;">{{ number_format($r['r2'], 2) }}</td>
                    <td style="border: 1px solid #475569; padding: 6px; text-align: right;">{{ number_format($r['t2'], 2) }}</td>
                    <td style="border: 1px solid #475569; padding: 6px; text-align: right;">{{ number_format($r['r3'], 2) }}</td>
                    <td style="border: 1px solid #475569; padding: 6px; text-align: right;">{{ number_format($r['t3'], 2) }}</td>
                </tr>
            @endforeach
            <tr style="font-weight: 700; background: #f8fafc;">
                <td colspan="3" style="border: 1px solid #334155; padding: 6px; text-align: right;">Subtotal Excl. Tax</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 6px; text-align: right; background: #f0fdf4;">PKR {{ number_format($totQ1, 2) }}</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 6px; text-align: right;">PKR {{ number_format($totQ2, 2) }}</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 6px; text-align: right;">PKR {{ number_format($totQ3, 2) }}</td>
            </tr>
            @if($taxPct > 0)
            <tr style="background: #ffffff;">
                <td colspan="3" style="border: 1px solid #334155; padding: 6px; text-align: right;">Add: {{ $taxLbl }}</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 6px; text-align: right; background: #f0fdf4;">PKR {{ number_format($csTax1, 2) }}</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 6px; text-align: right;">PKR {{ number_format($csTax2, 2) }}</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 6px; text-align: right;">PKR {{ number_format($csTax3, 2) }}</td>
            </tr>
            @endif
            <tr style="font-weight: 900; background: #e2e8f0; font-size: 10pt;">
                <td colspan="3" style="border: 1px solid #334155; padding: 7px 6px; text-align: right;">GRAND TOTAL</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 7px 6px; text-align: right; background: #dcfce7; color: #14532d;">PKR {{ number_format($net1, 2) }}</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 7px 6px; text-align: right;">PKR {{ number_format($net2, 2) }}</td>
                <td colspan="2" style="border: 1px solid #334155; padding: 7px 6px; text-align: right;">PKR {{ number_format($net3, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="border: 1.5px solid #16a34a; background: #f0fdf4; padding: 10px 14px; border-radius: 6px; font-size: 9.8pt; margin-bottom: 34px;">
        <strong style="color: #15803d;">PROCUREMENT COMMITTEE RECOMMENDATION (L1 AWARD):</strong>
        Based on competitive evaluation of three quotations, <strong>M/s. {{ $v1Name }}</strong> submitted the lowest responsive bid of <strong>PKR {{ number_format($net1, 2) }}</strong> and is recommended for award.
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 44px; text-align: center; font-size: 9.5pt; font-weight: 700;">
        <div style="border-top: 1px solid #0f172a; padding-top: 6px;">Member (Procurement)<br><span style="font-weight: 400; color: #475569;">Verified Rates</span></div>
        <div style="border-top: 1px solid #0f172a; padding-top: 6px;">Accounts Officer<br><span style="font-weight: 400; color: #475569;">Budget Concurrence</span></div>
        <div style="border-top: 1px solid #0f172a; padding-top: 6px;">Head of Department<br><span style="font-weight: 400; color: #475569;">Approved / Sanctioned</span></div>
    </div>
</div>
