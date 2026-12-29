<div class="adv-stmt-sheet">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:16px;padding-bottom:14px;border-bottom:2px solid #083d91;">
        <div>
            <div style="font-size:1.35rem;font-weight:900;color:#083d91;text-transform:uppercase;letter-spacing:0.01em;">
                {{ $businessName }}
            </div>
            <div style="font-size:0.78rem;font-weight:700;color:#1e293b;margin-top:2px;">
                {{ strtoupper($businessCompany?->tagline ?? 'GENERAL ORDER SUPPLIER & SERVICE PROVIDER') }}
            </div>
            <div style="font-size:0.76rem;color:#64748b;margin-top:2px;">{{ $businessAddress }}</div>
        </div>
        <div style="text-align:right;">
            <span style="display:inline-block;background:#f97316;color:#ffffff;padding:6px 16px;border-radius:7px;font-size:0.82rem;font-weight:900;letter-spacing:0.04em;">
                Ledger Account
            </span>
            <div style="font-size:0.76rem;color:#475569;font-weight:700;margin-top:6px;">
                Date Generated: {{ now()->format('d-M-Y') }}
            </div>
        </div>
    </div>

    <div class="adv-stmt-meta">
        <div>
            <div class="adv-stmt-meta-lbl">Contact Person</div>
            <div class="adv-stmt-meta-val" style="font-weight:800;">{{ $customerProfile['contact_person'] }}</div>
        </div>
        <div>
            <div class="adv-stmt-meta-lbl">Contact No.</div>
            <div class="adv-stmt-meta-val">{{ $customerProfile['mobile'] }}</div>
        </div>
        <div>
            <div class="adv-stmt-meta-lbl">Cost Centre</div>
            <div class="adv-stmt-meta-val">{{ $customerProfile['code'] }}</div>
        </div>
        <div>
            <div class="adv-stmt-meta-lbl">Department Name</div>
            <div class="adv-stmt-meta-val">{{ $selectedCustomer->name }}</div>
        </div>
    </div>

    <div class="adv-table-wrap">
        <table class="adv-table adv-stmt-table" style="border:1px solid #d5e2f2;">
            <thead>
                <tr>
                    <th style="width:7%;background:#083d91;color:#fff;white-space:nowrap;">Sr. No.</th>
                    <th style="width:14%;background:#083d91;color:#fff;">Date</th>
                    <th style="width:37%;background:#083d91;color:#fff;">Description / Remarks</th>
                    <th style="width:14%;background:#083d91;color:#fff;text-align:right;">Debit (+)<br><span style="font-size:0.65rem;color:#fca5a5;">Udhar</span></th>
                    <th style="width:14%;background:#083d91;color:#fff;text-align:right;">Credit (-)<br><span style="font-size:0.65rem;color:#86efac;">Payment</span></th>
                    <th style="width:14%;background:#083d91;color:#fff;text-align:right;">Running Balance</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background:#f8fafc;color:#64748b;font-weight:600;">
                    <td>-</td>
                    <td>-</td>
                    <td>Opening Balance</td>
                    <td style="text-align:right;">-</td>
                    <td style="text-align:right;">-</td>
                    <td style="text-align:right;font-weight:700;">Rs. {{ number_format($ledger['opening_balance'], 2) }}</td>
                </tr>
                @forelse($ledger['rows'] as $i => $row)
                    <tr>
                        <td style="font-weight:700;">{{ $i + 1 }}</td>
                        <td style="white-space:nowrap;font-weight:600;">{{ $row['date_formatted'] }}</td>
                        <td style="font-weight:700;">
                            <div>{{ $row['description'] }}</div>
                            @if(!empty($row['remarks']) || (!empty($row['reference_no']) && $row['reference_no'] !== '-'))
                                <div style="font-size:0.72rem;font-weight:600;color:#475569;margin-top:2px;">
                                    {{ (!empty($row['reference_no']) && $row['reference_no'] !== '-') ? ('Ref: ' . $row['reference_no']) : '' }}
                                    {{ (!empty($row['remarks'])) ? ((!empty($row['reference_no']) && $row['reference_no'] !== '-') ? ' — ' : '') . $row['remarks'] : '' }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align:right;white-space:nowrap;" class="adv-debit">{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '-' }}</td>
                        <td style="text-align:right;white-space:nowrap;" class="adv-credit">{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '-' }}</td>
                        <td style="text-align:right;white-space:nowrap;color:#dc2626;font-weight:800;">Rs. {{ number_format($row['running_balance'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;padding:24px;color:#64748b;">{{ ($ledger['settled_count'] ?? 0) > 0 && empty($ledger['show_settled']) ? 'All prior advance cycles are settled (Net Balance: Rs. 0.00).' : 'No ledger entries found.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="adv-summary-group" style="display:flex;align-items:center;justify-content:space-between;background:#eff6ff;border:1px solid #d5e2f2;padding:10px 14px;border-radius:0 0 8px 8px;">
        <strong style="color:#083d91;">Total Summary:</strong>
        <div style="display:flex;align-items:center;gap:18px;">
            <strong style="color:#dc2626;">Rs. {{ number_format($ledger['total_debit'], 2) }}</strong>
            <strong style="color:#16a34a;">Rs. {{ number_format($ledger['total_credit'], 2) }}</strong>
            <span style="padding:6px 14px;border-radius:6px;background:#f97316;color:#ffffff;font-weight:900;">Net Rs. {{ number_format($ledger['net_outstanding'], 2) }}</span>
        </div>
    </div>

    <div style="display:flex;justify-content:space-between;margin-top:46px;">
        <div style="width:210px;border-top:1px solid #64748b;padding-top:6px;text-align:center;font-weight:700;">Prepared By (Authorized Sign)</div>
        <div style="width:210px;border-top:1px solid #64748b;padding-top:6px;text-align:center;font-weight:700;">Customer Acknowledgement</div>
    </div>
</div>
