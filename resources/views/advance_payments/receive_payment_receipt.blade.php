<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Receive Payment', 'Payment Receipt']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    <div class="adv-panel">
                        <div class="adv-panel-head no-print">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Receive Payment &ndash; Payment Receipt (View)</span>
                            </h2>
                            <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white adv-btn-sm">&larr; Back to Payment List</a>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:16px;">
                            <div class="no-print" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
                                <a href="https://wa.me/?text={{ urlencode($whatsappText) }}" target="_blank" class="adv-btn adv-btn-green adv-btn-sm">Share on WhatsApp</a>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-red adv-btn-sm">Export to PDF</button>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-blue adv-btn-sm">Print Receipt</button>
                            </div>

                            {{-- Receipt Header + Receipt No. --}}
                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:12px 16px;background:#f8fbff;border:1px solid #d5e3f4;border-radius:10px;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div style="width:42px;height:42px;border-radius:9px;background:#e0ecff;color:#083d91;display:flex;align-items:center;justify-content:center;">
                                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <div>
                                        <h3 style="margin:0;font-size:1.15rem;font-weight:900;color:#083d91;">Payment Receipt</h3>
                                        <div style="font-size:0.78rem;color:#475569;font-weight:600;">Receive Payment Acknowledgement</div>
                                    </div>
                                </div>
                                <div style="text-align:right;padding:8px 16px;border-radius:8px;background:#e8f1ff;border:1px solid #bfdbfe;">
                                    <div style="font-size:0.72rem;font-weight:800;color:#083d91;">Receipt No.</div>
                                    <div style="font-size:1.05rem;font-weight:900;color:#0b2447;">{{ $transaction->advance_no }}</div>
                                </div>
                            </div>

                            {{-- 2-Column Metadata --}}
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                                <div style="border:1px solid #d5e2f2;border-radius:9px;overflow:hidden;">
                                    <table style="width:100%;border-collapse:collapse;font-size:0.82rem;">
                                        <tbody>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;width:40%;border-bottom:1px solid #e6eef8;">Contact Person</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->display_contact_person }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;border-bottom:1px solid #e6eef8;">Contact No.</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->display_contact_no }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;border-bottom:1px solid #e6eef8;">Cost Centre</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->display_cost_centre }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;">Department Name</td><td style="padding:7px 12px;">: {{ $transaction->department?->name ?? '-' }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div style="border:1px solid #d5e2f2;border-radius:9px;overflow:hidden;">
                                    <table style="width:100%;border-collapse:collapse;font-size:0.82rem;">
                                        <tbody>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;width:40%;border-bottom:1px solid #e6eef8;">Payment Date</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->transaction_date?->format('d-M-Y') ?? '-' }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;border-bottom:1px solid #e6eef8;">Payment Mode</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->payment_mode ?: 'Cash' }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;border-bottom:1px solid #e6eef8;">Reference No.</td><td style="padding:7px 12px;border-bottom:1px solid #e6eef8;">: {{ $transaction->reference_no ?: '-' }}</td></tr>
                                            <tr><td style="padding:7px 12px;font-weight:800;background:#f8fbff;">Description</td><td style="padding:7px 12px;">: {{ $transaction->description }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- 3 Balance Cards (Previous Outstanding / Payment Received / Remaining Balance) --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Previous Outstanding</div><div class="adv-kpi-val" style="color:#0a3d91;">PKR {{ number_format($balances['prevOutstanding'], 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Payment Received</div><div class="adv-kpi-val" style="color:#15803d;">PKR {{ number_format($balances['received'], 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-amber">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Remaining Balance</div><div class="adv-kpi-val" style="color:#ea580c;">PKR {{ number_format($balances['remaining'], 2) }}</div></div>
                                </div>
                            </div>

                            {{-- Payment Summary Table --}}
                            <div class="adv-table-wrap">
                                <table class="adv-table">
                                    <thead>
                                        <tr><th colspan="3" style="background:#083d91;">Payment Summary</th></tr>
                                        <tr><th style="width:80px;">S. No.</th><th>Particulars</th><th style="text-align:right;width:180px;">Amount (PKR)</th></tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="font-weight:700;">1</td>
                                            <td style="font-weight:700;">{{ $transaction->description }}</td>
                                            <td class="adv-num">{{ number_format($balances['received'], 2) }}</td>
                                        </tr>
                                        <tr style="background:#eff6ff;">
                                            <td></td>
                                            <td style="text-align:right;font-weight:800;color:#083d91;">Total Payment Received</td>
                                            <td class="adv-num" style="background:#dcfce7;color:#15803d;">PKR {{ number_format($balances['received'], 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Remarks, PAID Stamp & Authorized Signature --}}
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-top:8px;">
                                <div style="flex:1 1 280px;padding:10px 14px;background:#f8fbff;border:1px solid #d5e2f2;border-radius:8px;">
                                    <div style="font-size:0.76rem;font-weight:800;color:#083d91;">Remarks:</div>
                                    <div style="font-size:0.82rem;color:#334155;margin-top:3px;">{{ $transaction->remarks ?: 'Payment received as per request.' }}</div>
                                </div>

                                <div style="border:3px solid #16a34a;color:#16a34a;font-size:1.5rem;font-weight:900;padding:4px 20px;border-radius:8px;transform:rotate(-8deg);letter-spacing:0.1em;">
                                    PAID
                                </div>

                                <div style="width:200px;text-align:center;padding-top:26px;">
                                    <div style="border-top:1px solid #64748b;padding-top:6px;font-size:0.78rem;font-weight:800;">Authorized Signature</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
