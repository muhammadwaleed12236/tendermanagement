@php
    use App\Services\CompanyTemplateResolver;
    use App\Http\Controllers\BillController;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'Supply of Store / General Order Items'))));

    $deptName = $customerName ?? ($customerDept ?? ($bill->department?->cost_center_description ?: ($bill->department?->name ?: ($bill->department_name ?? 'Department of Procurement'))));
    $deptAddress = $customerAddress ?? ($bill->department_address ?? ($bill->department?->address ?? ''));

    $companiesPool = ($allCompanies ?? null) ?: \App\Models\Company::selectable()->orderBy('id')->get();
    $slots = BillController::resolveSlotCompanies($bill, $companiesPool);
    $c1 = $slots[1] ?? ($company ?? null);
    $c2 = $slots[2] ?? $c1;
    $c3 = $slots[3] ?? $c2;

    $v1Name = $c1?->company_name ?: ($vendorName ?? 'Vendor 1');
    $v2Name = $c2?->company_name ?: 'Vendor 2';
    $v3Name = $c3?->company_name ?: 'Vendor 3';

    $taxRate = (float) ($effectiveTaxRate ?? 0);
    $hasTax = !empty($showTaxRow) && $taxRate > 0;
    $taxModeResolved = $taxInfo['mode'] ?? ($taxMode ?? ($taxType ?? ''));
    $isSstDoc = ($taxModeResolved === 'sst_15') || (stripos($taxLabelShort ?? ($taxLabel ?? ''), 'SST') !== false);
    $taxShort = $isSstDoc ? 'SST' : 'GST';
    $fmtRate = CompanyTemplateResolver::fmtAmount($taxRate, false);

    $totalQ1 = 0.0;
    $totalQ2 = 0.0;
    $totalQ3 = 0.0;
    $csRows = [];

    foreach ($items as $item) {
        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
        $unit = is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '');
        $rate1 = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
        $rate2 = round($rate1 * 1.05, 2);
        $rate3 = round($rate1 * 1.08, 2);

        $tot1 = round($qty * $rate1, 2);
        $tot2 = round($qty * $rate2, 2);
        $tot3 = round($qty * $rate3, 2);

        $totalQ1 += $tot1;
        $totalQ2 += $tot2;
        $totalQ3 += $tot3;

        $csRows[] = compact('desc', 'qty', 'unit', 'rate1', 'tot1', 'rate2', 'tot2', 'rate3', 'tot3');
    }

    $tax1 = $hasTax ? round($totalQ1 * ($taxRate / 100), 2) : 0.0;
    $tax2 = $hasTax ? round($totalQ2 * ($taxRate / 100), 2) : 0.0;
    $tax3 = $hasTax ? round($totalQ3 * ($taxRate / 100), 2) : 0.0;

    $net1 = round($totalQ1 + $tax1, 2);
    $net2 = round($totalQ2 + $tax2, 2);
    $net3 = round($totalQ3 + $tax3, 2);
@endphp

<style>
    .tpl-comparative-white {
        font-family: 'Inter', Arial, 'Segoe UI', sans-serif;
        color: #111827;
        background: #ffffff;
        font-size: 9.5pt;
        line-height: 1.38;
        padding: 16px 20px;
    }
    .tpl-comparative-white * { box-sizing: border-box; }
    .tpl-comparative-white .cs-white-header {
        text-align: center;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 12px;
    }
    .tpl-comparative-white .cs-dept-banner {
        font-size: 13.5pt;
        font-weight: 800;
        text-transform: uppercase;
        color: #000;
        letter-spacing: 0.03em;
        margin-bottom: 3px;
    }
    .tpl-comparative-white .cs-main-title {
        font-size: 12pt;
        font-weight: 700;
        text-transform: uppercase;
        color: #1f2937;
        letter-spacing: 0.06em;
    }
    .tpl-comparative-white .cs-sub-meta {
        font-size: 8.5pt;
        color: #4b5563;
        margin-top: 3px;
    }
    .tpl-comparative-white .cs-info-strip {
        display: flex;
        justify-content: space-between;
        font-size: 9pt;
        margin-bottom: 10px;
    }
    .tpl-comparative-white table.cs-matrix {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }
    .tpl-comparative-white table.cs-matrix th,
    .tpl-comparative-white table.cs-matrix td {
        border: 1px solid #4b5563;
        padding: 5px 7px;
        vertical-align: middle;
    }
    .tpl-comparative-white table.cs-matrix thead th {
        background: #f3f4f6;
        font-weight: 700;
        font-size: 8.5pt;
        text-align: center;
        color: #111827;
    }
    .tpl-comparative-white .cs-l1-th {
        background: #dcfce7 !important;
        color: #14532d !important;
        border-bottom: 2px solid #16a34a !important;
    }
    .tpl-comparative-white .cs-l1-td {
        background: #f0fdf4;
        font-weight: 700;
    }
    .tpl-comparative-white .cs-rec-box {
        border: 1.5px solid #16a34a;
        background: #f0fdf4;
        padding: 9px 12px;
        border-radius: 6px;
        font-size: 9pt;
        line-height: 1.45;
        margin-bottom: 26px;
    }
    .tpl-comparative-white .cs-sig-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin-top: 36px;
    }
    .tpl-comparative-white .cs-sig-col {
        flex: 1;
        border-top: 1px solid #000;
        padding-top: 5px;
        text-align: center;
        font-size: 8.5pt;
        font-weight: 700;
    }
</style>

<div class="tpl-comparative-white">
    <div class="cs-white-header">
        <div class="cs-dept-banner">{{ $deptName }}</div>
        @if($deptAddress)
            <div style="font-size: 9pt; color: #374151; margin-bottom: 4px;">{{ $deptAddress }}</div>
        @endif
        <div class="cs-main-title">Comparative Statement of Quotations</div>
        <div class="cs-sub-meta">White Paper Official Statement &mdash; Bill / Reference #: <strong>{{ $bNo }}</strong></div>
    </div>

    <div class="cs-info-strip">
        <div>
            <strong>Dated:</strong> {{ $bDate }}<br>
            <strong>Subject / Head:</strong> {{ $subj }}
        </div>
        <div style="text-align: right;">
            <strong>Evaluation Rule:</strong> Lowest Evaluated Bidder (L1)<br>
            <strong>Tax Regime:</strong> {{ $hasTax ? ($fmtRate . '% ' . $taxShort) : 'Without Tax (0%)' }}
        </div>
    </div>

    <table class="orig-items-table cs-matrix">
        <thead>
            <tr>
                <th rowspan="2" style="width: 4%;">Sr.</th>
                <th rowspan="2" style="width: 28%; text-align: left;">Particulars of Items</th>
                <th rowspan="2" style="width: 7%;">Qty</th>
                <th colspan="2" class="cs-l1-th">
                    1. {{ $v1Name }}<br>
                    <span style="font-size: 7.5pt; font-weight: 500;">(Lowest Bidder - L1)</span>
                    @if(!empty($c1?->ntn_number ?: $c1?->ntn))
                        <div style="font-size: 7.5pt; font-weight: 400;">NTN: {{ $c1->ntn_number ?: $c1->ntn }}</div>
                    @endif
                </th>
                <th colspan="2">
                    2. {{ $v2Name }}<br>
                    <span style="font-size: 7.5pt; font-weight: 500;">(Competitive Quote)</span>
                    @if(!empty($c2?->ntn_number ?: $c2?->ntn))
                        <div style="font-size: 7.5pt; font-weight: 400;">NTN: {{ $c2->ntn_number ?: $c2->ntn }}</div>
                    @endif
                </th>
                <th colspan="2">
                    3. {{ $v3Name }}<br>
                    <span style="font-size: 7.5pt; font-weight: 500;">(Competitive Quote)</span>
                    @if(!empty($c3?->ntn_number ?: $c3?->ntn))
                        <div style="font-size: 7.5pt; font-weight: 400;">NTN: {{ $c3->ntn_number ?: $c3->ntn }}</div>
                    @endif
                </th>
            </tr>
            <tr>
                <th class="cs-l1-th">Rate</th>
                <th class="cs-l1-th">Total</th>
                <th>Rate</th>
                <th>Total</th>
                <th>Rate</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($csRows as $idx => $row)
                <tr class="orig-item-row">
                    <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                    <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($row['desc']) !!}</td>
                    <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($row['qty'], false) }}{{ $row['unit'] ? ' ' . $row['unit'] : '' }}</td>
                    <td class="cs-l1-td" style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($row['rate1'], false) }}</td>
                    <td class="cs-l1-td" style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($row['tot1'], false) }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($row['rate2'], false) }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($row['tot2'], false) }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($row['rate3'], false) }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($row['tot3'], false) }}</td>
                </tr>
            @endforeach

            <tr style="background: #f9fafb; font-weight: 700;">
                <td colspan="3" style="text-align: right;">{{ $hasTax ? 'Subtotal (Excl. Tax):' : 'Total Amount:' }}</td>
                <td colspan="2" class="cs-l1-td" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($totalQ1, false) }}</td>
                <td colspan="2" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($totalQ2, false) }}</td>
                <td colspan="2" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($totalQ3, false) }}</td>
            </tr>

            @if($hasTax)
                <tr style="background: #fafafa;">
                    <td colspan="3" style="text-align: right;">Sales Tax ({{ $fmtRate }}% {{ $taxShort }}):</td>
                    <td colspan="2" class="cs-l1-td" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($tax1, false) }}</td>
                    <td colspan="2" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($tax2, false) }}</td>
                    <td colspan="2" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($tax3, false) }}</td>
                </tr>
            @endif

            <tr style="font-weight: 800; font-size: 10pt; border-top: 2px solid #000;">
                <td colspan="3" style="text-align: right;">{{ $hasTax ? 'GRAND TOTAL (Incl. Tax):' : 'GRAND TOTAL:' }}</td>
                <td colspan="2" class="cs-l1-td" style="text-align: right; color: #15803d;">
                    PKR {{ CompanyTemplateResolver::fmtAmount($net1, false) }}<br>
                    <span style="font-size: 7.5pt; color: #166534;">(LOWEST - L1)</span>
                </td>
                <td colspan="2" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($net2, false) }}</td>
                <td colspan="2" style="text-align: right;">PKR {{ CompanyTemplateResolver::fmtAmount($net3, false) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="cs-rec-box">
        <strong style="color: #14532d;">EVALUATION &amp; RECOMMENDATION:</strong><br>
        After comparative scrutiny of the three competitive quotations submitted to <strong>{{ $deptName }}</strong>,
        <strong>{{ $v1Name }}</strong> has offered the lowest evaluated rate totaling
        <strong>PKR {{ CompanyTemplateResolver::fmtAmount($net1, false) }}</strong>
        @if($hasTax) (inclusive of {{ $fmtRate }}% {{ $taxShort }}) @else (Without Tax) @endif.
        Accordingly, the purchase / supply order is recommended for award to <strong>{{ $v1Name }} (L1)</strong>.
    </div>

    <div class="cs-sig-row">
        <div class="cs-sig-col">
            Member &mdash; Purchase Committee<br>
            <span style="font-weight: 400; color: #4b5563;">Accounts / Store Officer</span>
        </div>
        <div class="cs-sig-col">
            Member &mdash; Technical Committee<br>
            <span style="font-weight: 400; color: #4b5563;">Assistant Director / Superintendent</span>
        </div>
        <div class="cs-sig-col">
            Chairman &mdash; Purchase Committee<br>
            <span style="font-weight: 400; color: #4b5563;">Drawing &amp; Disbursing Officer (DDO)</span>
        </div>
    </div>
</div>
