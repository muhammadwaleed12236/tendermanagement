@component('cheques._layout', ['title' => 'Cheque Management Dashboard', 'periodLabel' => $periodLabel])
    <!-- 7 Pastel KPI Cards -->
    <div class="chq-kpi-7">
        <div class="chq-kpi" style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); border-color: #bfdbfe;">
            <div class="text-[11px] font-bold text-blue-700 uppercase tracking-wider">Total Batches</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($kpis['total_batches']) }}</div>
            <div class="text-[11px] text-blue-600 font-semibold mt-0.5">Saved Cheque Batches</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%); border-color: #c7d2fe;">
            <div class="text-[11px] font-bold text-indigo-700 uppercase tracking-wider">Total Cheques</div>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($kpis['total_cheques']) }}</div>
            <div class="text-[11px] text-indigo-600 font-semibold mt-0.5">Department Copy (Sheet-1)</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%); border-color: #a7f3d0;">
            <div class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Total Bill Amount</div>
            <div class="text-lg font-black text-slate-900 mt-1">Rs. {{ number_format($kpis['total_bill_amount'], 0) }}</div>
            <div class="text-[11px] text-emerald-600 font-semibold mt-0.5">Gross Billed Value</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%); border-color: #fecdd3;">
            <div class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Total Deduction</div>
            <div class="text-lg font-black text-slate-900 mt-1">Rs. {{ number_format($kpis['total_deduction'], 0) }}</div>
            <div class="text-[11px] text-rose-600 font-semibold mt-0.5">Taxes &amp; Commission</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%); border-color: #fde68a;">
            <div class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">Online Payment</div>
            <div class="text-lg font-black text-slate-900 mt-1">Rs. {{ number_format($kpis['online_payment'], 0) }}</div>
            <div class="text-[11px] text-amber-700 font-semibold mt-0.5">Rs. 100 &times; {{ $kpis['total_cheques'] }} Cheques</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #ecfeff 0%, #ffffff 100%); border-color: #a5f3fc;">
            <div class="text-[11px] font-bold text-cyan-700 uppercase tracking-wider">Advance Payment</div>
            <div class="text-lg font-black text-slate-900 mt-1">Rs. {{ number_format($kpis['advance_payment'], 0) }}</div>
            <div class="text-[11px] text-cyan-700 font-semibold mt-0.5">Auto from Advance Module</div>
        </div>
        <div class="chq-kpi" style="background: linear-gradient(135deg, #f5f3ff 0%, #fef9c3 100%); border-color: #ddd6fe;">
            <div class="text-[11px] font-bold text-purple-800 uppercase tracking-wider">Balance Amount</div>
            <div class="text-lg font-black text-slate-900 mt-1">Rs. {{ number_format($kpis['balance_amount'], 0) }}</div>
            <div class="text-[11px] text-purple-700 font-semibold mt-0.5">Net Payable &minus; Advance</div>
        </div>
    </div>

    <!-- Quick Actions Strip -->
    <div class="chq-card p-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide">Quick Actions</h2>
                <p class="text-xs text-slate-500">Create, edit, filter, or print two-sheet cheque batches and treasury reconciliation reports.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('cheques.create') }}" class="chq-btn chq-btn-green">+ New Cheque Entry</a>
                <a href="{{ route('cheques.edit') }}" class="chq-btn chq-btn-blue">Edit Cheque Entry</a>
                <a href="{{ route('cheques.list') }}" class="chq-btn chq-btn-purple">Cheque List</a>
                <a href="{{ route('cheques.reports.details') }}" class="chq-btn chq-btn-orange">Cheque Details Report</a>
                <a href="{{ route('cheques.reports.summary') }}" class="chq-btn chq-btn-slate">Summary Report</a>
            </div>
        </div>
    </div>

    <!-- Middle Row: Payment Trend Chart + Advance Payment Summary & Key Information -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Payment Trend Chart (7 cols) -->
        <div class="lg:col-span-7 chq-card p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Payment Trend</h3>
                    <p class="text-xs text-slate-500">Cheque Amounts vs Total Deductions (Department Copy Sheet-1)</p>
                </div>
                <div class="flex items-center gap-3 text-[11px] font-bold">
                    <span class="inline-flex items-center gap-1.5 text-blue-700"><span class="w-3 h-3 rounded-sm bg-blue-600 inline-block"></span> Cheque Amount</span>
                    <span class="inline-flex items-center gap-1.5 text-rose-600"><span class="w-3 h-1 rounded bg-rose-500 inline-block"></span> Total Deduction</span>
                </div>
            </div>

            @php
                $maxChartVal = max(1, max($trendChequeAmounts ?: [0]), max($trendDeductions ?: [0]));
                $barCount = max(1, count($trendLabels));
                $svgW = 620;
                $svgH = 220;
                $padL = 56;
                $padB = 34;
                $plotW = $svgW - $padL - 20;
                $plotH = $svgH - $padB - 20;
                $slotW = $plotW / $barCount;
                $linePoints = [];
            @endphp

            <div class="w-full overflow-x-auto">
                <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-56">
                    @for($g = 0; $g <= 4; $g++)
                        @php
                            $gy = 20 + ($plotH * $g / 4);
                            $gVal = $maxChartVal * (4 - $g) / 4;
                        @endphp
                        <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - 15 }}" y2="{{ $gy }}" stroke="#e2e8f0" stroke-dasharray="3,3" />
                        <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="10" fill="#64748b" font-weight="600">{{ $gVal >= 1000 ? round($gVal / 1000, 1) . 'k' : round($gVal) }}</text>
                    @endfor

                    @foreach($trendLabels as $idx => $lbl)
                        @php
                            $val = $trendChequeAmounts[$idx] ?? 0;
                            $dedVal = $trendDeductions[$idx] ?? 0;
                            $barH = ($val / $maxChartVal) * $plotH;
                            $barW = min(46, max(20, $slotW * 0.45));
                            $cx = $padL + ($slotW * $idx) + ($slotW / 2);
                            $bx = $cx - ($barW / 2);
                            $by = 20 + ($plotH - $barH);
                            $ly = 20 + ($plotH - (($dedVal / $maxChartVal) * $plotH));
                            $linePoints[] = round($cx, 1) . ',' . round($ly, 1);
                        @endphp
                        <rect x="{{ $bx }}" y="{{ $by }}" width="{{ $barW }}" height="{{ max(2, $barH) }}" rx="4" fill="#2563eb" opacity="0.86" />
                        <text x="{{ $cx }}" y="{{ $svgH - 12 }}" text-anchor="middle" font-size="10.5" fill="#475569" font-weight="700">{{ $lbl }}</text>
                    @endforeach

                    @if(count($linePoints) > 1)
                        <polyline fill="none" stroke="#e11d48" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" points="{{ implode(' ', $linePoints) }}" />
                    @endif
                    @foreach($linePoints as $pt)
                        @php [$px, $py] = explode(',', $pt); @endphp
                        <circle cx="{{ $px }}" cy="{{ $py }}" r="4.5" fill="#e11d48" stroke="#ffffff" stroke-width="1.5" />
                    @endforeach
                </svg>
            </div>
        </div>

        <!-- Right Column: Advance Payment Summary + Key Information (5 cols) -->
        <div class="lg:col-span-5 space-y-4">
            <div class="chq-card p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-extrabold text-slate-900">Advance Payment Summary</h3>
                    <a href="{{ route('advance-payments.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline">Open Advance Module &rarr;</a>
                </div>
                <div class="grid grid-cols-3 gap-2.5 mb-3">
                    <div class="p-2.5 rounded-lg bg-rose-50 border border-rose-200">
                        <div class="text-[10.5px] font-bold text-rose-700 uppercase">Total Debit</div>
                        <div class="text-sm font-black text-slate-900 mt-0.5">Rs. {{ number_format($advanceData['total_debit'], 0) }}</div>
                    </div>
                    <div class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200">
                        <div class="text-[10.5px] font-bold text-emerald-700 uppercase">Total Credit</div>
                        <div class="text-sm font-black text-slate-900 mt-0.5">Rs. {{ number_format($advanceData['total_credit'], 0) }}</div>
                    </div>
                    <div class="p-2.5 rounded-lg bg-cyan-50 border border-cyan-200">
                        <div class="text-[10.5px] font-bold text-cyan-800 uppercase">Net Advance</div>
                        <div class="text-sm font-black text-slate-900 mt-0.5">Rs. {{ number_format($advanceData['net_advance'], 0) }}</div>
                    </div>
                </div>
                <div class="max-h-36 overflow-y-auto border border-slate-200 rounded-lg">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-2.5 py-1.5 text-left font-bold">Cost Centre</th>
                                <th class="px-2.5 py-1.5 text-left font-bold">Department Name</th>
                                <th class="px-2.5 py-1.5 text-right font-bold">Net Advance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($advanceData['by_department'] as $advRow)
                                <tr>
                                    <td class="px-2.5 py-1.5 font-semibold text-slate-600">{{ $advRow['cost_center'] }}</td>
                                    <td class="px-2.5 py-1.5 font-semibold text-slate-800">{{ $advRow['department_name'] }}</td>
                                    <td class="px-2.5 py-1.5 text-right font-extrabold text-cyan-800">Rs. {{ number_format($advRow['net_advance'], 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-3 py-3 text-center text-slate-400">No advance balances recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="chq-card p-4 bg-gradient-to-br from-slate-50 to-blue-50/60 border-blue-200">
                <h3 class="text-sm font-extrabold text-slate-900 mb-2">Key Information</h3>
                <ul class="text-xs text-slate-700 space-y-1.5 list-disc list-inside">
                    <li><strong>Two Independent Sheets:</strong> Department Copy (Sheet-1) &amp; Office Record (Sheet-2) are saved independently per batch.</li>
                    <li><strong>Online Payment:</strong> Automatically calculated at <strong>Rs. 100 &times; Total Cheques</strong> (Sheet-1).</li>
                    <li><strong>Advance Payment:</strong> Fetched live from <strong>Advance Payment Module</strong> (Total Debit &minus; Total Credit).</li>
                    <li><strong>Balance Amount:</strong> Net Payable (Department Copy) &minus; Advance Payment.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Recent Cheque Entries -->
    <div class="chq-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Recent Cheque Entries</h3>
                <p class="text-xs text-slate-500">Latest saved cheque batches across departments</p>
            </div>
            <a href="{{ route('cheques.list') }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">View All &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full chq-table-navy">
                <thead>
                    <tr>
                        <th class="text-left">Batch No.</th>
                        <th class="text-left">Entry Date</th>
                        <th class="text-left">Cost Centre</th>
                        <th class="text-left">Department Name</th>
                        <th class="text-center">Sheet-1 Cheques</th>
                        <th class="text-right">Bill Amount</th>
                        <th class="text-right">Total Deduction</th>
                        <th class="text-right">Amount to be Paid Dept.</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBatches as $batch)
                        @php $s = $batch->sheetSummary('department_copy'); @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="font-extrabold text-blue-700">
                                <a href="{{ route('cheques.batch.edit', $batch) }}" class="hover:underline">{{ $batch->batch_no }}</a>
                            </td>
                            <td>{{ $batch->entry_date?->format('d M Y') }}</td>
                            <td class="font-semibold text-slate-700">{{ $batch->cost_center ?: '-' }}</td>
                            <td class="font-semibold text-slate-900">{{ $batch->department_name ?: ($batch->department?->name ?? '-') }}</td>
                            <td class="text-center font-bold">{{ $s['count'] }}</td>
                            <td class="text-right font-semibold">Rs. {{ number_format($s['billAmt'], 2) }}</td>
                            <td class="text-right text-rose-700 font-semibold">Rs. {{ number_format($s['deduction'], 2) }}</td>
                            <td class="text-right chq-net-cell">Rs. {{ number_format($s['netPayable'], 2) }}</td>
                            <td class="text-center">
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">&#10003; Saved</span>
                            </td>
                            <td class="text-center whitespace-nowrap">
                                <a href="{{ route('cheques.batch.edit', $batch) }}" class="text-xs font-bold text-blue-600 hover:underline mr-2">Edit</a>
                                <a href="{{ route('cheques.reports.details', ['batch_id' => $batch->id]) }}" class="text-xs font-bold text-orange-600 hover:underline">Report</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-8 text-center text-slate-500 font-semibold">
                                No cheque batches saved yet. Click <a href="{{ route('cheques.create') }}" class="text-blue-600 underline">+ New Cheque Entry</a> to import Sheet-1 &amp; Sheet-2 Excel data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Department Wise Summary (Net Payable) -->
    <div class="chq-card overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Department Wise Summary (Net Payable)</h3>
                <p class="text-xs text-slate-500">Consolidated Department Copy totals minus dynamic Advance Payment per department</p>
            </div>
            <a href="{{ route('cheques.reports.summary') }}" class="text-xs font-bold text-indigo-700 hover:underline">Full Summary Report &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full chq-table-navy">
                <thead>
                    <tr>
                        <th class="text-left">Cost Centre</th>
                        <th class="text-left">Department Name</th>
                        <th class="text-center">Batches</th>
                        <th class="text-center">Cheques</th>
                        <th class="text-right">Bill Amount</th>
                        <th class="text-right">Total Deduction</th>
                        <th class="text-right">Online Payment</th>
                        <th class="text-right">Net Payable (Dept)</th>
                        <th class="text-right">Advance Payment</th>
                        <th class="text-right">Balance Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sumBatches = 0; $sumChq = 0; $sumBill = 0; $sumDed = 0; $sumOnline = 0; $sumNet = 0; $sumAdv = 0; $sumBal = 0;
                    @endphp
                    @forelse($departmentSummary as $row)
                        @php
                            $sumBatches += $row['batch_count'];
                            $sumChq += $row['cheques_count'];
                            $sumBill += $row['bill'];
                            $sumDed += $row['ded'];
                            $sumOnline += $row['online'];
                            $sumNet += $row['net'];
                            $sumAdv += $row['adv'];
                            $sumBal += $row['bal'];
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="font-semibold text-slate-700">{{ $row['cost_center'] }}</td>
                            <td class="font-bold text-slate-900">{{ $row['department_name'] }}</td>
                            <td class="text-center">{{ $row['batch_count'] }}</td>
                            <td class="text-center font-bold">{{ $row['cheques_count'] }}</td>
                            <td class="text-right">Rs. {{ number_format($row['bill'], 2) }}</td>
                            <td class="text-right text-rose-700">Rs. {{ number_format($row['ded'], 2) }}</td>
                            <td class="text-right">Rs. {{ number_format($row['online'], 2) }}</td>
                            <td class="text-right chq-net-cell">Rs. {{ number_format($row['net'], 2) }}</td>
                            <td class="text-right text-cyan-700 font-bold">Rs. {{ number_format($row['adv'], 2) }}</td>
                            <td class="text-right font-extrabold {{ $row['bal'] < 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rs. {{ number_format($row['bal'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="py-6 text-center text-slate-400">No department cheque summaries available.</td></tr>
                    @endforelse
                </tbody>
                @if(!empty($departmentSummary))
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-left">TOTAL</td>
                            <td class="text-center">{{ $sumBatches }}</td>
                            <td class="text-center">{{ $sumChq }}</td>
                            <td class="text-right">Rs. {{ number_format($sumBill, 2) }}</td>
                            <td class="text-right text-rose-700">Rs. {{ number_format($sumDed, 2) }}</td>
                            <td class="text-right">Rs. {{ number_format($sumOnline, 2) }}</td>
                            <td class="text-right chq-net-cell">Rs. {{ number_format($sumNet, 2) }}</td>
                            <td class="text-right text-cyan-800">Rs. {{ number_format($sumAdv, 2) }}</td>
                            <td class="text-right">Rs. {{ number_format($sumBal, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endcomponent
