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
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-receipt"></i></span>
                                    <span>Receive Payment &ndash; Payment Receipt (View)</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white adv-btn-sm">
                                    <i class="fa-solid fa-arrow-left"></i><span>Back to Payment List</span>
                                </a>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:16px;">
                            <div class="no-print" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
                                <a href="https://wa.me/?text={{ urlencode($whatsappText) }}" target="_blank" class="adv-btn adv-btn-green adv-btn-sm">
                                    <i class="fa-brands fa-whatsapp"></i><span>Share on WhatsApp</span>
                                </a>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-red adv-btn-sm">
                                    <i class="fa-solid fa-file-pdf"></i><span>Export to PDF</span>
                                </button>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-blue adv-btn-sm">
                                    <i class="fa-solid fa-print"></i><span>Print Receipt</span>
                                </button>
                            </div>

                            {{-- Receipt Header + Receipt No. --}}
                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:12px 16px;background:#F4F8FF;border:1.5px solid #B6D4F6;border-radius:12px;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div style="width:46px;height:46px;border-radius:10px;background:#DBEAFE;color:#0052B4;display:flex;align-items:center;justify-content:center;font-size:21px;">
                                        <i class="fa-regular fa-file-lines"></i>
                                    </div>
                                    <div>
                                        <h3 style="margin:0;font-size:18px;font-weight:800;color:#0B2863;">Payment Receipt</h3>
                                        <div style="font-size:12.5px;color:#475569;font-weight:600;">Receive Payment Acknowledgement</div>
                                    </div>
                                </div>
                                <div style="text-align:right;padding:8px 16px;border-radius:9px;background:#E8F1FF;border:1.5px solid #93C5FD;">
                                    <div style="font-size:11px;font-weight:800;color:#0052B4;">Receipt No.</div>
                                    <div style="font-size:16px;font-weight:800;color:#0B2863;">{{ $transaction->advance_no }}</div>
                                </div>
                            </div>

                            {{-- 2-Column Metadata --}}
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                                <div style="border:1.5px solid #B6D4F6;border-radius:11px;overflow:hidden;">
                                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                        <tbody>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;width:40%;border-bottom:1px solid #E3F2FD;">Contact Person</td><td style="padding:8px 12px;border-bottom:1px solid #E3F2FD;">: {{ $transaction->display_contact_person }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Contact No.</td><td style="padding:8px 12px;border-bottom:1px solid #E3F2FD;">: {{ $transaction->display_contact_no }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Cost Centre</td><td style="padding:8px 12px;font-weight:700;color:#0052B4;border-bottom:1px solid #E3F2FD;">: {{ $transaction->display_cost_centre }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;">Department Name</td><td style="padding:8px 12px;">: {{ $transaction->department?->name ?? '-' }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div style="border:1.5px solid #B6D4F6;border-radius:11px;overflow:hidden;">
                                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                        <tbody>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;width:40%;border-bottom:1px solid #E3F2FD;">Payment Date</td><td style="padding:8px 12px;border-bottom:1px solid #E3F2FD;">: {{ $transaction->transaction_date?->format('d-M-Y') ?? '-' }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Payment Mode</td><td style="padding:8px 12px;border-bottom:1px solid #E3F2FD;">: {{ $transaction->payment_mode ?: 'Cash' }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Reference No.</td><td style="padding:8px 12px;border-bottom:1px solid #E3F2FD;">: {{ $transaction->reference_no ?: '-' }}</td></tr>
                                            <tr><td style="padding:8px 12px;font-weight:700;color:#0B2863;background:#F4F8FF;">Description</td><td style="padding:8px 12px;">: {{ $transaction->description }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- 3 Wave Balance Cards --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Previous Outstanding</div><div class="adv-kpi-val" style="color:#0052B4;">PKR {{ number_format($balances['prevOutstanding'], 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Payment Received</div><div class="adv-kpi-val" style="color:#15803D;">PKR {{ number_format($balances['received'], 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-amber">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-calculator"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Remaining Balance</div><div class="adv-kpi-val" style="color:#C2410C;">PKR {{ number_format($balances['remaining'], 2) }}</div></div>
                                </div>
                            </div>

                            {{-- Payment Summary Table --}}
                            <div class="adv-panel">
                                <div class="adv-panel-head" style="min-height:44px;">
                                    <div class="adv-tab-group">
                                        <div class="adv-panel-title" style="min-width:210px;font-size:13.5px;">
                                            <span class="adv-tab-ico" style="width:28px;height:28px;font-size:13px;"><i class="fa-solid fa-list-check"></i></span>
                                            <span>Payment Summary</span>
                                        </div>
                                        <svg class="adv-curved-cap" style="min-height:44px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                    </div>
                                </div>
                                <div class="adv-panel-body" style="padding:10px;">
                                    <div class="adv-table-wrap">
                                        <table class="adv-table">
                                            <thead>
                                                <tr><th style="width:80px;">Sr. No.</th><th>Particulars</th><th style="width:190px;">Amount (PKR)</th></tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="font-weight:700;">01</td>
                                                    <td style="font-weight:700;text-align:left;">{{ $transaction->description }}</td>
                                                    <td class="adv-num">{{ number_format($balances['received'], 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td style="background:#EFF6FF;"></td>
                                                    <td style="background:#EFF6FF;text-align:right;font-weight:800;color:#0B2863;">Total Payment Received</td>
                                                    <td class="adv-num" style="background:#DCFCE7;color:#15803D;">PKR {{ number_format($balances['received'], 2) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- Remarks, PAID Stamp & Authorized Signature --}}
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-top:8px;">
                                <div style="flex:1 1 280px;padding:12px 14px;background:#F4F8FF;border:1.5px solid #B6D4F6;border-radius:10px;">
                                    <div style="font-size:12px;font-weight:800;color:#0052B4;"><i class="fa-regular fa-comment-dots" style="margin-right:5px;"></i>Remarks:</div>
                                    <div style="font-size:13px;color:#334155;margin-top:4px;">{{ $transaction->remarks ?: 'Payment received as per request.' }}</div>
                                </div>

                                <div style="border:3px solid #16A34A;color:#16A34A;font-size:24px;font-weight:800;padding:4px 20px;border-radius:8px;transform:rotate(-8deg);letter-spacing:0.1em;">
                                    PAID
                                </div>

                                <div style="width:200px;text-align:center;padding-top:26px;">
                                    <div style="border-top:1px solid #64748b;padding-top:6px;font-size:12.5px;font-weight:800;">Authorized Signature</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
