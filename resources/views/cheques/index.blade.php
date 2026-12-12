@component('cheques._layout', [
    'title' => 'Cheque Details & Deductions Registry',
    'subtitle' => 'Cheque Management Dashboard — Overview of all cheque entries & payment statistics',
    'periodLabel' => $periodLabel,
])
    <style>
        .chq-dash-split-50 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .chq-dash-split-75 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        @media (min-width: 1024px) {
            .chq-dash-split-50 {
                grid-template-columns: 1fr 1fr;
            }
            .chq-dash-split-75 {
                grid-template-columns: 7fr 5fr;
            }
        }
        .chq-qa-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .chq-qa-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 102px;
            border-radius: 9px;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 800;
            text-align: center;
            padding: 14px 12px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.14);
            transition: transform .12s ease, filter .12s ease;
        }
        .chq-qa-tile:hover {
            transform: translateY(-2px);
            filter: brightness(0.95);
        }
        .chq-qa-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .chq-adv-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            border: 1px solid transparent;
        }
    </style>

    <!-- Row 1: 7 Pastel KPI Cards with Top Icons -->
    <div class="chq-kpi-grid-7">
        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#eff6ff 0%,#ffffff 100%);border-color:#bfdbfe;text-align:center;">
            <div style="width:30px;height:30px;margin:0 auto 6px;border-radius:8px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div style="font-size:11px;font-weight:700;color:#1e40af;text-transform:uppercase;">Total Batches</div>
            <div style="font-size:21px;font-weight:900;color:#0f172a;margin-top:3px;">{{ number_format($kpis['total_batches']) }}</div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#e0f2fe 0%,#ffffff 100%);border-color:#bae6fd;text-align:center;">
            <div style="width:30px;height:30px;margin:0 auto 6px;border-radius:8px;background:#bae6fd;color:#0369a1;display:flex;align-items:center;justify-content:center;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </div>
            <div style="font-size:11px;font-weight:700;color:#0369a1;text-transform:uppercase;">Total Cheques</div>
            <div style="font-size:21px;font-weight:900;color:#0f172a;margin-top:3px;">{{ number_format($kpis['total_cheques']) }}</div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#ecfdf5 0%,#ffffff 100%);border-color:#a7f3d0;text-align:center;">
            <div style="width:30px;height:30px;margin:0 auto 6px;border-radius:8px;background:#d1fae5;color:#047857;display:flex;align-items:center;justify-content:center;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div style="font-size:11px;font-weight:700;color:#047857;text-transform:uppercase;">Total Bill Amount</div>
            <div style="font-size:16px;font-weight:900;color:#0f172a;margin-top:5px;">Rs. {{ number_format($kpis['total_bill_amount'], 0) }}</div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#fff7ed 0%,#ffffff 100%);border-color:#fed7aa;text-align:center;">
            <div style="width:30px;height:30px;margin:0 auto 6px;border-radius:8px;background:#ffedd5;color:#c2410c;display:flex;align-items:center;justify-content:center;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div style="font-size:11px;font-weight:700;color:#c2410c;text-transform:uppercase;">Total Deduction</div>
            <div style="font-size:16px;font-weight:900;color:#9a3412;margin-top:5px;">Rs. {{ number_format($kpis['total_deduction'], 0) }}</div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#f0fdfa 0%,#ffffff 100%);border-color:#99f6e4;text-align:center;">
            <div style="width:30px;height:30px;margin:0 auto 6px;border-radius:8px;background:#ccfbf1;color:#0f766e;display:flex;align-items:center;justify-content:center;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
            </div>
            <div style="font-size:11px;font-weight:700;color:#0f766e;text-transform:uppercase;">Online Payment</div>
            <div style="font-size:16px;font-weight:900;color:#0f172a;margin-top:5px;">Rs. {{ number_format($kpis['online_payment'], 0) }}</div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#f5f3ff 0%,#ffffff 100%);border-color:#ddd6fe;text-align:center;">
            <div style="width:30px;height:30px;margin:0 auto 6px;border-radius:8px;background:#ede9fe;color:#6d28d9;display:flex;align-items:center;justify-content:center;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div style="font-size:11px;font-weight:700;color:#6d28d9;text-transform:uppercase;">Advance Payment</div>
            <div style="font-size:16px;font-weight:900;color:#4c1d95;margin-top:5px;">Rs. {{ number_format($kpis['advance_payment'], 0) }}</div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(180deg,#fefce8 0%,#ffffff 100%);border-color:#fde047;text-align:center;">
            <div style="width:30px;height:30px;margin:0 auto 6px;border-radius:8px;background:#fee2e2;color:#dc2626;display:flex;align-items:center;justify-content:center;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;">Balance Amount</div>
            <div style="font-size:16px;font-weight:900;color:#dc2626;margin-top:5px;">Rs. {{ number_format($kpis['balance_amount'], 0) }}</div>
        </div>
    </div>

    <!-- Row 2: Quick Actions (4 Big Tile Buttons) + Payment Trend (Bill Amount) -->
    <div class="chq-dash-split-50">
        <!-- Quick Actions -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="chq-step-num">+</span>
                    <span>Quick Actions</span>
                </div>
            </div>
            <div class="chq-card-body">
                <div class="chq-qa-grid">
                    <a href="{{ route('cheques.create') }}" class="chq-qa-tile" style="background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);">
                        <span class="chq-qa-icon">
                            <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        </span>
                        <span>New Cheque Entry</span>
                    </a>

                    <a href="{{ route('cheques.edit') }}" class="chq-qa-tile" style="background:linear-gradient(135deg,#0d62d9 0%,#1e40af 100%);">
                        <span class="chq-qa-icon">
                            <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </span>
                        <span>Edit Cheque Entry</span>
                    </a>

                    <a href="{{ route('cheques.list') }}" class="chq-qa-tile" style="background:linear-gradient(135deg,#7c3aed 0%,#5b21b6 100%);">
                        <span class="chq-qa-icon">
                            <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        </span>
                        <span>Cheque List</span>
                    </a>

                    <a href="{{ route('cheques.reports.details') }}" class="chq-qa-tile" style="background:linear-gradient(135deg,#ea580c 0%,#c2410c 100%);">
                        <span class="chq-qa-icon">
                            <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </span>
                        <span>Cheque Details Report</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Payment Trend (Bill Amount vs Net Payable) -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Payment Trend (Bill Amount)</span>
                </div>
            </div>
            <div class="chq-card-body">
                @php
                    $netTrendVals = $trendNetPayables ?? $trendChequeAmounts;
                    $maxChartVal = max(1, max($trendChequeAmounts ?: [0]), max($netTrendVals ?: [0]));
                    $barCount = max(1, count($trendLabels));
                    $svgW = 600;
                    $svgH = 205;
                    $padL = 54;
                    $padB = 30;
                    $padT = 26;
                    $plotW = $svgW - $padL - 18;
                    $plotH = $svgH - $padB - $padT;
                    $slotW = $plotW / $barCount;
                    $netLinePoints = [];
                @endphp

                <div style="width:100%;overflow-x:auto;">
                    <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" style="width:100%;height:200px;display:block;">
                        <defs>
                            <linearGradient id="chqBarGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#3b82f6"/>
                                <stop offset="100%" stop-color="#1d4ed8"/>
                            </linearGradient>
                        </defs>

                        @for($g = 0; $g <= 4; $g++)
                            @php
                                $gy = $padT + ($plotH * $g / 4);
                                $gVal = $maxChartVal * (4 - $g) / 4;
                            @endphp
                            <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - 14 }}" y2="{{ $gy }}" stroke="#e2e8f0" stroke-dasharray="3,3" />
                            <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="10" fill="#64748b" font-weight="600">{{ $gVal >= 1000 ? round($gVal / 1000, 1) . 'k' : round($gVal) }}</text>
                        @endfor

                        @foreach($trendLabels as $idx => $lbl)
                            @php
                                $val = (float) ($trendChequeAmounts[$idx] ?? 0);
                                $netVal = (float) ($netTrendVals[$idx] ?? 0);
                                $barW = min(54, max(22, $slotW * 0.44));
                                $barX = $padL + ($idx * $slotW) + (($slotW - $barW) / 2);
                                $barH = $maxChartVal > 0 ? (($val / $maxChartVal) * $plotH) : 0;
                                $barY = $padT + $plotH - $barH;
                                $cx = $padL + ($idx * $slotW) + ($slotW / 2);
                                $netY = $padT + $plotH - ($maxChartVal > 0 ? (($netVal / $maxChartVal) * $plotH) : 0);
                                $netLinePoints[] = round($cx, 1) . ',' . round($netY, 1);
                            @endphp

                            <rect x="{{ $barX }}" y="{{ $barY }}" width="{{ $barW }}" height="{{ max(3, $barH) }}" rx="4" fill="url(#chqBarGrad)" />
                            <text x="{{ $cx }}" y="{{ max(12, $barY - 5) }}" text-anchor="middle" font-size="9.5" fill="#1e3a8a" font-weight="800">
                                Rs. {{ $val >= 1000 ? number_format($val / 1000, 1) . 'k' : number_format($val, 0) }}
                            </text>
                            <text x="{{ $cx }}" y="{{ $svgH - 8 }}" text-anchor="middle" font-size="10.5" fill="#334155" font-weight="700">{{ $lbl }}</text>
                        @endforeach

                        @if(count($netLinePoints) > 1)
                            <polyline fill="none" stroke="#f59e0b" stroke-width="2.5" points="{{ implode(' ', $netLinePoints) }}" />
                        @endif
                        @foreach($netLinePoints as $pt)
                            @php [$px, $py] = explode(',', $pt); @endphp
                            <circle cx="{{ $px }}" cy="{{ $py }}" r="4.5" fill="#ffffff" stroke="#f59e0b" stroke-width="2.5" />
                        @endforeach
                    </svg>
                </div>

                <div style="display:flex;align-items:center;justify-content:center;gap:20px;margin-top:6px;font-size:11.5px;font-weight:700;">
                    <span style="display:inline-flex;align-items:center;gap:6px;color:#1d4ed8;">
                        <span style="width:12px;height:12px;border-radius:3px;background:#2563eb;display:inline-block;"></span>
                        Bill Amount
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:6px;color:#d97706;">
                        <span style="width:14px;height:3px;background:#f59e0b;display:inline-block;position:relative;"></span>
                        Net Payable
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Recent Cheque Entries (8 Columns) + Advance Payment Summary (Purple Header) -->
    <div class="chq-dash-split-75">
        <!-- Recent Cheque Entries -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Recent Cheque Entries</span>
                </div>
                <a href="{{ route('cheques.list') }}" style="background:#ffffff;color:#0d62d9;font-size:11.5px;font-weight:800;padding:4px 12px;border-radius:6px;text-decoration:none;">View All</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="chq-table-navy">
                    <thead>
                        <tr>
                            <th style="text-align:center;width:44px;">S.#</th>
                            <th style="text-align:left;">Batch No.</th>
                            <th style="text-align:left;">Cost Centre</th>
                            <th style="text-align:left;">Department Name</th>
                            <th style="text-align:center;">Entry Date</th>
                            <th style="text-align:center;">Cheques</th>
                            <th style="text-align:right;">Net Payable</th>
                            <th style="text-align:center;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBatches as $idx => $b)
                            @php $s = $b->sheetSummary('department_copy'); @endphp
                            <tr>
                                <td style="text-align:center;font-weight:700;color:#475569;">{{ $idx + 1 }}</td>
                                <td style="font-weight:800;">
                                    <a href="{{ route('cheques.batch.edit', $b) }}" style="color:#0d62d9;text-decoration:none;">{{ $b->batch_no }}</a>
                                </td>
                                <td style="font-weight:600;color:#334155;">{{ $b->cost_center ?: '-' }}</td>
                                <td style="font-weight:700;color:#0f172a;">{{ $b->department_name ?: ($b->department?->name ?? '-') }}</td>
                                <td style="text-align:center;color:#475569;">{{ $b->entry_date?->format('d-m-Y') }}</td>
                                <td style="text-align:center;font-weight:800;">{{ $s['count'] }}</td>
                                <td class="chq-net-cell" style="text-align:right;">Rs. {{ number_format($s['netPayable'], 0) }}</td>
                                <td style="text-align:center;">
                                    @if(in_array($b->status, ['saved', 'completed', null], true))
                                        <span style="display:inline-flex;align-items:center;gap:3px;padding:3px 9px;border-radius:9999px;background:#dcfce7;color:#166534;font-size:11px;font-weight:800;">&#10003; Completed</span>
                                    @else
                                        <span style="display:inline-flex;align-items:center;gap:3px;padding:3px 9px;border-radius:9999px;background:#dbeafe;color:#1e40af;font-size:11px;font-weight:800;">In Process</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="padding:26px;text-align:center;color:#94a3b8;font-weight:600;">No cheque batches created yet. Click <strong>New Cheque Entry</strong> to begin.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Advance Payment Summary (Purple Header) -->
        <div class="chq-section-card" style="display:flex;flex-direction:column;">
            <div class="chq-section-bar-purple">
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Advance Payment Summary</span>
                </div>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:10px;justify-content:center;flex:1;">
                <div class="chq-adv-row" style="background:#eff6ff;border-color:#bfdbfe;">
                    <span style="font-weight:700;color:#1e3a8a;">Total Advance Payment</span>
                    <span style="font-weight:900;color:#0f172a;font-size:14px;">Rs. {{ number_format($advanceData['total_debit'], 2) }}</span>
                </div>
                <div class="chq-adv-row" style="background:#ecfdf5;border-color:#a7f3d0;">
                    <span style="font-weight:700;color:#065f46;">Adjusted in Cheque(s)</span>
                    <span style="font-weight:900;color:#047857;font-size:14px;">Rs. {{ number_format($advanceData['total_credit'], 2) }}</span>
                </div>
                <div class="chq-adv-row" style="background:#fef9c3;border-color:#fde047;">
                    <span style="font-weight:800;color:#854d0e;">Remaining Advance Payment</span>
                    <span style="font-weight:900;color:#dc2626;font-size:14.5px;">Rs. {{ number_format($advanceData['net_advance'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Department Wise Summary (Net Payable) + Key Information -->
    <div class="chq-dash-split-75">
        <!-- Department Wise Summary -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Department Wise Summary (Net Payable)</span>
                </div>
                <a href="{{ route('cheques.reports.summary') }}" style="background:#ffffff;color:#0d62d9;font-size:11.5px;font-weight:800;padding:4px 12px;border-radius:6px;text-decoration:none;">Summary Report</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="chq-table-navy">
                    <thead>
                        <tr>
                            <th style="text-align:center;width:44px;">S.#</th>
                            <th style="text-align:left;">Cost Centre</th>
                            <th style="text-align:left;">Department Name</th>
                            <th style="text-align:center;">Batches</th>
                            <th style="text-align:center;">Cheques</th>
                            <th style="text-align:right;">Net Payable (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totBat = 0; $totChq = 0; $totNet = 0; @endphp
                        @forelse($departmentSummary as $idx => $ds)
                            @php
                                $totBat += $ds['batch_count'];
                                $totChq += $ds['cheques_count'];
                                $totNet += $ds['net'];
                            @endphp
                            <tr>
                                <td style="text-align:center;font-weight:700;color:#475569;">{{ $idx + 1 }}</td>
                                <td style="font-weight:700;color:#334155;">{{ $ds['cost_center'] }}</td>
                                <td style="font-weight:800;color:#0f172a;">{{ $ds['department_name'] }}</td>
                                <td style="text-align:center;font-weight:700;">{{ $ds['batch_count'] }}</td>
                                <td style="text-align:center;font-weight:700;">{{ $ds['cheques_count'] }}</td>
                                <td class="chq-net-cell" style="text-align:right;">Rs. {{ number_format($ds['net'], 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:24px;text-align:center;color:#94a3b8;font-weight:600;">No department cheque summaries recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($departmentSummary) > 0)
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align:right;background:#0a3678;color:#ffffff;">Total</td>
                                <td style="text-align:center;background:#0a3678;color:#ffffff;">{{ number_format($totBat) }}</td>
                                <td style="text-align:center;background:#0a3678;color:#ffffff;">{{ number_format($totChq) }}</td>
                                <td style="text-align:right;background:#0a3678;color:#fef08a;">Rs. {{ number_format($totNet, 0) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Key Information -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="chq-step-num">i</span>
                    <span>Key Information</span>
                </div>
            </div>
            <div class="chq-card-body" style="display:flex;flex-direction:column;gap:11px;font-size:12.5px;color:#334155;">
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <span style="color:#16a34a;font-weight:900;font-size:14px;line-height:1.2;">&#10004;</span>
                    <span><strong>Two-Sheet System:</strong> Sheet-1 tracks <strong>Department Copy</strong> and Sheet-2 tracks <strong>Office Record</strong> independently.</span>
                </div>
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <span style="color:#16a34a;font-weight:900;font-size:14px;line-height:1.2;">&#10004;</span>
                    <span><strong>Auto Deductions:</strong> 18% GST, 5.5% &amp; 15% I.Tax, 15% SST, and Contractor Commission sum automatically.</span>
                </div>
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <span style="color:#16a34a;font-weight:900;font-size:14px;line-height:1.2;">&#10004;</span>
                    <span><strong>Online Transfer Fee:</strong> Calculated as <strong>Rs. 100 &times; Total Cheques</strong> in the batch.</span>
                </div>
                <div style="display:flex;align-items:flex-start;gap:9px;">
                    <span style="color:#16a34a;font-weight:900;font-size:14px;line-height:1.2;">&#10004;</span>
                    <span><strong>Advance Reconciliation:</strong> Remaining advance balance updates dynamically from the Advance Payment ledger.</span>
                </div>
            </div>
        </div>
    </div>
@endcomponent
