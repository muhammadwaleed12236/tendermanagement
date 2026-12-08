@component('cheques._layout', ['title' => 'Cheque Details Report', 'periodLabel' => $reportPeriod])
    <!-- Filters Bar -->
    <div class="chq-card p-4 no-print">
        <form method="GET" action="{{ route('cheques.reports.details') }}" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:12px;">
            <div style="flex:1 1 200px;min-width:180px;">
                <label class="block text-xs font-bold text-slate-700 mb-1">Batch No.</label>
                <select name="batch_id" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
                    <option value="">All Batches (Combined)</option>
                    @foreach($allBatches as $b)
                        <option value="{{ $b->id }}" {{ (string) request('batch_id') === (string) $b->id ? 'selected' : '' }}>
                            {{ $b->batch_no }} &mdash; {{ $b->department_name ?: ($b->department?->name ?? 'General') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1 1 150px;min-width:140px;">
                <label class="block text-xs font-bold text-slate-700 mb-1">Cost Centre</label>
                <select name="cost_center" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
                    <option value="">All Cost Centres</option>
                    @foreach($costCenters as $cc)
                        <option value="{{ $cc }}" {{ request('cost_center') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1 1 170px;min-width:155px;">
                <label class="block text-xs font-bold text-slate-700 mb-1">Department Name</label>
                <select name="department_id" class="w-full rounded-lg border-slate-300 text-xs font-semibold">
                    <option value="">All Departments</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:0 0 auto;">
                <label class="block text-xs font-bold text-slate-700 mb-1">Report Type</label>
                <div style="display:inline-flex;align-items:center;gap:14px;white-space:nowrap;height:36px;" class="bg-slate-50 border border-slate-300 rounded-lg px-3 text-xs font-bold">
                    <label class="inline-flex items-center gap-1.5 cursor-pointer text-blue-900">
                        <input type="radio" name="report_type" value="department_copy" {{ $reportType === 'department_copy' ? 'checked' : '' }}>
                        <span>Department Copy (Sheet-1)</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer text-emerald-900">
                        <input type="radio" name="report_type" value="office_record" {{ $reportType === 'office_record' ? 'checked' : '' }}>
                        <span>Office Record (Sheet-2)</span>
                    </label>
                </div>
            </div>
            <div style="flex:0 0 auto;">
                <button type="submit" class="chq-btn chq-btn-navy" style="height:36px;">View Report</button>
            </div>
        </form>
    </div>

    <!-- Centered Title Banner + Report Period -->
    <div class="chq-card p-6">
        <div class="text-center border-b-2 border-slate-800 pb-4 mb-5">
            <h2 class="text-xl font-black tracking-wide text-[#0f294a] uppercase">
                {{ $reportType === 'office_record' ? 'CHEQUE DETAILS – OFFICE RECORD (SHEET-2)' : 'CHEQUE DETAILS – DEPARTMENT COPY (SHEET-1)' }}
            </h2>
            <p class="text-xs font-bold text-slate-600 mt-1">
                Report Period: <span class="text-slate-900">{{ $reportPeriod }}</span>
                @if($selectedBatch)
                    &nbsp;&bull;&nbsp; Batch No.: <span class="text-blue-700">{{ $selectedBatch->batch_no }}</span>
                    &nbsp;&bull;&nbsp; Cost Centre: <span class="text-slate-900">{{ $selectedBatch->cost_center ?: '-' }}</span>
                    &nbsp;&bull;&nbsp; Department: <span class="text-slate-900">{{ $selectedBatch->department_name ?: ($selectedBatch->department?->name ?? '-') }}</span>
                @endif
            </p>
        </div>

        <!-- Detailed Cheque Items Table -->
        <div class="overflow-x-auto border border-slate-200 rounded-lg mb-6">
            <table class="w-full chq-table-navy">
                <thead>
                    <tr>
                        <th class="text-center">S.#</th>
                        <th class="text-left">Company Name</th>
                        <th class="text-left">Token #</th>
                        <th class="text-left">Cheque # / Doc #</th>
                        <th class="text-center">Cheque Date</th>
                        <th class="text-right">Cheque Amount</th>
                        <th class="text-right">Bill Amount</th>
                        <th class="text-right">18% GST</th>
                        <th class="text-right">5.5% I.Tax</th>
                        <th class="text-right">15% I.Tax</th>
                        <th class="text-right">15% SST</th>
                        <th class="text-right">Contractor Comm.</th>
                        <th class="text-right">Total Deduction</th>
                        <th class="text-right">Amount to be Paid Dept.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $idx => $c)
                        <tr class="hover:bg-slate-50">
                            <td class="text-center font-bold">{{ $idx + 1 }}</td>
                            <td class="font-semibold text-slate-900">{{ $c->company_name }}</td>
                            <td class="font-mono font-semibold">{{ $c->token_number }}</td>
                            <td class="font-mono font-bold text-slate-800">{{ $c->document_number }}</td>
                            <td class="text-center">{{ $c->cheque_date?->format('d-m-Y') }}</td>
                            <td class="text-right">{{ number_format((float)$c->cheque_amount, 2) }}</td>
                            <td class="text-right font-semibold">{{ number_format((float)$c->bill_amount, 2) }}</td>
                            <td class="text-right">{{ number_format((float)$c->gst_amount, 2) }}</td>
                            <td class="text-right">{{ number_format((float)$c->itax_5_5_amount, 2) }}</td>
                            <td class="text-right">{{ number_format((float)$c->itax_15_amount, 2) }}</td>
                            <td class="text-right">{{ number_format((float)$c->sst_amount, 2) }}</td>
                            <td class="text-right">{{ number_format((float)$c->xyz_commission, 2) }}</td>
                            <td class="text-right text-rose-700 font-bold">{{ number_format((float)$c->total_deduction, 2) }}</td>
                            <td class="text-right chq-net-cell">{{ number_format((float)$c->amount_to_paid_department, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="py-8 text-center text-slate-400 font-semibold">No cheque records found in {{ $reportType === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)' }} for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-left">TOTAL ({{ $summary['count'] }} Cheques)</td>
                        <td class="text-right">{{ number_format($summary['cheque_amount'], 2) }}</td>
                        <td class="text-right">{{ number_format($summary['bill_amount'], 2) }}</td>
                        <td class="text-right">{{ number_format($summary['gst_amount'], 2) }}</td>
                        <td class="text-right">{{ number_format($summary['itax_5_5_amount'], 2) }}</td>
                        <td class="text-right">{{ number_format($summary['itax_15_amount'], 2) }}</td>
                        <td class="text-right">{{ number_format($summary['sst_amount'], 2) }}</td>
                        <td class="text-right">{{ number_format($summary['xyz_commission'], 2) }}</td>
                        <td class="text-right text-rose-700">{{ number_format($summary['total_deduction'], 2) }}</td>
                        <td class="text-right chq-net-cell">{{ number_format($summary['amount_to_paid_department'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Bottom Info Grid: Report Information | Payment Summary | Advance Payment Details | Key Logic (Applied) -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                <h4 class="font-extrabold text-slate-900 uppercase border-b border-slate-200 pb-1.5 mb-2">Report Information</h4>
                <div class="flex justify-between"><span class="text-slate-500">Sheet Mode:</span><span class="font-bold">{{ $reportType === 'office_record' ? 'Office Record (Sheet-2)' : 'Department Copy (Sheet-1)' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Total Cheques:</span><span class="font-bold">{{ $summary['count'] }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Generated On:</span><span class="font-bold">{{ now()->format('d M Y, h:i A') }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Batch Reference:</span><span class="font-bold">{{ $selectedBatch?->batch_no ?? 'Combined Filter' }}</span></div>
            </div>

            <div class="p-4 rounded-xl bg-amber-50/60 border border-amber-200 text-xs space-y-1.5">
                <h4 class="font-extrabold text-amber-900 uppercase border-b border-amber-200 pb-1.5 mb-2">Payment Summary</h4>
                <div class="flex justify-between"><span class="text-slate-600">Total Bill Amount:</span><span class="font-bold">Rs. {{ number_format($summary['bill_amount'], 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Total Deduction:</span><span class="font-bold text-rose-700">Rs. {{ number_format($summary['total_deduction'], 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Online Payment (Rs. 100/chq):</span><span class="font-bold">Rs. {{ number_format($summary['online_fee'], 2) }}</span></div>
                <div class="flex justify-between pt-1 border-t border-amber-200"><span class="font-extrabold text-amber-950">Net Payable (Dept):</span><span class="font-black text-amber-950">Rs. {{ number_format($summary['amount_to_paid_department'], 2) }}</span></div>
            </div>

            <div class="p-4 rounded-xl bg-cyan-50/70 border border-cyan-200 text-xs space-y-1.5">
                <h4 class="font-extrabold text-cyan-900 uppercase border-b border-cyan-200 pb-1.5 mb-2">Advance Payment Details</h4>
                <div class="flex justify-between"><span class="text-slate-600">Advance Debit (Udhar):</span><span class="font-bold text-rose-700">Rs. {{ number_format($advanceData['total_debit'], 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Advance Recovered:</span><span class="font-bold text-emerald-700">Rs. {{ number_format($advanceData['total_credit'], 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Net Advance Balance:</span><span class="font-extrabold text-cyan-900">Rs. {{ number_format($advanceData['net_advance'], 2) }}</span></div>
                <div class="flex justify-between pt-1 border-t border-cyan-200"><span class="font-extrabold text-slate-900">Final Balance Amount:</span><span class="font-black {{ $balanceAmount < 0 ? 'text-rose-700' : 'text-emerald-800' }}">Rs. {{ number_format($balanceAmount, 2) }}</span></div>
            </div>

            <div class="p-4 rounded-xl bg-indigo-50/60 border border-indigo-200 text-xs space-y-1">
                <h4 class="font-extrabold text-indigo-900 uppercase border-b border-indigo-200 pb-1.5 mb-2">Key Logic (Applied)</h4>
                <p>1. <strong>Deduction:</strong> 18% GST + 5.5% I.Tax + 15% I.Tax + 15% SST + Contractor Comm.</p>
                <p>2. <strong>Online Fee:</strong> Rs. 100 &times; Total Cheques.</p>
                <p>3. <strong>Net Payable:</strong> Bill Amount &minus; Total Deduction.</p>
                <p>4. <strong>Balance:</strong> Net Payable &minus; Advance Payment.</p>
            </div>
        </div>
    </div>

    <!-- Bottom 5 Action Buttons -->
    <div class="chq-card p-4 no-print flex flex-wrap items-center justify-between gap-2.5">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('cheques.reports.details', array_merge(request()->query(), ['report_type' => 'department_copy'])) }}" onclick="setTimeout(() => window.print(), 250)" class="chq-btn chq-btn-navy">Print Department Copy</a>
            <a href="{{ route('cheques.reports.details', array_merge(request()->query(), ['report_type' => 'office_record'])) }}" onclick="setTimeout(() => window.print(), 250)" class="chq-btn chq-btn-green">Print Office Record</a>
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-rose">Export PDF</button>
            <a href="{{ route('cheques.reports.details.export', request()->query()) }}" class="chq-btn chq-btn-blue">Export Excel</a>
        </div>
        <a href="{{ route('cheques.template') }}" class="chq-btn chq-btn-indigo">Download Excel Template</a>
    </div>

    @if(request()->boolean('print'))
        <script>window.addEventListener('DOMContentLoaded', () => setTimeout(() => window.print(), 300));</script>
    @endif
@endcomponent
