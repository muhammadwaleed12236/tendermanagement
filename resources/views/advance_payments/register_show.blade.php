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
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-regular fa-file-lines"></i></span>
                                    <span>Advance Details</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-white adv-btn-sm">
                                    <i class="fa-solid fa-print" style="color:#0052B4;"></i><span>Print</span>
                                </button>
                                <a href="{{ route('advance-payments.transactions.print', $transaction->id) }}" target="_blank" class="adv-btn adv-btn-red adv-btn-sm">
                                    <i class="fa-solid fa-file-pdf"></i><span>Export PDF</span>
                                </a>
                                <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white adv-btn-sm">
                                    <i class="fa-solid fa-arrow-left"></i><span>Back to Register</span>
                                </a>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:16px;">
                            {{-- 2-Column Key/Value Metadata Strip (Compact Alignment with Zero Wasted Space) --}}
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;">
                                <div style="border:1.5px solid #B6D4F6;border-radius:11px;overflow:hidden;background:#FFFFFF;">
                                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                        <tbody>
                                            <tr><td style="padding:8px 10px 8px 12px;font-weight:700;color:#0B2863;width:128px;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Advance No.</td><td style="padding:8px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:8px 12px 8px 8px;font-weight:800;border-bottom:1px solid #E3F2FD;text-align:left;">{{ $transaction->advance_no }}</td></tr>
                                            <tr><td style="padding:8px 10px 8px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Date</td><td style="padding:8px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:8px 12px 8px 8px;border-bottom:1px solid #E3F2FD;text-align:left;">{{ $transaction->transaction_date?->format('d-M-Y') ?? '-' }}</td></tr>
                                            <tr><td style="padding:8px 10px 8px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Contact Person</td><td style="padding:8px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:8px 12px 8px 8px;font-weight:700;border-bottom:1px solid #E3F2FD;text-align:left;">{{ $transaction->display_contact_person }}</td></tr>
                                            <tr><td style="padding:8px 10px 8px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Contact No.</td><td style="padding:8px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:8px 12px 8px 8px;border-bottom:1px solid #E3F2FD;text-align:left;">{{ $transaction->display_contact_no }}</td></tr>
                                            <tr><td style="padding:8px 10px 8px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Cost Centre</td><td style="padding:8px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:8px 12px 8px 8px;font-weight:700;color:#0052B4;border-bottom:1px solid #E3F2FD;text-align:left;">{{ $transaction->display_cost_centre }}</td></tr>
                                            <tr><td style="padding:8px 10px 8px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;">Department Name</td><td style="padding:8px 4px;width:14px;text-align:center;font-weight:700;color:#334155;">:</td><td style="padding:8px 12px 8px 8px;text-align:left;">{{ $transaction->department?->name ?? '-' }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div style="border:1.5px solid #B6D4F6;border-radius:11px;overflow:hidden;background:#FFFFFF;">
                                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                                        <tbody>
                                            <tr><td style="padding:9px 10px 9px 12px;font-weight:700;color:#0B2863;width:128px;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Description</td><td style="padding:9px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:9px 12px 9px 8px;border-bottom:1px solid #E3F2FD;text-align:left;">{{ $transaction->description }}</td></tr>
                                            <tr><td style="padding:9px 10px 9px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Debit Amount</td><td style="padding:9px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:9px 12px 9px 8px;font-weight:800;color:#DC2626;border-bottom:1px solid #E3F2FD;text-align:left;">PKR {{ number_format($transaction->debit_value, 2) }}</td></tr>
                                            <tr><td style="padding:9px 10px 9px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;border-bottom:1px solid #E3F2FD;">Credit Amount</td><td style="padding:9px 4px;width:14px;text-align:center;font-weight:700;color:#334155;border-bottom:1px solid #E3F2FD;">:</td><td style="padding:9px 12px 9px 8px;font-weight:800;color:#15803D;border-bottom:1px solid #E3F2FD;text-align:left;">PKR {{ number_format($transaction->credit_value, 2) }}</td></tr>
                                            <tr><td style="padding:9px 10px 9px 12px;font-weight:700;color:#0B2863;white-space:nowrap;background:#F4F8FF;">Outstanding</td><td style="padding:9px 4px;width:14px;text-align:center;font-weight:700;color:#334155;">:</td><td style="padding:9px 12px 9px 8px;font-weight:800;color:#0052B4;text-align:left;">PKR {{ number_format($transaction->outstanding_value, 2) }}</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Transaction Summary Curved-Tab Card --}}
                            <div class="adv-panel">
                                <div class="adv-panel-head" style="min-height:44px;">
                                    <div class="adv-tab-group">
                                        <div class="adv-panel-title" style="min-width:220px;font-size:13.5px;">
                                            <span class="adv-tab-ico" style="width:28px;height:28px;font-size:13px;"><i class="fa-solid fa-list-ul"></i></span>
                                            <span>Transaction Summary</span>
                                        </div>
                                        <svg class="adv-curved-cap" style="min-height:44px;" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                    </div>
                                </div>
                                <div class="adv-panel-body" style="padding:10px;">
                                    <div class="adv-table-wrap">
                                        <table class="adv-table">
                                            <thead>
                                                <tr>
                                                    <th>Sr. No.</th>
                                                    <th>Date</th>
                                                    <th>Description</th>
                                                    <th>Debit (PKR)</th>
                                                    <th>Credit (PKR)</th>
                                                    <th>Balance (PKR)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="font-weight:700;">01</td>
                                                    <td style="white-space:nowrap;">
                                                        <i class="fa-regular fa-calendar" style="color:#0052B4;margin-right:5px;"></i>{{ $transaction->transaction_date?->format('d-M-Y') ?? '-' }}
                                                    </td>
                                                    <td style="text-align:left;">{{ $transaction->description }}</td>
                                                    <td class="adv-num adv-debit">{{ number_format($transaction->debit_value, 2) }}</td>
                                                    <td class="adv-num adv-credit">{{ number_format($transaction->credit_value, 2) }}</td>
                                                    <td class="adv-num adv-balance">{{ number_format($transaction->outstanding_value, 2) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- 3 Summary Wave Cards (Total Debit / Total Credit / Outstanding Balance) --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-coins"></i></div>
                                    <div class="adv-kpi-body">
                                        <div class="adv-kpi-lbl">Total Debit</div>
                                        <div class="adv-kpi-val" style="color:#DC2626;">PKR {{ number_format($transaction->debit_value, 2) }}</div>
                                    </div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                                    <div class="adv-kpi-body">
                                        <div class="adv-kpi-lbl">Total Credit</div>
                                        <div class="adv-kpi-val" style="color:#15803D;">PKR {{ number_format($transaction->credit_value, 2) }}</div>
                                    </div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-purple">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                                    <div class="adv-kpi-body">
                                        <div class="adv-kpi-lbl">Outstanding Balance</div>
                                        <div class="adv-kpi-val" style="color:#5B21B6;">PKR {{ number_format($transaction->outstanding_value, 2) }}</div>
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
