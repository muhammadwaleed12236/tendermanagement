<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'pageTitle' => 'Customer Advance Ledger',
                'pageSubtitle' => 'Chronological debit/credit account statement with running balance, print sheet, and Excel export.'
            ])

            <!-- 1. Search Customer Statement Card (Hidden on Print) -->
            <div class="adv-card no-print">
                <div class="adv-card-head">
                    <div class="adv-card-head-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Search Customer Statement</span>
                    </div>
                </div>
                <div class="adv-card-body">
                    <form method="GET" action="{{ route('advance-payments.ledger') }}" style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px;">
                        <div style="flex: 1 1 320px; max-width: 480px;">
                            <label for="ledger_customer_id" class="adv-label">Select Customer</label>
                            <select id="ledger_customer_id" name="customer_id" class="adv-select" required>
                                <option value="">-- Choose a Customer to View Statement --</option>
                                @foreach($customers as $c)
                                    @php $p = $c['profile']; @endphp
                                    <option value="{{ $p['id'] }}" {{ $selectedCustomer && $selectedCustomer->id === $p['id'] ? 'selected' : '' }}>
                                        {{ $p['name'] }} ({{ $p['department'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="adv-btn adv-btn-primary" style="height: 40px;">
                            View Statement
                        </button>
                    </form>
                </div>
            </div>

            @if(!$selectedCustomer || !$ledger)
                <!-- Empty State (Reference Image 7 Functionality) -->
                <div class="adv-card">
                    <div class="adv-card-body" style="padding: 58px 24px; text-align: center;">
                        <div style="width: 56px; height: 56px; margin: 0 auto 14px; border-radius: 14px; background: #e8f1ff; color: #1f62d6; display: flex; align-items: center; justify-content: center;">
                            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                        </div>
                        <div style="font-size: 1.08rem; font-weight: 800; color: #0e2443;">No Customer Selected</div>
                        <p style="font-size: 0.875rem; color: #5b6b82; max-width: 480px; margin: 6px auto 0;">
                            Select any customer from the dropdown above and click <strong>View Statement</strong> to generate their complete Advance Payment ledger account.
                        </p>
                    </div>
                </div>
            @else
                <!-- 2. Print & Export Actions Bar (Hidden on Print) -->
                <div class="no-print" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <a href="{{ route('advance-payments.register', ['customer_id' => $selectedCustomer->id]) }}#tx-form" class="adv-btn adv-btn-outline">
                            + Add Advance Entry
                        </a>
                        <a href="{{ route('advance-payments.receive-payment', ['customer_id' => $selectedCustomer->id]) }}" class="adv-btn adv-btn-outline">
                            Receive Payment for {{ $customerProfile['name'] }}
                        </a>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <button type="button" onclick="window.print()" class="adv-btn adv-btn-emerald">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Print Ledger Statement
                        </button>
                        <a href="{{ route('advance-payments.ledger.export', ['customer_id' => $selectedCustomer->id]) }}" class="adv-btn adv-btn-navy">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Export to Excel
                        </a>
                    </div>
                </div>

                <!-- 3. Printable Ledger Account Statement -->
                <div class="adv-card">
                    <div style="padding: 24px 28px;">
                        <!-- Business Header & Ledger Account Badge -->
                        <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 16px; padding-bottom: 18px; border-bottom: 2px solid #e2e8f0;">
                            <div>
                                <div style="font-size: 1.45rem; font-weight: 900; color: #0e2443; text-transform: uppercase; letter-spacing: 0.01em;">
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
                                <span style="display: inline-block; background: #132c52; color: #ffffff; padding: 6px 16px; border-radius: 8px; font-size: 0.82rem; font-weight: 800; letter-spacing: 0.06em;">
                                    LEDGER ACCOUNT
                                </span>
                                <div style="font-size: 0.82rem; color: #475569; font-weight: 700; margin-top: 8px;">
                                    Date Generated: {{ now()->format('d-M-Y') }}
                                </div>
                            </div>
                        </div>

                        <!-- Customer Details Metadata Box -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; background: #f8fafd; border: 1px solid #d5e0ec; border-radius: 10px; padding: 14px 18px; margin: 18px 0;">
                            <div>
                                <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: #64748b;">Customer Name</div>
                                <div style="font-size: 0.95rem; font-weight: 800; color: #0e2443; margin-top: 2px;">{{ $customerProfile['name'] }}</div>
                                @if($customerProfile['contact_person'] !== '-')
                                    <div style="font-size: 0.76rem; color: #5b6b82;">Contact: {{ $customerProfile['contact_person'] }}</div>
                                @endif
                            </div>
                            <div>
                                <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: #64748b;">Department</div>
                                <div style="font-size: 0.92rem; font-weight: 700; color: #0e2443; margin-top: 2px;">{{ $customerProfile['department'] }}</div>
                            </div>
                            <div>
                                <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: #64748b;">Mobile Number</div>
                                <div style="font-size: 0.92rem; font-weight: 700; color: #0e2443; margin-top: 2px;">{{ $customerProfile['mobile'] }}</div>
                            </div>
                            <div>
                                <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: #64748b;">Address</div>
                                <div style="font-size: 0.92rem; font-weight: 700; color: #0e2443; margin-top: 2px;">{{ $customerProfile['address'] }}</div>
                            </div>
                        </div>

                        <!-- Chronological Ledger Table -->
                        <div class="adv-table-wrap">
                            <table class="adv-table" style="border: 1px solid #d5e0ec;">
                                <thead>
                                    <tr>
                                        <th style="background: #132c52; color: #ffffff; border-bottom-color: #0e2443;">Date</th>
                                        <th style="background: #132c52; color: #ffffff; border-bottom-color: #0e2443;">Description / Remarks</th>
                                        <th style="background: #132c52; color: #ffffff; border-bottom-color: #0e2443; text-align: right;">
                                            Debit (+)<br><span style="font-size: 0.65rem; font-weight: 600; color: #fca5a5;">Advance Given</span>
                                        </th>
                                        <th style="background: #132c52; color: #ffffff; border-bottom-color: #0e2443; text-align: right;">
                                            Credit (-)<br><span style="font-size: 0.65rem; font-weight: 600; color: #86efac;">Returned / Payment</span>
                                        </th>
                                        <th style="background: #132c52; color: #ffffff; border-bottom-color: #0e2443; text-align: right;">Running Balance</th>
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
                                            <td style="color: #1e293b;">{{ $row['description'] }}</td>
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
                                <tfoot>
                                    <tr style="background: #f1f6fb; border-top: 2px solid #0e2443;">
                                        <td colspan="2" style="padding: 14px 16px; text-align: right; font-weight: 800; color: #0e2443; text-transform: uppercase; letter-spacing: 0.03em;">
                                            TOTAL SUMMARY:
                                        </td>
                                        <td style="padding: 14px 16px; text-align: right; white-space: nowrap;" class="adv-debit">
                                            PKR {{ number_format($ledger['total_debit'], 2) }}
                                        </td>
                                        <td style="padding: 14px 16px; text-align: right; white-space: nowrap;" class="adv-credit">
                                            PKR {{ number_format($ledger['total_credit'], 2) }}
                                        </td>
                                        <td style="padding: 14px 16px; text-align: right; white-space: nowrap; background: #132c52; color: #ffffff; font-weight: 900; font-size: 0.95rem;">
                                            Net Outstanding: PKR {{ number_format($ledger['net_outstanding'], 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Bottom Signatures (Helpful for Print Statement) -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 52px; padding-top: 8px; gap: 24px;">
                            <div style="width: 230px; border-top: 1.5px solid #64748b; padding-top: 6px; text-align: center; font-size: 0.78rem; font-weight: 700; color: #334155;">
                                Prepared By (Authorized Sign)
                            </div>
                            <div style="width: 230px; border-top: 1.5px solid #64748b; padding-top: 6px; text-align: center; font-size: 0.78rem; font-weight: 700; color: #334155;">
                                Customer Acknowledgement
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
