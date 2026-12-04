<div class="adv-stmt-sheet">
    <!-- Business Header & Ledger Account Badge -->
    <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 16px; padding-bottom: 16px; border-bottom: 2px solid #0e2443;">
        <div>
            <div style="font-size: 1.4rem; font-weight: 900; color: #0e2443; text-transform: uppercase; letter-spacing: 0.01em;">
                {{ $businessName }}
            </div>
            <div style="font-size: 0.8rem; font-weight: 700; color: #5b6b82; margin-top: 2px;">
                General Order Supplier &amp; Procurement Management System
            </div>
            <div style="font-size: 0.78rem; color: #64748b; margin-top: 2px;">
                {{ $businessAddress }}
            </div>
        </div>
        <div style="text-align: right;">
            <span style="display: inline-block; background: #132c52; color: #ffffff; padding: 6px 16px; border-radius: 8px; font-size: 0.8rem; font-weight: 800; letter-spacing: 0.06em;">
                LEDGER ACCOUNT
            </span>
            <div style="font-size: 0.8rem; color: #475569; font-weight: 700; margin-top: 8px;">
                Date Generated: {{ now()->format('d-M-Y') }}
            </div>
        </div>
    </div>

    <!-- Customer Details Metadata Box -->
    <div class="adv-stmt-meta">
        <div>
            <div class="adv-stmt-meta-lbl">Customer Name</div>
            <div class="adv-stmt-meta-val" style="font-size: 0.94rem; font-weight: 800;">{{ $customerProfile['name'] }}</div>
            @if($customerProfile['contact_person'] !== '-')
                <div style="font-size: 0.75rem; color: #5b6b82; margin-top: 2px;">Contact: {{ $customerProfile['contact_person'] }}</div>
            @endif
        </div>
        <div>
            <div class="adv-stmt-meta-lbl">Department</div>
            <div class="adv-stmt-meta-val">{{ $customerProfile['department'] }}</div>
        </div>
        <div>
            <div class="adv-stmt-meta-lbl">Mobile Number</div>
            <div class="adv-stmt-meta-val">{{ $customerProfile['mobile'] }}</div>
        </div>
        <div>
            <div class="adv-stmt-meta-lbl">Address</div>
            <div class="adv-stmt-meta-val">{{ $customerProfile['address'] }}</div>
        </div>
    </div>

    <!-- Chronological Ledger Table -->
    <div class="adv-table-wrap">
        <table class="adv-table adv-stmt-table" style="border: 1px solid #d5e0ec; table-layout: fixed;">
            <thead>
                <tr>
                    <th style="width: 13%; background: #132c52; color: #ffffff; border-bottom-color: #0e2443;">Date</th>
                    <th style="width: 39%; background: #132c52; color: #ffffff; border-bottom-color: #0e2443;">Description / Remarks</th>
                    <th style="width: 15%; background: #132c52; color: #ffffff; border-bottom-color: #0e2443; text-align: right;">
                        Debit (+)<br><span style="font-size: 0.65rem; font-weight: 600; color: #fca5a5;">Advance Given</span>
                    </th>
                    <th style="width: 15%; background: #132c52; color: #ffffff; border-bottom-color: #0e2443; text-align: right;">
                        Credit (-)<br><span style="font-size: 0.65rem; font-weight: 600; color: #86efac;">Returned / Payment</span>
                    </th>
                    <th style="width: 18%; background: #132c52; color: #ffffff; border-bottom-color: #0e2443; text-align: right;">Running Balance</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background: #f8fafd; font-style: italic; color: #64748b;">
                    <td>-</td>
                    <td>Opening Balance</td>
                    <td style="text-align: right;">-</td>
                    <td style="text-align: right;">-</td>
                    <td style="text-align: right; font-weight: 700;">PKR {{ number_format($ledger['opening_balance'], 2) }}</td>
                </tr>

                @forelse($ledger['rows'] as $row)
                    <tr>
                        <td style="white-space: nowrap; font-weight: 600;">{{ $row['date']->format('d-M-Y') }}</td>
                        <td style="color: #1e293b; word-break: break-word; overflow-wrap: anywhere;">{{ $row['description'] }}</td>
                        <td style="text-align: right; white-space: nowrap;" class="adv-debit">
                            @if($row['debit'] > 0)
                                PKR {{ number_format($row['debit'], 2) }}
                            @else
                                <span style="color: #94a3b8; font-weight: 600;">-</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;" class="adv-credit">
                            @if($row['credit'] > 0)
                                PKR {{ number_format($row['credit'], 2) }}
                            @else
                                <span style="color: #94a3b8; font-weight: 600;">-</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;" class="adv-balance">
                            PKR {{ number_format($row['running_balance'], 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 28px 16px; color: #64748b;">
                            No advance transactions recorded for this customer yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tbody class="adv-summary-group">
                <tr style="background: #f1f6fb; border-top: 2px solid #0e2443;">
                    <td colspan="2" style="padding: 12px 14px; text-align: right; font-weight: 800; color: #0e2443; text-transform: uppercase; letter-spacing: 0.03em;">
                        TOTAL SUMMARY:
                    </td>
                    <td style="padding: 12px 14px; text-align: right; white-space: nowrap;" class="adv-debit">
                        PKR {{ number_format($ledger['total_debit'], 2) }}
                    </td>
                    <td style="padding: 12px 14px; text-align: right; white-space: nowrap;" class="adv-credit">
                        PKR {{ number_format($ledger['total_credit'], 2) }}
                    </td>
                    <td style="padding: 12px 14px; text-align: right; white-space: nowrap; background: #132c52; color: #ffffff; font-weight: 900; font-size: 0.9rem;">
                        Net: PKR {{ number_format($ledger['net_outstanding'], 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Official Company Stamp & Signature Block -->
    <div class="adv-stamp-block">
        <div class="adv-stamp-inner">
            @if(!empty($companyStamp['available']) && !empty($companyStamp['image_url']))
                <img src="{{ $companyStamp['image_url'] }}"
                     alt="{{ $businessName }} Official Stamp & Signature"
                     style="width: {{ max((int) ($companyStamp['width'] ?? 145), 125) }}px; max-width: 190px; height: auto; display: block; margin: 0 auto 6px;">
            @endif
            <div style="font-size: 0.78rem; font-weight: 800; color: #0e2443; letter-spacing: 0.02em;">
                {{ $businessName }}
            </div>
        </div>
    </div>
</div>
