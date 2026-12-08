<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Advance Details']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    <div class="adv-panel">
                        <div class="adv-panel-head no-print">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Advance Details</span>
                            </h2>
                            <div class="adv-panel-actions">
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-white adv-btn-sm">Print</button>
                                <a href="{{ route('advance-payments.transactions.print', $transaction->id) }}" target="_blank" class="adv-btn adv-btn-red adv-btn-sm">Export PDF</a>
                                <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white adv-btn-sm">&larr; Back to Register</a>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:16px;">
                            {{-- 2-Column Key/Value Metadata Strip matching Figure 4 --}}
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                                <div style="border:1px solid #d5e2f2;border-radius:9px;overflow:hidden;">
                                    <table style="width:100%;border-collapse:collapse;font-size:0.82rem;">
                                        <tbody>
                                            <tr><td style="padding:7px 12px;font-weight:800;color:#0e2443;width:42%;background:#f8fbff;border-bottom:1px solid #e6eef8;">Advance No.</td><td style="padding:7px 12px;font-weight:800;border-bottom:1px solid #e6eef8;">: {{ $transaction->advance_no }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;color:#0e2443;background:#f8fbff;border-bottom:1px solid #e6eef8;">Date</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->transaction_date?->format('d-M-Y') ?? '-' }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;color:#0e2443;background:#f8fbff;border-bottom:1px solid #e6eef8;">Contact Person</td><td style="padding:7px 12px;font-weight:700;border-bottom:1px solid #e6eef8;">: {{ $transaction->display_contact_person }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;color:#0e2443;background:#f8fbff;border-bottom:1px solid #e6eef8;">Contact No.</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->display_contact_no }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;color:#0e2443;background:#f8fbff;border-bottom:1px solid #e6eef8;">Cost Centre</td><td style="padding:7px 12px;font-weight:700;border-bottom:1px solid #e6eef8;">: {{ $transaction->display_cost_centre }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;color:#0e2443;background:#f8fbff;">Department Name</td><td style="padding:7px 12px;">: {{ $transaction->department?->name ?? '-' }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div style="border:1px solid #d5e2f2;border-radius:9px;overflow:hidden;">
                                    <table style="width:100%;border-collapse:collapse;font-size:0.82rem;">
                                        <tbody>
                                            <tr><td style="padding:8px 12px;font-weight:800;color:#0e2443;width:40%;background:#f8fbff;border-bottom:1px solid #e6eef8;">Description</td><td style="padding:8px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->description }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:800;color:#0e2443;background:#f8fbff;border-bottom:1px solid #e6eef8;">Debit Amount</td><td style="padding:8px 12px;font-weight:800;color:#dc2626;border-bottom:1px solid #e6eef8;">: PKR {{ number_format($transaction->debit_value, 2) }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:800;color:#0e2443;background:#f8fbff;border-bottom:1px solid #e6eef8;">Credit Amount</td><td style="padding:8px 12px;font-weight:800;color:#15803d;border-bottom:1px solid #e6eef8;">: PKR {{ number_format($transaction->credit_value, 2) }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:800;color:#0e2443;background:#f8fbff;">Outstanding</td><td style="padding:8px 12px;font-weight:800;color:#0b6ef6;">: PKR {{ number_format($transaction->outstanding_value, 2) }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Transaction Summary Table --}}
                            <div>
                                <div style="background:#083d91;color:#ffffff;padding:8px 14px;border-radius:8px 8px 0 0;font-weight:800;font-size:0.86rem;">
                                    Transaction Summary
                                </div>
                                <div class="adv-table-wrap" style="border-radius:0 0 8px 8px;border-top:none;">
                                    <table class="adv-table">
                                        <thead>
                                            <tr>
                                                <th>S. No.</th>
                                                <th>Date</th>
                                                <th>Description</th>
                                                <th style="text-align:right;">Debit (PKR)</th>
                                                <th style="text-align:right;">Credit (PKR)</th>
                                                <th style="text-align:right;">Balance (PKR)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="font-weight:700;">1</td>
                                                <td>{{ $transaction->transaction_date?->format('d-M-Y') ?? '-' }}</td>
                                                <td>{{ $transaction->description }}</td>
                                                <td class="adv-num adv-debit">{{ number_format($transaction->debit_value, 2) }}</td>
                                                <td class="adv-num adv-credit">{{ number_format($transaction->credit_value, 2) }}</td>
                                                <td class="adv-num adv-balance">{{ number_format($transaction->outstanding_value, 2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- 3 Summary Cards (Total Debit / Total Credit / Outstanding Balance) --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:4px;">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <div class="adv-kpi-icon">
                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7"/></svg>
                                    </div>
                                    <div>
                                        <div class="adv-kpi-lbl">Total Debit</div>
                                        <div class="adv-kpi-val" style="color:#dc2626;">PKR {{ number_format($transaction->debit_value, 2) }}</div>
                                    </div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <div class="adv-kpi-icon">
                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2"/></svg>
                                    </div>
                                    <div>
                                        <div class="adv-kpi-lbl">Total Credit</div>
                                        <div class="adv-kpi-val" style="color:#15803d;">PKR {{ number_format($transaction->credit_value, 2) }}</div>
                                    </div>
                                </div>
                                <div class="adv-kpi-card" style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);border-color:#a5b4fc;">
                                    <div class="adv-kpi-icon" style="background:linear-gradient(135deg,#4f46e5,#3730a3);">
                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                                    </div>
                                    <div>
                                        <div class="adv-kpi-lbl">Outstanding Balance</div>
                                        <div class="adv-kpi-val" style="color:#1d4ed8;">PKR {{ number_format($transaction->outstanding_value, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
